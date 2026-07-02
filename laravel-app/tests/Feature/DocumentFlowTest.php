<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentFlowTest extends TestCase
{
    private const CSRF_TOKEN = 'test-csrf-token';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['_token' => self::CSRF_TOKEN]);
    }

    public function test_subida_exitosa_crea_registro(): void
    {
        Storage::fake('local');
        $this->ensureTestFilesExist();

        $user = User::factory()->create([
            'email' => 'testflow_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
        ]);

        $pdfPath = '/tmp/test_input.pdf';
        $imagePath = '/tmp/test_watermark.png';

        $pdf = new UploadedFile($pdfPath, 'test_input.pdf', 'application/pdf', null, true);
        $image = new UploadedFile($imagePath, 'test_watermark.png', 'image/png', null, true);

        $response = $this->actingAs($user)
            ->post(route('documents.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Contrato de prueba',
                'pdf_file' => $pdf,
                'watermark_image' => $image,
            ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('documents', [
            'user_id' => $user->id,
            'title' => 'Contrato de prueba',
            'status' => 'completed',
        ]);

        $document = Document::where('user_id', $user->id)->first();
        $this->assertNotNull($document);
        Storage::disk('local')->assertExists($document->processed_path);
    }

    public function test_proceso_fallido_no_crea_registro(): void
    {
        Storage::fake('local');

        $user = User::factory()->create([
            'email' => 'testflowfail_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
        ]);

        $pdf = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $image = UploadedFile::fake()->image('watermark.png');

        $response = $this->actingAs($user)
            ->post(route('documents.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Contrato inválido',
                'pdf_file' => $pdf,
                'watermark_image' => $image,
            ]);

        $response->assertRedirect(route('documents.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('documents', [
            'user_id' => $user->id,
            'title' => 'Contrato inválido',
        ]);
    }
}
