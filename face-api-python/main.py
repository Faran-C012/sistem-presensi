from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from app.routes import face, presensi
import uvicorn
from config import settings

app = FastAPI(
    title="Face Recognition Presensi API",
    description="API untuk sistem presensi dengan face recognition",
    version="1.0.0"
)

# CORS Middlewares
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Ganti dengan domain web PHP di production
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Include routers
app.include_router(face.router)
app.include_router(presensi.router)

@app.get("/")
async def root():
    return {"message": "Face Recognition Presensi API", "status": "running"}

@app.get("/health")
async def health_check():
    return {"status": "healthy", "service": "face-recognition-api"}

if __name__ == "__main__":
    uvicorn.run(
        "main:app",
        host=settings.API_HOST,
        port=settings.API_PORT,
        reload=settings.DEBUG
    )