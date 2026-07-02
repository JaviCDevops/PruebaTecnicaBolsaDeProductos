<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndTest extends TestCase
{
    private const TOKEN_CSRF = 'e2e-csrf-token';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['_token' => self::TOKEN_CSRF]);
    }

    public function test_ciclo_completo_documento(): void
    {
        $this->ensureTestFilesExist();

        $usuario = User::factory()->create([
            'email' => 'e2e_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
        ]);

        $rutaPdf = '/tmp/test_input.pdf';
        $rutaImagen = '/tmp/test_watermark.png';

        $this->iniciar_sesion($usuario->email);
        $documento = $this->subir_documento($rutaPdf, $rutaImagen);
        $this->verificar_documento_en_listado($documento);
        $this->descargar_documento($documento);
        $this->eliminar_documento($documento);
    }

    private function extraer_token_csrf(string $html): string
    {
        preg_match('/name="_token" value="([^"]+)"/', $html, $coincidencias);
        $this->assertArrayHasKey(1, $coincidencias, 'No se encontró el token CSRF en el HTML');

        return $coincidencias[1];
    }

    private function iniciar_sesion(string $email): void
    {
        $respuesta = $this->post(route('login.store'), [
            '_token' => self::TOKEN_CSRF,
            'email' => $email,
            'password' => 'password',
        ]);

        $respuesta->assertRedirect(route('documents.index'));
        $this->assertAuthenticated();

        $this->withSession(['_token' => session('_token')]);
    }

    private function subir_documento(string $rutaPdf, string $rutaImagen): Document
    {
        $respuestaCrear = $this->get(route('documents.create'));
        $token = $this->extraer_token_csrf($respuestaCrear->getContent());

        $pdf = new UploadedFile($rutaPdf, 'contrato.pdf', 'application/pdf', null, true);
        $imagen = new UploadedFile($rutaImagen, 'marca.png', 'image/png', null, true);

        $respuesta = $this->post(route('documents.store'), [
            '_token' => $token,
            'title' => 'Contrato E2E',
            'pdf_file' => $pdf,
            'watermark_image' => $imagen,
        ]);

        $respuesta->assertRedirect(route('documents.index'));
        $respuesta->assertSessionHas('success');

        $documento = Document::where('title', 'Contrato E2E')->first();
        $this->assertNotNull($documento);
        $this->assertEquals('completed', $documento->status);

        return $documento;
    }

    private function verificar_documento_en_listado(Document $documento): void
    {
        $respuesta = $this->get(route('documents.index'));
        $respuesta->assertOk();
        $respuesta->assertSee($documento->title);
        $respuesta->assertSee('id="documents-table"', false);
    }

    private function descargar_documento(Document $documento): void
    {
        $respuesta = $this->get(route('documents.download', $documento));
        $respuesta->assertOk();
        $respuesta->assertHeader('content-type', 'application/pdf');
    }

    private function eliminar_documento(Document $documento): void
    {
        $respuestaListado = $this->get(route('documents.index'));
        $token = $this->extraer_token_csrf($respuestaListado->getContent());

        $respuesta = $this->delete(route('documents.destroy', $documento), [
            '_token' => $token,
        ]);

        $respuesta->assertRedirect(route('documents.index'));
        $respuesta->assertSessionHas('success');

        $this->assertDatabaseMissing('documents', ['id' => $documento->id]);
        $this->assertFalse(Storage::disk('local')->exists($documento->original_path));
        $this->assertFalse(Storage::disk('local')->exists($documento->processed_path));
    }
}
