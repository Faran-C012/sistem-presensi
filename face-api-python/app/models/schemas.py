# app/models/schemas.py
from pydantic import BaseModel, validator

class FaceRegisterRequest(BaseModel):
    student_id: int
    image_base64: str  # Or handle file upload properly
    
    @validator('student_id')
    def validate_student_id(cls, v):
        if v <= 0:
            raise ValueError('Student ID must be positive')
        return v