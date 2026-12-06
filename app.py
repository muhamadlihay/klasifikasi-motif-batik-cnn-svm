import os
import numpy as np
import joblib
import tensorflow as tf
from flask import Flask, request, jsonify
from tensorflow.keras.models import load_model
from tensorflow.keras.preprocessing import image
from PIL import Image
import io  # Ditambahkan untuk membaca file langsung dari memori

# Matikan warning log TensorFlow agar terminal bersih
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '2'

# INISIALISASI FLASK: Membuat "mesin utama" aplikasi web backend (API)
app = Flask(__name__)

MODEL_DIR = "models"

print("[INFO] Memuat model Machine Learning...")
feature_extractor = load_model(os.path.join(MODEL_DIR, "feature_extractor.keras"))
svm_model = joblib.load(os.path.join(MODEL_DIR, "svm_model.pkl"))
scaler = joblib.load(os.path.join(MODEL_DIR, "scaler.pkl"))

CLASS_NAMES = [
    'bali', 'betawi', 'cendrawasih', 'ceplok', 'dayak', 'garutan', 
    'gentongan', 'jumputan', 'kawung', 'megamendung', 'nitik', 
    'parang', 'sasirangan', 'sekar', 'sidoluhur', 'sidomukti', 
    'sogan', 'tambal'
]

@app.route('/', methods=['GET'])
def index():
    return "API Margibatik Aktif dan Siap Menerima Prediksi!"

@app.route('/predict', methods=['POST'])
def predict():
    if 'file' not in request.files:
        return jsonify({'error': 'Tidak ada file gambar yang dikirim'}), 400
    
    file = request.files['file']
    if file.filename == '':
        return jsonify({'error': 'File kosong'}), 400

    try:
        # --- PERUBAHAN UTAMA: PROSES GAMBAR DARI MEMORI ---
        # Membaca data gambar langsung tanpa file.save()
        img = Image.open(io.BytesIO(file.read()))
        
        if img.mode != 'RGB':
            img = img.convert('RGB')
        
        img = img.resize((224, 224))
        img_array = image.img_to_array(img)
        img_array = np.expand_dims(img_array, axis=0)
        img_array /= 255.0  # Normalisasi
        # --------------------------------------------------

        # Prediksi dengan Model Deep Learning + SVM
        features = feature_extractor.predict(img_array)
        features_scaled = scaler.transform(features)
        
        prediction_idx = int(svm_model.predict(features_scaled)[0])
        confidence = float(svm_model.predict_proba(features_scaled).max() * 100)

        # TAMBAHAN LOGIKA PENOLAKAN GAMBAR (THRESHOLD CONFIDENCE)
        if confidence < 60.0:  # Batas 60% bisa Anda naik-turunkan sesuai kebutuhan
            return jsonify({
                'status': 'error',
                'message': f'Gambar tidak dikenali. Keyakinan AI terlalu rendah ({round(confidence, 2)}%).'
            })

        # Tidak perlu lagi os.remove() karena file tidak pernah disimpan ke folder!

        return jsonify({
            'status': 'success',
            'motif_batik': CLASS_NAMES[prediction_idx],
            'confidence': round(confidence, 2)
        })

    except Exception as e:
        import traceback
        print("\n=== DETAIL ERROR FLASK ===")
        traceback.print_exc()
        print("==========================\n")
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    print("[INFO] Flask API berjalan di http://localhost:5000")
    app.run(host='0.0.0.0', port=5000, debug=True)