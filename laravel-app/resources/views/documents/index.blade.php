@extends('layouts.app')

@section('title', 'Mis documentos')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <style>
        .dt-container {
            font-size: 0.875rem;
        }
        .dt-paging-button.current,
        .dt-paging-button.current:hover {
            background: #05AD98 !important;
            border-color: #05AD98 !important;
            color: white !important;
        }
        .dt-paging-button:hover:not(.current) {
            background: #E6F8F5 !important;
            border-color: #05AD98 !important;
            color: #05AD98 !important;
        }
        .dt-input:focus {
            outline: none;
            border-color: #05AD98;
            box-shadow: 0 0 0 1px #05AD98;
        }
        .dt-search input {
            background: white;
            border: 1px solid rgba(135, 135, 135, 0.3);
            border-radius: 0.75rem;
            padding: 0.5rem 0.75rem;
            color: #878787;
        }
        .dt-search label {
            color: #878787;
            margin-right: 0.5rem;
        }
        .dt-length select {
            background: white;
            border: 1px solid rgba(135, 135, 135, 0.3);
            border-radius: 0.5rem;
            padding: 0.25rem 0.5rem;
            color: #878787;
        }
        .dt-length label {
            color: #878787;
        }
        .dt-info {
            color: #878787;
        }
        table.dataTable thead th {
            color: #878787;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 1px solid rgba(135, 135, 135, 0.15);
        }
        table.dataTable tbody td {
            color: #878787;
            border-bottom: 1px solid rgba(135, 135, 135, 0.1);
        }
        table.dataTable tbody tr:hover {
            background-color: rgba(5, 173, 152, 0.05);
        }
        table.dataTable > thead > tr > th,
        table.dataTable > thead > tr > td {
            border-bottom: 1px solid rgba(135, 135, 135, 0.15);
        }
    </style>
@endpush

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-muted">Mis documentos</h1>
            <p class="text-muted/80 mt-1">Gestiona tus contratos con marca de agua aplicada.</p>
        </div>
        <a href="{{ route('documents.create') }}" class="btn-primary inline-flex items-center justify-center space-x-2 text-white font-semibold px-6 py-3 rounded-xl">
            <i data-lucide="upload" class="w-5 h-5"></i>
            <span>Subir documento</span>
        </a>
    </div>

    @if ($documents->isEmpty())
        <div class="glass rounded-2xl p-12 text-center">
            <div class="w-20 h-20 rounded-full bg-brand-light flex items-center justify-center mx-auto mb-4">
                <i data-lucide="folder-open" class="w-10 h-10 text-brand"></i>
            </div>
            <h3 class="text-xl font-semibold text-muted mb-2">No tienes documentos aún</h3>
            <p class="text-muted/80 mb-6">Sube tu primer contrato para aplicarle una marca de agua.</p>
            <a href="{{ route('documents.create') }}" class="btn-primary inline-flex items-center space-x-2 text-white font-semibold px-6 py-3 rounded-xl">
                <i data-lucide="plus" class="w-5 h-5"></i>
                <span>Nuevo documento</span>
            </a>
        </div>
    @else
        <div class="glass rounded-2xl overflow-hidden border border-muted/15 p-6">
            <div class="overflow-x-auto">
                <table id="documents-table" class="w-full text-left">
                    <thead class="bg-brand-light/50 text-muted text-sm uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Nombre</th>
                            <th class="px-4 py-3 font-semibold">Nombre del archivo</th>
                            <th class="px-4 py-3 font-semibold">Tamaño</th>
                            <th class="px-4 py-3 font-semibold">Estado</th>
                            <th class="px-4 py-3 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            @php
                                $statusColors = [
                                    'pending' => 'bg-muted/10 text-muted border-muted/20',
                                    'processing' => 'bg-amber-50 text-amber-600 border-amber-200',
                                    'completed' => 'bg-brand-light text-brand-dark border-brand/30',
                                    'failed' => 'bg-red-50 text-red-600 border-red-200',
                                ];
                                $statusLabel = match($document->status) {
                                    'completed' => 'Procesado',
                                    'failed' => 'Error',
                                    default => ucfirst($document->status),
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-muted font-medium">{{ $document->title }}</td>
                                <td class="px-4 py-3 text-muted/80">{{ $document->original_name }}</td>
                                <td class="px-4 py-3 text-muted/80">{{ $document->formattedSize() }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium border {{ $statusColors[$document->status] ?? $statusColors['pending'] }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end space-x-4">
                                        @if ($document->processed_path)
                                            <a href="{{ route('documents.download', $document) }}" class="text-brand hover:text-brand-dark text-sm font-medium flex items-center space-x-1 transition-colors">
                                                <i data-lucide="download" class="w-4 h-4"></i>
                                                <span>Descargar</span>
                                            </a>
                                        @else
                                            <span class="text-muted/60 text-sm flex items-center space-x-1">
                                                <i data-lucide="clock" class="w-4 h-4"></i>
                                                <span>En proceso</span>
                                            </span>
                                        @endif

                                        <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('¿Estás seguro de eliminar este documento?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-muted hover:text-red-500 transition-colors flex items-center space-x-1 text-sm">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                <span>Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            new DataTable('#documents-table', {
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.0.8/i18n/es-ES.json'
                },
                order: [[0, 'asc']],
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                searching: true,
                info: true,
                paging: true,
            });
        });
    </script>
@endpush
