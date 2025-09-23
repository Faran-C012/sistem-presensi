import mysql.connector

def get_db_connection():
    try:
        return mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="pkl_db"
        )
    except Exception as e:
        print("Database error:", e)
        return None