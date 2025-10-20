import face_recognition
import numpy as np
import pickle
import os
from config import settings

class FaceEncoder:
    def __init__(self):
        self.known_face_encodings = []
        self.known_face_ids = []
        self.load_known_faces()
    
    def load_known_faces(self):
        """Load semua encoding wajah yang sudah terdaftar"""
        try:
            encodings_file = os.path.join(settings.FACE_ENCODINGS_PATH, "face_encodings.pkl")
            if os.path.exists(encodings_file):
                with open(encodings_file, 'rb') as f:
                    data = pickle.load(f)
                    self.known_face_encodings = data['encodings']
                    self.known_face_ids = data['ids']
                print(f"Loaded {len(self.known_face_ids)} known faces")
        except Exception as e:
            print(f"Error loading known faces: {e}")
    
    def save_known_faces(self):
        """Simpan encoding wajah ke file"""
        try:
            os.makedirs(settings.FACE_ENCODINGS_PATH, exist_ok=True)
            encodings_file = os.path.join(settings.FACE_ENCODINGS_PATH, "face_encodings.pkl")
            
            data = {
                'encodings': self.known_face_encodings,
                'ids': self.known_face_ids
            }
            
            with open(encodings_file, 'wb') as f:
                pickle.dump(data, f)
        except Exception as e:
            print(f"Error saving known faces: {e}")
    
    def register_face(self, image_path, student_id):
        """Daftarkan wajah baru"""
        try:
            # Load image
            image = face_recognition.load_image_file(image_path)
            
            # Detect faces
            face_locations = face_recognition.face_locations(image, model=settings.FACE_MODEL)
            face_encodings = face_recognition.face_encodings(image, face_locations)
            
            if len(face_encodings) == 0:
                return {"success": False, "message": "No face detected"}
            
            if len(face_encodings) > 1:
                return {"success": False, "message": "Multiple faces detected"}
            
            # Add to known faces
            self.known_face_encodings.append(face_encodings[0])
            self.known_face_ids.append(student_id)
            
            # Save to file
            self.save_known_faces()
            
            return {"success": True, "message": "Face registered successfully"}
            
        except Exception as e:
            return {"success": False, "message": f"Error: {str(e)}"}
    
    def recognize_face(self, image_path):
        """Recognize wajah dari image"""
        try:
            # Load image
            image = face_recognition.load_image_file(image_path)
            
            # Detect faces
            face_locations = face_recognition.face_locations(image, model=settings.FACE_MODEL)
            face_encodings = face_recognition.face_encodings(image, face_locations)
            
            if len(face_encodings) == 0:
                return {"success": False, "message": "No face detected"}
            
            recognized_faces = []
            
            for face_encoding in face_encodings:
                # Compare with known faces
                matches = face_recognition.compare_faces(
                    self.known_face_encodings, 
                    face_encoding, 
                    tolerance=settings.FACE_TOLERANCE
                )
                
                face_distances = face_recognition.face_distance(
                    self.known_face_encodings, 
                    face_encoding
                )
                
                # Find best match
                best_match_index = np.argmin(face_distances) if len(face_distances) > 0 else -1
                
                if best_match_index != -1 and matches[best_match_index]:
                    student_id = self.known_face_ids[best_match_index]
                    confidence = 1 - face_distances[best_match_index]
                    
                    recognized_faces.append({
                        "student_id": student_id,
                        "confidence": float(confidence),
                        "match": True
                    })
                else:
                    recognized_faces.append({
                        "student_id": None,
                        "confidence": 0.0,
                        "match": False
                    })
            
            return {
                "success": True,
                "faces_detected": len(face_encodings),
                "recognized_faces": recognized_faces
            }
            
        except Exception as e:
            return {"success": False, "message": f"Error: {str(e)}"}

face_encoder = FaceEncoder()