from app.models.database import db
from datetime import datetime
import mysql.connector

class PresensiService:
    def __init__(self):
        self.db = db
    
    def check_sesi_absen(self, sesi_kode):
        """Cek status sesi absen"""
        try:
            conn = self.db.get_connection()
            cursor = conn.cursor(dictionary=True)
            
            query = """
                SELECT sa.*, k.nama_kelas, g.nama as guru_nama 
                FROM sesi_absen sa
                JOIN kelas k ON sa.kelas_id = k.id
                JOIN guru g ON sa.guru_id = g.id
                WHERE sa.kode_sesi = %s AND sa.status = 'active'
                AND sa.waktu_selesai > NOW()
            """
            
            cursor.execute(query, (sesi_kode,))
            sesi = cursor.fetchone()
            
            cursor.close()
            return sesi
            
        except Exception as e:
            print(f"Error checking sesi: {e}")
            return None
    
    def submit_presensi(self, student_id, sesi_id, confidence, image_path=None):
        """Submit data presensi"""
        try:
            conn = self.db.get_connection()
            cursor = conn.cursor()
            
            # Cek apakah sudah absen
            check_query = """
                SELECT id FROM presensi 
                WHERE siswa_id = %s AND sesi_absen_id = %s
            """
            cursor.execute(check_query, (student_id, sesi_id))
            existing = cursor.fetchone()
            
            if existing:
                return {
                    "success": False, 
                    "message": "Anda sudah melakukan absen untuk sesi ini"
                }
            
            # Tentukan status (hadir/terlambat)
            waktu_absen = datetime.now()
            
            # Get sesi info untuk cek keterlambatan
            sesi_query = "SELECT waktu_mulai FROM sesi_absen WHERE id = %s"
            cursor.execute(sesi_query, (sesi_id,))
            sesi = cursor.fetchone()
            
            status = "hadir"
            if waktu_absen.time() > sesi[0]:
                status = "terlambat"
            
            # Insert presensi
            insert_query = """
                INSERT INTO presensi 
                (siswa_id, sesi_absen_id, waktu_absen, status, metode, confidence_level, foto_bukti)
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            """
            
            cursor.execute(insert_query, (
                student_id, sesi_id, waktu_absen, status, 
                "face_recognition", confidence, image_path
            ))
            
            conn.commit()
            presensi_id = cursor.lastrowid
            
            # Get student info
            student_query = "SELECT nis, nama FROM siswa WHERE id = %s"
            cursor.execute(student_query, (student_id,))
            student = cursor.fetchone()
            
            cursor.close()
            
            return {
                "success": True,
                "presensi_id": presensi_id,
                "student_nis": student[0],
                "student_name": student[1],
                "status": status,
                "waktu_absen": waktu_absen.strftime("%Y-%m-%d %H:%M:%S")
            }
            
        except Exception as e:
            print(f"Error submitting presensi: {e}")
            return {"success": False, "message": f"Database error: {str(e)}"}

presensi_service = PresensiService()