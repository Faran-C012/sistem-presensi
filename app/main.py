from flask import Flask, request, jsonify
from flask_cors import CORS
import face_recognition
import numpy as np
import json
import base64
import cv2
import os
from datetime import datetime
import mysql.connector
from werkzeug.utils import secure_filename

app = Flask(__name__)
CORS(app)

# Konfigurasi
UPLOAD_FOLDER = 'uploads'
ALLOWED_EXTENSIONS = {'png', 'jpg', 'jpeg'}
app.config['UPLOAD_FOLDER'] = UPLOAD_FOLDER
os.makedirs(UPLOAD_FOLDER, exist_ok=True)

# ------------------------------------------------
# Fungsi bantu
# ------------------------------------------------
def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="school_attendance"
    )

def allowed_file(filename):
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS

def process_image(image_path=None, image_data=None):
    """Proses gambar dan kembalikan encoding wajah."""
    try:
        if image_path and os.path.exists(image_path):
            image = cv2.imread(image_path)
        elif image_data:
            image_bytes = base64.b64decode(image_data)
            nparr = np.frombuffer(image_bytes, np.uint8)
            image = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        else:
            return None, "No image provided"

        if image is None:
            return None, "Failed to load image"

        rgb_image = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
        encodings = face_recognition.face_encodings(rgb_image)

        if len(encodings) == 0:
            return None, "No face detected"
        elif len(encodings) > 1:
            return None, "Multiple faces detected"

        return encodings[0].tolist(), None

    except Exception as e:
        return None, str(e)

# ------------------------------------------------
# API: Register Face
# ------------------------------------------------
@app.route('/api/register_face', methods=['POST'])
def register_face():
    conn = None
    cursor = None
    try:
        student_id = request.form.get('student_id')
        if not student_id:
            return jsonify({'error': 'Student ID is required'}), 400

        conn = get_db_connection()
        cursor = conn.cursor()
        cursor.execute("SELECT id FROM students WHERE id = %s", (student_id,))
        if not cursor.fetchone():
            return jsonify({'error': 'Student ID not found'}), 404

        face_encoding = None
        error_message = None

        if 'image' in request.files:
            file = request.files['image']
            if file and file.filename != '' and allowed_file(file.filename):
                filename = secure_filename(file.filename)
                filepath = os.path.join(app.config['UPLOAD_FOLDER'], filename)
                file.save(filepath)
                face_encoding, error_message = process_image(image_path=filepath)
                os.remove(filepath)
            else:
                return jsonify({'error': 'Invalid file type'}), 400

        elif 'image_data' in request.form:
            face_encoding, error_message = process_image(image_data=request.form['image_data'])
        else:
            return jsonify({'error': 'No image provided'}), 400

        if error_message:
            return jsonify({'error': error_message}), 400

        cursor.execute("UPDATE face_encodings SET is_active = FALSE WHERE student_id = %s", (student_id,))
        cursor.execute("INSERT INTO face_encodings (student_id, encoding, is_active) VALUES (%s, %s, TRUE)",
                       (student_id, json.dumps(face_encoding)))
        conn.commit()
        return jsonify({'message': 'Face registered successfully'})

    except Exception as e:
        if conn:
            conn.rollback()
        return jsonify({'error': str(e)}), 500

    finally:
        if cursor:
            cursor.close()
        if conn:
            conn.close()

# ------------------------------------------------
# API: Recognize Face
# ------------------------------------------------
@app.route('/api/recognize_face', methods=['POST'])
def recognize_face():
    try:
        data = request.get_json()
        if not data:
            return jsonify({'error': 'No data provided'}), 400

        image_data = data.get('image')
        class_id = data.get('class_id')

        if not image_data:
            return jsonify({'error': 'Image is required'}), 400

        face_encoding, error_message = process_image(image_data=image_data)
        if error_message:
            return jsonify({'error': error_message}), 400

        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = """
            SELECT fe.student_id, fe.encoding, s.name 
            FROM face_encodings fe 
            JOIN students s ON fe.student_id = s.id 
            WHERE fe.is_active = TRUE
        """
        params = []
        if class_id:
            query += " AND s.class_id = %s"
            params.append(class_id)
            
        cursor.execute(query, params)

        known_encodings, student_data = [], []
        for row in cursor.fetchall():
            known_encodings.append(json.loads(row['encoding']))
            student_data.append({'student_id': row['student_id'], 'name': row['name']})

        cursor.close()
        conn.close()

        if not known_encodings:
            return jsonify({'error': 'No registered faces found'}), 400

        known_encodings_np = np.array(known_encodings)
        face_encoding_np = np.array(face_encoding)

        matches = face_recognition.compare_faces(known_encodings_np, face_encoding_np, tolerance=0.6)
        face_distances = face_recognition.face_distance(known_encodings_np, face_encoding_np)
        best_match_index = np.argmin(face_distances)

        if matches[best_match_index]:
            student_id = student_data[best_match_index]['student_id']
            student_name = student_data[best_match_index]['name']
            success, message = record_attendance(student_id)
            return jsonify({
                'success': success,
                'student_id': student_id,
                'student_name': student_name,
                'message': message
            })
        else:
            return jsonify({'success': False, 'message': 'Wajah tidak dikenali'})

    except Exception as e:
        return jsonify({'error': str(e)}), 500

# ------------------------------------------------
# API: Attendance Record
# ------------------------------------------------
# Update fungsi record_attendance
def record_attendance(student_id):
    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        current_time = datetime.now()
        today = current_time.date()

        # Check if already attendance for today
        cursor.execute("SELECT COUNT(*) FROM attendance_status WHERE student_id = %s AND date = %s", 
                      (student_id, today))
        if cursor.fetchone()[0] > 0:
            return False, 'Sudah melakukan absensi hari ini'

        # Insert into attendance_status
        cursor.execute(
            "INSERT INTO attendance_status (student_id, date, status) VALUES (%s, %s, 'hadir')",
            (student_id, today)
        )

        # Also insert into attendance table for time record
        cursor.execute(
            "INSERT INTO attendance (student_id, date, time) VALUES (%s, %s, %s)",
            (student_id, today, current_time.time())
        )

        conn.commit()
        cursor.close()
        conn.close()
        return True, 'Absensi berhasil dicatat'
    except Exception as e:
        return False, str(e)

# ------------------------------------------------
# API: Attendance History
# ------------------------------------------------
@app.route('/api/attendance_history', methods=['GET'])
def attendance_history():
    try:
        student_id = request.args.get('student_id')
        date_from = request.args.get('date_from')
        date_to = request.args.get('date_to')
        class_id = request.args.get('class_id')
        page = int(request.args.get('page', 1))
        limit = int(request.args.get('limit', 50))
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
        query = """
            SELECT a.*, s.name as student_name, c.name as class_name
            FROM attendance a 
            JOIN students s ON a.student_id = s.id 
            LEFT JOIN classes c ON s.class_id = c.id
            WHERE 1=1
        """
        count_query = "SELECT COUNT(*) as total FROM attendance a JOIN students s ON a.student_id = s.id WHERE 1=1"
        params = []
        if student_id:
            query += " AND a.student_id = %s"
            count_query += " AND a.student_id = %s"
            params.append(student_id)
        if date_from:
            query += " AND a.date >= %s"
            count_query += " AND a.date >= %s"
            params.append(date_from)
        if date_to:
            query += " AND a.date <= %s"
            count_query += " AND a.date <= %s"
            params.append(date_to)
        if class_id:
            query += " AND s.class_id = %s"
            count_query += " AND s.class_id = %s"
            params.append(class_id)
        cursor.execute(count_query, params)
        total_count = cursor.fetchone()['total']
        offset = (page - 1) * limit
        query += " ORDER BY a.date DESC, a.time DESC LIMIT %s OFFSET %s"
        params.extend([limit, offset])
        cursor.execute(query, params)
        attendance_data = cursor.fetchall()
        cursor.close()
        conn.close()
        return jsonify({
            'success': True, 
            'attendance': attendance_data,
            'total_count': total_count,
            'page': page,
            'limit': limit,
            'total_pages': (total_count + limit - 1) // limit
        })
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)}), 500

# ------------------------------------------------
# API: Health Check
# ------------------------------------------------
@app.route('/api/health', methods=['GET'])
def health_check():
    return jsonify({'status': 'OK', 'message': 'API is running'})

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)
