# app/services/face_optimizer.py
import asyncio
import concurrent.futures
from app.services.face_encoder import face_encoder 

class FaceRecognitionOptimizer:
    def __init__(self):
        self.thread_pool = concurrent.futures.ThreadPoolExecutor(max_workers=2)
    
    async def recognize_batch(self, image_paths):
        """Process multiple images concurrently"""
        loop = asyncio.get_event_loop()
        tasks = [
            loop.run_in_executor(self.thread_pool, face_encoder.recognize_face, path)
            for path in image_paths
        ]
        return await asyncio.gather(*tasks)