<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DocumentProcessingService
{
    public function applyWatermark(UploadedFile $pdf, UploadedFile $watermark): string
    {
        $url = config('services.python.url') . '/api/watermark';

        $response = Http::timeout(120)
            ->attach('pdf_file', $pdf->getContent(), $pdf->getClientOriginalName())
            ->attach('watermark_image', $watermark->getContent(), $watermark->getClientOriginalName())
            ->post($url);

        if (! $response->successful()) {
            throw new RuntimeException(
                $response->json('detail') ?? 'Error al comunicarse con el motor de procesamiento.'
            );
        }

        return $response->body();
    }

    public function storeProcessedDocument(string $content): string
    {
        $path = 'documents/processed/' . uniqid() . '.pdf';
        Storage::disk('local')->put($path, $content);

        return $path;
    }

    public function storeOriginalDocument(UploadedFile $file): string
    {
        return $file->store('documents/originals', 'local');
    }
}
