import os
import json
import joblib
import numpy as np
from flask import Flask, request, jsonify

app = Flask(__name__, static_folder='static', static_url_path='/static')

@app.after_request
def after_request(response):
    response.headers.add('Access-Control-Allow-Origin', '*')
    response.headers.add('Access-Control-Allow-Headers', 'Content-Type,Authorization')
    response.headers.add('Access-Control-Allow-Methods', 'GET,PUT,POST,DELETE,OPTIONS')
    return response

base_dir = os.path.dirname(os.path.abspath(__file__))
models_dir = os.path.join(base_dir, 'models')

model_path = os.path.join(models_dir, 'model.pkl')
scaler_path = os.path.join(models_dir, 'scaler.pkl')
metrics_path = os.path.join(models_dir, 'metrics.json')

model = None
scaler = None
metrics = {}

if os.path.exists(model_path) and os.path.exists(scaler_path):
    model = joblib.load(model_path)
    scaler = joblib.load(scaler_path)
    print("Model and Scaler loaded successfully.")

if os.path.exists(metrics_path):
    with open(metrics_path, 'r') as f:
        metrics = json.load(f)

DISCLAIMER = (
    "DISCLAIMER: This Machine Learning health risk assessment is strictly an "
    "automated decision-support tool designed for informational and analytical purposes. "
    "It DOES NOT constitute a professional medical diagnosis, prescription, or treatment plan. "
    "All clinical decisions must be validated by a qualified healthcare professional."
)

@app.route('/health', methods=['GET'])
def health():
    return jsonify({
        "status": "online",
        "model_loaded": model is not None,
        "service": "HMS ML Risk Assessment Engine"
    })

@app.route('/api/metrics', methods=['GET'])
def get_metrics():
    return jsonify({
        "metrics": metrics,
        "disclaimer": DISCLAIMER
    })

@app.route('/api/predict', methods=['POST'])
def predict():
    if model is None or scaler is None:
        return jsonify({"error": "ML Model artifacts not found. Please train model first."}), 500

    data = request.json or {}
    try:
        age = float(data.get('age', 50))
        sex = float(data.get('sex', 1))
        cp = float(data.get('cp', 0))
        trestbps = float(data.get('trestbps', 120))
        chol = float(data.get('chol', 200))
        fbs = float(data.get('fbs', 0))
        restecg = float(data.get('restecg', 0))
        thalach = float(data.get('thalach', 150))
        exang = float(data.get('exang', 0))
        oldpeak = float(data.get('oldpeak', 0.0))
        slope = float(data.get('slope', 1))
        ca = float(data.get('ca', 0))
        thal = float(data.get('thal', 2))

        features = np.array([[age, sex, cp, trestbps, chol, fbs, restecg, thalach, exang, oldpeak, slope, ca, thal]])
        features_scaled = scaler.transform(features)

        prediction_class = int(model.predict(features_scaled)[0])
        probabilities = model.predict_proba(features_scaled)[0]
        risk_probability = float(probabilities[1]) * 100.0

        # Risk Classification & Alert Trigger logic
        if risk_probability >= 75.0:
            risk_level = "Critical High Risk"
            alert_triggered = True
            alert_message = "CRITICAL ALERT: High heart disease risk detected (>75%). Immediate clinical follow-up required!"
        elif risk_probability >= 50.0:
            risk_level = "Moderate High Risk"
            alert_triggered = True
            alert_message = "WARNING: Elevated health risk detected (>50%). Recommend scheduling a doctor consultation."
        elif risk_probability >= 25.0:
            risk_level = "Moderate Low Risk"
            alert_triggered = False
            alert_message = "Notice: Mild risk factors observed. Routine checkup advised."
        else:
            risk_level = "Low Risk"
            alert_triggered = False
            alert_message = "Optimal: Low risk profile. Maintain healthy lifestyle."

        # Key Risk Drivers calculation
        risk_factors = []
        if trestbps >= 140:
            risk_factors.append(f"Elevated Resting BP ({int(trestbps)} mmHg)")
        if chol >= 240:
            risk_factors.append(f"High Serum Cholesterol ({int(chol)} mg/dl)")
        if thalach < 120:
            risk_factors.append(f"Low Maximum Heart Rate ({int(thalach)} bpm)")
        if cp > 0:
            risk_factors.append(f"Presence of Chest Pain (Type {int(cp)})")
        if exang == 1:
            risk_factors.append("Exercise Induced Angina Present")
        if oldpeak >= 1.5:
            risk_factors.append(f"Significant ST Depression ({oldpeak})")

        return jsonify({
            "status": "success",
            "prediction": prediction_class,
            "risk_probability": round(risk_probability, 2),
            "risk_level": risk_level,
            "alert_triggered": alert_triggered,
            "alert_message": alert_message,
            "key_risk_drivers": risk_factors,
            "disclaimer": DISCLAIMER
        })

    except Exception as e:
        return jsonify({"error": str(e)}), 400

if __name__ == '__main__':
    print("Starting HMS ML API Service on port 5000...")
    app.run(host='0.0.0.0', port=5000, debug=False)
