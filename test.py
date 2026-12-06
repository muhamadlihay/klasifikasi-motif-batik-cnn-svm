import numpy as np, joblib
from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.models import load_model

fe  = load_model("models/feature_extractor.keras")      # path dari Flask
ref = MobileNetV2(weights="imagenet", include_top=False, input_shape=(224,224,3))

w_fe, w_ref = fe.get_weights(), ref.get_weights()
print("jumlah array bobot:", len(w_fe), len(w_ref))
sel = [float(np.abs(a-b).max()) for a, b in zip(w_fe, w_ref) if a.shape == b.shape]
print("selisih maksimum terhadap bobot ImageNet:", max(sel))

svm = joblib.load("models/svm_model.pkl")               # path dari Flask
print(svm.get_params())                                 # lihat C, gamma, kernel