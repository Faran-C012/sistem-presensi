import os
from pydantic_settings import BaseSettings

class Settings(BaseSettings):
    # Database Configuration
    DB_HOST: str = "localhost"
    DB_USER: str = "root"
    DB_PASSWORD: str = ""
    DB_NAME: str = "presensi_db"
    
    # Face Recognition Settings
    FACE_TOLERANCE: float = 0.6
    FACE_MODEL: str = "hog"  # or "cnn" for better accuracy but slower
    FACE_ENCODINGS_PATH: str = "data/known_faces"
    
    # API Settings
    API_HOST: str = "0.0.0.0"
    API_PORT: int = 8000
    DEBUG: bool = True
    
    class Config:
        env_file = ".env"

settings = Settings()