<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use App\Services\DocumentProcessingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    private const DISK = 'local';

    public function __construct(
        private readonly DocumentProcessingService $processingService
    ) {
    }

    public function index(): View
    {
        $documents = auth()->user()
            ->documents()
            ->latest()
            ->get();

        return view('documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('documents.create');
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pdf = $validated['pdf_file'];
        $watermark = $validated['watermark_image'];

        try {
            $processedContent = $this->processingService->applyWatermark($pdf, $watermark);
            $processedPath = $this->processingService->storeProcessedDocument($processedContent);
            $originalPath = $this->processingService->storeOriginalDocument($pdf);

            $document = auth()->user()->documents()->create([
                'title' => $validated['title'],
                'original_name' => $pdf->getClientOriginalName(),
                'original_path' => $originalPath,
                'processed_path' => $processedPath,
                'file_size' => strlen($processedContent),
                'status' => 'completed',
            ]);

            Log::info('Documento procesado correctamente', [
                'document_id' => $document->id,
                'user_id' => auth()->id(),
                'title' => $document->title,
            ]);

            return redirect()
                ->route('documents.index')
                ->with('success', 'Documento procesado correctamente.');
        } catch (\Throwable $exception) {
            Log::error('Error al procesar documento', [
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('documents.index')
                ->with('error', 'No se pudo procesar el documento. Inténtalo de nuevo.');
        }
    }

    public function destroy(Document $document): RedirectResponse
    {
        abort_if(auth()->id() !== $document->user_id, 403);

        DB::transaction(function () use ($document) {
            if ($document->original_path) {
                Storage::disk(self::DISK)->delete($document->original_path);
            }

            if ($document->processed_path) {
                Storage::disk(self::DISK)->delete($document->processed_path);
            }

            $document->delete();
        });

        Log::info('Documento eliminado', [
            'document_id' => $document->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Documento eliminado correctamente.');
    }

    public function download(Document $document): StreamedResponse
    {
        abort_if(auth()->id() !== $document->user_id, 403);
        abort_if(! $document->processed_path || ! Storage::disk(self::DISK)->exists($document->processed_path), 404);

        return Storage::disk(self::DISK)->download(
            $document->processed_path,
            $document->original_name ?? 'documento.pdf'
        );
    }
}
