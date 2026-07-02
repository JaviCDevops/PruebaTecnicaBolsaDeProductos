<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:cmny7Rx5y43Qr3ooC/l/XyidL4rggTA702Ev0LUKJIg=']);
        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => ':memory:']);

        DB::purge();
        DB::reconnect();

        $this->artisan('migrate');
    }

    protected function ensureTestFilesExist(): void
    {
        $pdfPath = '/tmp/test_input.pdf';
        $imagePath = '/tmp/test_watermark.png';

        if (! file_exists($pdfPath)) {
            $this->generateTestPdf($pdfPath);
        }

        if (! file_exists($imagePath)) {
            $this->generateTestImage($imagePath);
        }
    }

    protected function generateTestPdf(string $path): void
    {
        $pdf = "%PDF-1.4\n";
        $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>\nendobj\n";
        $pdf .= "4 0 obj\n<< /Length 44 >>\nstream\nBT /F1 12 Tf 100 700 Td (Test PDF) Tj ET\nendstream\nendobj\n";
        $pdf .= "xref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000214 00000 n \n";
        $pdf .= "trailer\n<< /Size 5 /Root 1 0 R >>\nstartxref\n309\n%%EOF";

        file_put_contents($path, $pdf);
    }

    protected function generateTestImage(string $path): void
    {
        $image = imagecreatetruecolor(400, 400);
        $transparent = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefill($image, 0, 0, $transparent);
        $red = imagecolorallocate($image, 255, 0, 0);
        imagestring($image, 5, 100, 180, 'WATERMARK', $red);
        imagepng($image, $path);
        imagedestroy($image);
    }
}
