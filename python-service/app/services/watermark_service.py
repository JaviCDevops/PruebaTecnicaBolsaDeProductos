import os
from pathlib import Path

import fitz
import magic
from PIL import Image


class WatermarkService:
    ALLOWED_PDF_TYPES = {"application/pdf"}
    ALLOWED_IMAGE_TYPES = {"image/png", "image/jpeg", "image/jpg"}
    ALLOWED_PDF_EXTENSIONS = {".pdf"}
    ALLOWED_IMAGE_EXTENSIONS = {".png", ".jpg", ".jpeg"}

    @staticmethod
    def validate_extensions(pdf_file, image_file) -> None:
        pdf_extension = Path(pdf_file.filename or "").suffix.lower()
        if pdf_extension not in WatermarkService.ALLOWED_PDF_EXTENSIONS:
            raise ValueError("El archivo debe tener extensión .pdf")

        image_extension = Path(image_file.filename or "").suffix.lower()
        if image_extension not in WatermarkService.ALLOWED_IMAGE_EXTENSIONS:
            raise ValueError("La imagen debe tener extensión .png, .jpg o .jpeg")

    @staticmethod
    def validate_files(pdf_path: str, watermark_path: str) -> None:
        pdf_mime = magic.from_file(pdf_path, mime=True)
        watermark_mime = magic.from_file(watermark_path, mime=True)

        if pdf_mime not in WatermarkService.ALLOWED_PDF_TYPES:
            raise ValueError(f"El archivo PDF no es válido. Tipo detectado: {pdf_mime}")

        if watermark_mime not in WatermarkService.ALLOWED_IMAGE_TYPES:
            raise ValueError(f"La imagen de marca de agua no es válida. Tipo detectado: {watermark_mime}")

    @staticmethod
    def _prepare_watermark(watermark_path: str, output_path: str, opacity: float) -> None:
        with Image.open(watermark_path) as img:
            rgba = img.convert("RGBA")
            r, g, b, alpha = rgba.split()
            alpha = alpha.point(lambda p: int(p * opacity))
            rgba.putalpha(alpha)
            rgba.save(output_path, format="PNG")

    @staticmethod
    def apply_watermark(
        pdf_path: str,
        watermark_path: str,
        output_path: str,
        opacity: float = 0.25,
    ) -> str:
        doc = fitz.open(pdf_path)

        if doc.page_count == 0:
            doc.close()
            raise ValueError("El PDF no contiene páginas.")

        processed_watermark_path = output_path + ".watermark.png"
        WatermarkService._prepare_watermark(watermark_path, processed_watermark_path, opacity)

        try:
            for page_number in range(doc.page_count):
                page = doc[page_number]
                rect = page.rect

                max_size = min(rect.width, rect.height) * 0.6
                center_x = rect.x0 + rect.width / 2
                center_y = rect.y0 + rect.height / 2
                watermark_rect = fitz.Rect(
                    center_x - max_size / 2,
                    center_y - max_size / 2,
                    center_x + max_size / 2,
                    center_y + max_size / 2,
                )

                page.insert_image(
                    watermark_rect,
                    filename=processed_watermark_path,
                    overlay=True,
                    keep_proportion=True,
                )

            doc.save(output_path)
        finally:
            doc.close()
            if os.path.exists(processed_watermark_path):
                os.remove(processed_watermark_path)

        if not os.path.exists(output_path):
            raise RuntimeError("El archivo PDF procesado no se pudo guardar.")

        return output_path
