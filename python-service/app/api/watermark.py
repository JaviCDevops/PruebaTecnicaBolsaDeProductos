import io
import os
import tempfile
import traceback

import aiofiles
from fastapi import APIRouter, File, UploadFile, HTTPException, status
from fastapi.responses import StreamingResponse

from app.services.watermark_service import WatermarkService

router = APIRouter(prefix="/api", tags=["watermark"])

CHUNK_SIZE = 1024 * 1024


async def _write_in_chunks(source: UploadFile, destination_path: str) -> None:
    async with aiofiles.open(destination_path, "wb") as dest:
        while chunk := await source.read(CHUNK_SIZE):
            await dest.write(chunk)


@router.post("/watermark")
async def watermark_pdf(
    pdf_file: UploadFile = File(...),
    watermark_image: UploadFile = File(...),
):
    try:
        WatermarkService.validate_extensions(pdf_file, watermark_image)
    except ValueError as exc:
        raise HTTPException(
            status_code=status.HTTP_400_BAD_REQUEST,
            detail=str(exc),
        )

    with tempfile.TemporaryDirectory() as tmpdir:
        pdf_path = os.path.join(tmpdir, "input_document.pdf")
        watermark_path = os.path.join(tmpdir, "input_watermark")
        output_path = os.path.join(tmpdir, "watermarked.pdf")

        try:
            await _write_in_chunks(pdf_file, pdf_path)
            await _write_in_chunks(watermark_image, watermark_path)

            WatermarkService.validate_files(pdf_path, watermark_path)
            WatermarkService.apply_watermark(pdf_path, watermark_path, output_path)

            with open(output_path, "rb") as f:
                output_bytes = io.BytesIO(f.read())

            return StreamingResponse(
                output_bytes,
                media_type="application/pdf",
                headers={"Content-Disposition": 'attachment; filename="watermarked.pdf"'},
            )
        except HTTPException:
            raise
        except Exception as exc:
            traceback.print_exc()
            raise HTTPException(
                status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
                detail=f"Error al procesar el documento: {str(exc)}",
            )
