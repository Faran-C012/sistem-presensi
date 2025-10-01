from fastapi import APIRouter, UploadFile, File, Form, HTTPException
from app.services.face_encoder import face_encoder
from app.services.presensi_service import presensi_service
import os
import uuid
from datetime import datetime

router = APIRouter(prefix="/api/face", tags=["Face Recognition"])

@router.post("/register")
async def register_face(
    student_id: int = Form(...),
    image: UploadFile = File(...)
):
    """Endpoint untuk mendaftarkan wajah siswa"""
    try:
        # Validate image
        if not image.content_type.startswith('image/'):
            raise HTTPException(status_code=400, detail="File must be an image")
        
        # Save uploaded image temporarily
        file_extension = image.filename.split('.')[-1]
        temp_filename = f"temp_register_{uuid.uuid4()}.{file_extension}"
        temp_path = os.path.join("data/temp", temp_filename)
        
        os.makedirs("data/temp", exist_ok=True)
        
        with open(temp_path, "wb") as buffer:
            content = await image.read()
            buffer.write(content)
        
        # Register face
        result = face_encoder.register_face(temp_path, student_id)
        
        # Clean up temp file
        os.remove(temp_path)
        
        if result["success"]:
            return {
                "status": "success",
                "message": result["message"],
                "student_id": student_id
            }
        else:
            raise HTTPException(status_code=400, detail=result["message"])
            
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@router.post("/recognize")
async def recognize_face(
    sesi_kode: str = Form(...),
    image: UploadFile = File(...)
):
    """Endpoint untuk mengenali wajah dan melakukan presensi"""
    try:
        # Validate image
        if not image.content_type.startswith('image/'):
            raise HTTPException(status_code=400, detail="File must be an image")
        
        # Check sesi absen
        sesi = presensi_service.check_sesi_absen(sesi_kode)
        if not sesi:
            raise HTTPException(status_code=400, detail="Sesi absen tidak aktif atau tidak ditemukan")
        
        # Save uploaded image temporarily
        file_extension = image.filename.split('.')[-1]
        temp_filename = f"temp_recognize_{uuid.uuid4()}.{file_extension}"
        temp_path = os.path.join("data/temp", temp_filename)
        
        os.makedirs("data/temp", exist_ok=True)
        
        with open(temp_path, "wb") as buffer:
            content = await image.read()
            buffer.write(content)
        
        # Recognize face
        result = face_encoder.recognize_face(temp_path)
        
        if not result["success"]:
            os.remove(temp_path)
            raise HTTPException(status_code=400, detail=result["message"])
        
        response_data = {
            "status": "success",
            "faces_detected": result["faces_detected"],
            "recognitions": []
        }
        
        # Process each recognized face
        for face in result["recognized_faces"]:
            if face["match"]:
                # Submit presensi untuk wajah yang dikenali
                presensi_result = presensi_service.submit_presensi(
                    student_id=face["student_id"],
                    sesi_id=sesi["id"],
                    confidence=face["confidence"],
                    image_path=temp_path  # Save path for evidence
                )
                
                response_data["recognitions"].append({
                    "student_id": face["student_id"],
                    "confidence": face["confidence"],
                    "presensi_result": presensi_result
                })
            else:
                response_data["recognitions"].append({
                    "student_id": None,
                    "confidence": face["confidence"],
                    "presensi_result": {"success": False, "message": "Wajah tidak dikenali"}
                })
        
        # Clean up temp file if no successful recognition
        # Jika ada yang berhasil, file disimpan sebagai bukti
        all_failed = all(not rec.get("presensi_result", {}).get("success", False) 
                        for rec in response_data["recognitions"] if rec.get("presensi_result"))
        
        if all_failed:
            os.remove(temp_path)
        
        return response_data
        
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@router.get("/known-faces")
async def get_known_faces():
    """Endpoint untuk mendapatkan daftar wajah yang terdaftar"""
    return {
        "total_faces": len(face_encoder.known_face_ids),
        "known_faces": face_encoder.known_face_ids
    }