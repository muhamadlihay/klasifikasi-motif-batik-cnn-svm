import os
os.environ['TF_ENABLE_ONEDNN_OPTS'] = '0' # Mematikan fitur yang bikin error tadi
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '2'  # Mengurangi pesan warning yang tidak penting
import numpy as np
import pandas as pd
import joblib
import tensorflow as tf
import seaborn as sns
import matplotlib.pyplot as plt

# Ganti import DenseNet menjadi MobileNetV2
from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.preprocessing.image import ImageDataGenerator
from tensorflow.keras.models import Model, load_model
from tensorflow.keras.layers import GlobalAveragePooling2D, Dense, Dropout
from tensorflow.keras.optimizers import Adam
from tensorflow.keras.callbacks import EarlyStopping, ReduceLROnPlateau, ModelCheckpoint

from sklearn.preprocessing import StandardScaler
from sklearn.svm import SVC
from sklearn.model_selection import GridSearchCV
from sklearn.metrics import classification_report, confusion_matrix

# ========================================================
# 1. KONFIGURASI & LOAD DATA
# ========================================================
dataset_path = "dataset"
model_dir = "models"
checkpoint_path = os.path.join(model_dir, "best_cnn_checkpoint.keras")
os.makedirs(model_dir, exist_ok=True)

img_size = (224, 224)
batch_size = 16  # UBAH: Diturunkan jadi 16 agar lebih ringan di RAM dan akurasi lebih stabil

# Pengaturan Augmentasi Data
datagen = ImageDataGenerator(
    rescale=1./255, validation_split=0.2, rotation_range=20,
    zoom_range=0.2, width_shift_range=0.1, height_shift_range=0.1,
    shear_range=0.1, horizontal_flip=True, vertical_flip=True, fill_mode='nearest'
)

# Generator untuk Training
train_gen_cnn = datagen.flow_from_directory(
    dataset_path, target_size=img_size, batch_size=batch_size,
    class_mode='categorical', subset='training', shuffle=True
)

# Generator untuk Ekstraksi Fitur (Shuffle=False wajib agar label tidak tertukar)
train_gen_svm = datagen.flow_from_directory(
    dataset_path, target_size=img_size, batch_size=batch_size,
    class_mode='categorical', subset='training', shuffle=False
)

val_gen = datagen.flow_from_directory(
    dataset_path, target_size=img_size, batch_size=batch_size,
    class_mode='categorical', subset='validation', shuffle=False
)

num_classes = len(train_gen_cnn.class_indices)

# ========================================================
# 2. TRAINING CNN (DENGAN FITUR ANTI-MATI-LISTRIK)
# ========================================================
current_epoch = 0 # Default mulai dari 0

if os.path.exists(checkpoint_path):
    print("\n[INFO] Menemukan simpanan model. Melanjutkan training terakhir...")
    cnn_model = load_model(checkpoint_path)
    # Sesuaikan index layer untuk MobileNetV2
    feature_extractor = Model(inputs=cnn_model.input, outputs=cnn_model.layers[-4].output)
    
    # KARENA KITA MULAI DARI AWAL LAGI UNTUK FINE TUNING, PASTIKAN CURRENT EPOCH = 0
    # KECUALI NANTI KAMU JEDA LAGI DI TENGAH JALAN
    current_epoch = 0 
else:
    print("\n[INFO] Memulai training dari awal menggunakan MobileNetV2...")
    base_model = MobileNetV2(weights='imagenet', include_top=False, input_shape=(224,224,3))
    
    # TRUE: Biarkan seluruh layer belajar pola batik
    base_model.trainable = True 
    
    x = GlobalAveragePooling2D()(base_model.output)
    feature_output = x 
    x = Dense(512, activation='relu')(x)
    x = Dropout(0.3)(x) 
    predictions = Dense(num_classes, activation='softmax')(x)
    
    cnn_model = Model(inputs=base_model.input, outputs=predictions)
    feature_extractor = Model(inputs=base_model.input, outputs=feature_output)
    
    # 2. KEMBALIKAN LEARNING RATE: Hapus satu angka nol (menjadi 0.0001)
    
    cnn_model.compile(optimizer=Adam(learning_rate=0.0001), 
                      loss='categorical_crossentropy', metrics=['accuracy'])

callbacks = [
    ModelCheckpoint(checkpoint_path, monitor='val_accuracy', save_best_only=True, verbose=1),
    EarlyStopping(monitor='val_accuracy', patience=10, restore_best_weights=True),
    ReduceLROnPlateau(monitor='val_loss', factor=0.5, patience=3, min_lr=0.000001)
]

print("\n--- Memulai Proses Training CNN ---")
cnn_model.fit(
    train_gen_cnn, 
    validation_data=val_gen, 
    epochs=50, 
    initial_epoch=current_epoch, 
    callbacks=callbacks
)

# ========================================================
# 3. EKSTRAKSI FITUR & SVM
# ========================================================
def extract_features(generator):
    generator.reset()
    features = feature_extractor.predict(generator, verbose=1)
    return features, generator.classes

print("\nMengekstrak fitur untuk SVM...")
X_train, y_train = extract_features(train_gen_svm)
X_val, y_val = extract_features(val_gen)

# Normalisasi
scaler = StandardScaler()
X_train = scaler.fit_transform(X_train)
X_val = scaler.transform(X_val)

# Optimasi SVM
print("\nMencari parameter terbaik SVM (GridSearch)...")
# Parameter pencarian diperluas untuk memaksimalkan akurasi
param_grid = {
    'C': [0.1, 1, 10, 100], 
    'gamma': ['scale', 'auto', 0.1, 0.01], 
    'kernel': ['rbf', 'linear']
}
grid = GridSearchCV(SVC(probability=True), param_grid, cv=5, verbose=1, n_jobs=-1)
grid.fit(X_train, y_train)
svm_final = grid.best_estimator_

print(f"\n[INFO] Parameter SVM Terbaik: {grid.best_params_}")

# ========================================================
# 4. EVALUASI & PENYIMPANAN FINAL
# ========================================================
target_names = list(train_gen_cnn.class_indices.keys())
y_pred = svm_final.predict(X_val)

# Simpan Laporan CSV
report = classification_report(y_val, y_pred, target_names=target_names, output_dict=True)
pd.DataFrame(report).transpose().to_csv(os.path.join(model_dir, "evaluasi_lengkap.csv"))

# Tampilkan akurasi di console
print("\n=== CLASSIFICATION REPORT ===")
print(classification_report(y_val, y_pred, target_names=target_names))

# Simpan Confusion Matrix
plt.figure(figsize=(10, 8))
sns.heatmap(confusion_matrix(y_val, y_pred), annot=True, fmt='d', cmap='Blues', 
            xticklabels=target_names, yticklabels=target_names)
plt.savefig(os.path.join(model_dir, 'confusion_matrix.png'))

# Simpan model SVM & Scaler (Wajib untuk aplikasi web)
joblib.dump(svm_final, os.path.join(model_dir, "svm_model.pkl"))
joblib.dump(scaler, os.path.join(model_dir, "scaler.pkl"))
feature_extractor.save(os.path.join(model_dir, "feature_extractor.keras"))

print(f"\n[SUKSES] Semua file tersimpan di folder '{model_dir}'")