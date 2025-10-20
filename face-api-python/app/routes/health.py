from fastapi import APIRouter, UploadFile, File, Form, HTTPException
from app.services.face_encoder import face_encoder
from app.services.presensi_service import presensi_service
import os
import uuid
from datetime import datetime
import psutil
from app.models.database import db

router = APIRouter(prefix="/health")

@router.get("/system/status")
async def system_status():
    return {
        "face_encodings_loaded": len(face_encoder.known_face_ids),
        "database_connected": db.connection.is_connected() if db.connection else False,
        "memory_usage": psutil.Process().memory_info().rss / 1024 / 1024
    }