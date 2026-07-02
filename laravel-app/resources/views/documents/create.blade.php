@extends('layouts.app')

@section('title', 'Subir documento')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('documents.index') }}" class="text-muted hover:text-brand flex items-center space-x-2 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Volver al listado</span>
        </a>
    </div>

    <div class="glass rounded-2xl p-8 shadow-card">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-muted">Subir nuevo documento</h1>
            <p class="text-muted/80 mt-1">Selecciona un PDF y una imagen para aplicar la marca de agua.</p>
        </div>

        <form id="uploadForm" method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-muted mb-2">Título del documento</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="w-full bg-white border border-muted/30 rounded-xl py-3 px-4 text-muted placeholder-muted/60 focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition-colors"
                    placeholder="Ej: Contrato de servicios"
                    required
                >
                @error('title')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pdf_file" class="block text-sm font-medium text-muted mb-2">Archivo PDF</label>
                <div class="relative">
                    <input
                        type="file"
                        id="pdf_file"
                        name="pdf_file"
                        accept=".pdf,application/pdf"
                        class="block w-full text-sm text-muted file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-light file:text-brand hover:file:bg-brand/20 file:transition-colors bg-white border border-muted/30 rounded-xl cursor-pointer"
                        required
                    >
                </div>
                @error('pdf_file')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="watermark_image" class="block text-sm font-medium text-muted mb-2">Imagen de marca de agua (PNG o JPG)</label>
                <div class="relative">
                    <input
                        type="file"
                        id="watermark_image"
                        name="watermark_image"
                        accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                        class="block w-full text-sm text-muted file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-light file:text-brand hover:file:bg-brand/20 file:transition-colors bg-white border border-muted/30 rounded-xl cursor-pointer"
                        required
                    >
                </div>
                @error('watermark_image')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div id="loadingState" class="hidden rounded-xl bg-brand-light border border-brand/30 p-4">
                <div class="flex items-center space-x-4">
                    <div class="spinner"></div>
                    <div>
                        <p class="text-brand-dark font-medium">Procesando documento...</p>
                        <p class="text-brand/80 text-sm">El motor de procesamiento está aplicando la marca de agua.</p>
                    </div>
                </div>
            </div>

            <button id="submitBtn" type="submit" class="w-full btn-primary text-white font-semibold py-3 rounded-xl flex items-center justify-center space-x-2">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
                <span>Aplicar marca de agua</span>
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('uploadForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const loading = document.getElementById('loadingState');

        btn.disabled = true;
        btn.classList.add('opacity-60', 'cursor-not-allowed');
        loading.classList.remove('hidden');
    });
</script>
@endsection
