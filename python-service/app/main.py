import uvicorn
from fastapi import FastAPI

from app.api.watermark import router as watermark_router
from app.core.config import settings

app = FastAPI(
    title=settings.app_name,
    version="1.0.0",
    description="Microservicio para aplicar marcas de agua en documentos PDF.",
)

app.include_router(watermark_router)


if __name__ == "__main__":
    uvicorn.run(
        "app.main:app",
        host=settings.host,
        port=settings.port,
        log_level=settings.log_level,
    )
