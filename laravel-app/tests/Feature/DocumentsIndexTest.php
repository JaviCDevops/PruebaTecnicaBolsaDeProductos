<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentsIndexTest extends TestCase
{
    public function test_vista_index_muestra_datatable(): void
    {
        $user = User::factory()->create([
            'email' => 'datatable_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
        ]);

        Document::create([
            'user_id' => $user->id,
            'title' => 'Contrato de prueba',
            'original_name' => 'contrato.pdf',
            'original_path' => 'documents/originals/test.pdf',
            'processed_path' => 'documents/processed/test.pdf',
            'file_size' => 1024,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)
            ->get(route('documents.index'));

        $response->assertOk();
        $response->assertSee('id="documents-table"', false);
        $response->assertSee('cdn.datatables.net');
    }
}
