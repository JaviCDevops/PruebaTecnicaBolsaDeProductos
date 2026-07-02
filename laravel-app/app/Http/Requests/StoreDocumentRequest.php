<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'pdf_file' => [
                'required',
                File::types(['pdf'])->max(10 * 1024),
            ],
            'watermark_image' => [
                'required',
                File::types(['png', 'jpg', 'jpeg'])->max(5 * 1024),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título del documento es obligatorio.',
            'pdf_file.required' => 'Debes seleccionar un archivo PDF.',
            'pdf_file.mimes' => 'El archivo debe ser un PDF.',
            'watermark_image.required' => 'Debes seleccionar una imagen de marca de agua.',
            'watermark_image.mimes' => 'La marca de agua debe ser PNG o JPG.',
        ];
    }
}
