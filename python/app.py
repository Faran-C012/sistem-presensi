from flask import Flask, jsonify, request
import mysql.connector
import utils.database as db
app = Flask(__name__)


# Endpoint: ambil semua data users
@app.route('/api/users', methods=['GET'])
def get_users():
    conn = db.get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("SELECT nama_mahasiswa FROM tb_mahasiswa")
    result = cursor.fetchall()

    cursor.close()
    conn.close()
    return jsonify(result)

# Endpoint: tambah user baru
@app.route('/api/users', methods=['POST'])
def add_user():
    data = request.get_json()
    name = data.get('name')
    email = data.get('email')

    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor()

    sql = "INSERT INTO users (name, email) VALUES (%s, %s)"
    cursor.execute(sql, (name, email))
    conn.commit()

    cursor.close()
    conn.close()
    return jsonify({"message": "User added successfully!"})

if __name__ == '__main__':
    app.run(debug=True, port=5000)
