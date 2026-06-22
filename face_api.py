from flask import Flask, request, jsonify
from deepface import DeepFace
import os
import uuid

app = Flask(__name__)

UPLOAD_DIR = "uploads"
os.makedirs(UPLOAD_DIR, exist_ok=True)

@app.route("/verify-face", methods=["POST"])
def verify_face():
    try:
        if "avatar" not in request.files or "selfie" not in request.files:
            return jsonify({"error": "Thiếu ảnh avatar hoặc selfie"}), 400

        avatar = request.files["avatar"]
        selfie = request.files["selfie"]

        avatar_path = os.path.join(UPLOAD_DIR, f"avatar_{uuid.uuid4()}.jpg")
        selfie_path = os.path.join(UPLOAD_DIR, f"selfie_{uuid.uuid4()}.jpg")

        avatar.save(avatar_path)
        selfie.save(selfie_path)

        result = DeepFace.verify(
            img1_path=avatar_path,
            img2_path=selfie_path,
            model_name="Facenet",
            enforce_detection=False
        )

        os.remove(avatar_path)
        os.remove(selfie_path)

        return jsonify({
            "verified": result["verified"],
            "distance": result["distance"],
            "threshold": result["threshold"],
            "model": result["model"]
        })

    except Exception as e:
        return jsonify({"error": str(e)}), 500


app.run(host="127.0.0.1", port=5000, debug=True)