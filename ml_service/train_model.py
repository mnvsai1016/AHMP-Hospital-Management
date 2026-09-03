import os
import json
import joblib
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import seaborn as sns

from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.preprocessing import StandardScaler
from sklearn.ensemble import RandomForestClassifier, GradientBoostingClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import (
    accuracy_score, precision_score, recall_score, f1_score,
    roc_auc_score, confusion_matrix, roc_curve
)

def train_and_evaluate():
    # Define directories
    base_dir = os.path.dirname(os.path.abspath(__file__))
    data_path = os.path.join(base_dir, 'data', 'heart.csv')
    models_dir = os.path.join(base_dir, 'models')
    static_dir = os.path.join(base_dir, 'static')
    os.makedirs(models_dir, exist_ok=True)
    os.makedirs(static_dir, exist_ok=True)

    print(f"Loading dataset from: {data_path}")
    df = pd.read_csv(data_path)

    X = df.drop('target', axis=1)
    y = df['target']

    feature_names = list(X.columns)

    # Split dataset
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42, stratify=y
    )

    # Scale features
    scaler = StandardScaler()
    X_train_scaled = scaler.fit_transform(X_train)
    X_test_scaled = scaler.transform(X_test)

    # Candidate models
    candidates = {
        "RandomForest": RandomForestClassifier(n_estimators=100, max_depth=5, random_state=42),
        "GradientBoosting": GradientBoostingClassifier(n_estimators=100, learning_rate=0.1, random_state=42),
        "LogisticRegression": LogisticRegression(max_iter=1000, random_state=42)
    }

    best_name = None
    best_model = None
    best_acc = 0.0

    print("Evaluating candidate models...")
    for name, clf in candidates.items():
        cv_scores = cross_val_score(clf, X_train_scaled, y_train, cv=5, scoring='accuracy')
        clf.fit(X_train_scaled, y_train)
        y_pred = clf.predict(X_test_scaled)
        acc = accuracy_score(y_test, y_pred)
        print(f" - {name}: CV Mean Acc = {cv_scores.mean():.4f}, Test Acc = {acc:.4f}")
        if acc > best_acc:
            best_acc = acc
            best_name = name
            best_model = clf

    print(f"\nBest Model Selected: {best_name} (Test Accuracy: {best_acc:.4f})")

    # Evaluate best model
    y_pred = best_model.predict(X_test_scaled)
    y_prob = best_model.predict_proba(X_test_scaled)[:, 1]

    acc = float(accuracy_score(y_test, y_pred))
    prec = float(precision_score(y_test, y_pred))
    rec = float(recall_score(y_test, y_pred))
    f1 = float(f1_score(y_test, y_pred))
    roc_auc = float(roc_auc_score(y_test, y_prob))
    cm = confusion_matrix(y_test, y_pred).tolist()

    # Feature Importance (if applicable)
    feature_importances = {}
    if hasattr(best_model, 'feature_importances_'):
        importances = best_model.feature_importances_
        for name, imp in zip(feature_names, importances):
            feature_importances[name] = float(imp)
    elif hasattr(best_model, 'coef_'):
        importances = np.abs(best_model.coef_[0])
        for name, imp in zip(feature_names, importances):
            feature_importances[name] = float(imp)

    # Sort feature importances
    sorted_importances = dict(sorted(feature_importances.items(), key=lambda x: x[1], reverse=True))

    metrics_data = {
        "model_name": best_name,
        "dataset_size": len(df),
        "train_samples": len(X_train),
        "test_samples": len(X_test),
        "accuracy": round(acc, 4),
        "precision": round(prec, 4),
        "recall": round(rec, 4),
        "f1_score": round(f1, 4),
        "roc_auc": round(roc_auc, 4),
        "confusion_matrix": cm,
        "feature_importances": sorted_importances,
        "features": feature_names
    }

    # Save metrics JSON
    with open(os.path.join(models_dir, 'metrics.json'), 'w') as f:
        json.dump(metrics_data, f, indent=4)

    # Save model & scaler
    joblib.dump(best_model, os.path.join(models_dir, 'model.pkl'))
    joblib.dump(scaler, os.path.join(models_dir, 'scaler.pkl'))

    # Generate Confusion Matrix Plot
    plt.figure(figsize=(5, 4))
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues',
                xticklabels=['Low Risk', 'High Risk'],
                yticklabels=['Low Risk', 'High Risk'])
    plt.title('Confusion Matrix', fontsize=12, fontweight='bold')
    plt.xlabel('Predicted Label')
    plt.ylabel('True Label')
    plt.tight_layout()
    plt.savefig(os.path.join(static_dir, 'confusion_matrix.png'), dpi=150)
    plt.close()

    # Generate ROC Curve Plot
    fpr, tpr, _ = roc_curve(y_test, y_prob)
    plt.figure(figsize=(5, 4))
    plt.plot(fpr, tpr, color='darkorange', lw=2, label=f'ROC curve (AUC = {roc_auc:.3f})')
    plt.plot([0, 1], [0, 1], color='navy', lw=1.5, linestyle='--')
    plt.xlim([0.0, 1.0])
    plt.ylim([0.0, 1.05])
    plt.xlabel('False Positive Rate')
    plt.ylabel('True Positive Rate')
    plt.title('Receiver Operating Characteristic (ROC)', fontsize=11, fontweight='bold')
    plt.legend(loc="lower right")
    plt.tight_layout()
    plt.savefig(os.path.join(static_dir, 'roc_curve.png'), dpi=150)
    plt.close()

    # Generate Feature Importance Plot
    top_features = list(sorted_importances.keys())[:8]
    top_values = [sorted_importances[k] for k in top_features]
    plt.figure(figsize=(6, 4))
    sns.barplot(x=top_values, y=top_features, palette='viridis')
    plt.title('Top 8 Clinical Feature Importances', fontsize=11, fontweight='bold')
    plt.xlabel('Relative Importance')
    plt.tight_layout()
    plt.savefig(os.path.join(static_dir, 'feature_importance.png'), dpi=150)
    plt.close()

    print("\nTraining completed successfully!")
    print(f"Metrics: Accuracy={acc:.4f}, Precision={prec:.4f}, Recall={rec:.4f}, F1={f1:.4f}, ROC_AUC={roc_auc:.4f}")
    print(f"Saved artifacts to {models_dir} and {static_dir}")

if __name__ == '__main__':
    train_and_evaluate()
