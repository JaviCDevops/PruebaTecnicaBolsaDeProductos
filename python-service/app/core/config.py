from pydantic_settings import BaseSettings


class Settings(BaseSettings):
    app_name: str = "Servicio de Marca de Agua"
    host: str = "0.0.0.0"
    port: int = 8000
    log_level: str = "info"

    class Config:
        env_prefix = "WATERMARK_"
        env_file = ".env"
        extra = "ignore"


settings = Settings()
