from fastapi import APIRouter, HTTPException
from app.services.presensi_service import presensi_service
from app.models.database import db

router = APIRouter(prefix="/api/presensi", tags=["Presensi"])

@router.get("/sesi/{sesi_kode}")
async def get_sesi_info(sesi_kode: str):
    """Get informasi sesi absen"""
    sesi = presensi_service.check_sesi_absen(sesi_kode)
    if not sesi:
        raise HTTPException(status_code=404, detail="Sesi tidak ditemukan")
    return sesi

@router.get("/history/{student_id}")
async def get_presensi_history(student_id: int, limit: int = 10):
    """Get riwayat presensi siswa"""
    try:
        conn = db.get_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = """
            SELECT p.*, sa.jenis_absen, sa.tanggal, k.nama_kelas
            FROM presensi p
            JOIN sesi_absen sa ON p.sesi_absen_id = sa.id
            JOIN kelas k ON sa.kelas_id = k.id
            WHERE p.siswa_id = %s
            ORDER BY p.waktu_absen DESC
            LIMIT %s
        """
        
        cursor.execute(query, (student_id, limit))
        history = cursor.fetchall()
        
        cursor.close()
        
        return {
            "student_id": student_id,
            "history": history
        }
        
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))