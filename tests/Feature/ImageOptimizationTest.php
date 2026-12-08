<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        parent::tearDown();
    }

    /**
     * Genera una imagen real con variación cromática y textura para probar compresión real.
     */
    private function makeRealisticUploadedImage(string $name, int $width, int $height, string $format = 'png'): UploadedFile
    {
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('imgtest_', true) . '.' . $format;
        $img = imagecreatetruecolor($width, $height);

        // Dibujar degradado + bloques de color variados para generar peso real
        for ($y = 0; $y < $height; $y += 4) {
            $color = imagecolorallocate($img, ($y * 3) % 255, ($y * 5 + 40) % 255, ($y * 7 + 80) % 255);
            imagefilledrectangle($img, 0, $y, $width, $y + 3, $color);
        }
        for ($i = 0; $i < 400; $i++) {
            $c = imagecolorallocate($img, ($i * 37) % 255, ($i * 73) % 255, ($i * 19) % 255);
            imagefilledellipse($img, ($i * 53) % $width, ($i * 97) % $height, 36, 36, $c);
        }

        if ($format === 'jpg') {
            imagejpeg($img, $tmpPath, 95);
            $mime = 'image/jpeg';
        } else {
            imagepng($img, $tmpPath, 0); // PNG sin comprimir (archivo grande)
            $mime = 'image/png';
        }
        imagedestroy($img);

        $this->createdFiles[] = $tmpPath;

        return new UploadedFile($tmpPath, $name, $mime, null, true);
    }

    public function test_large_png_upload_is_converted_to_webp_downscaled_and_compressed(): void
    {
        $file = $this->makeRealisticUploadedImage('foto-laguna.png', 2400, 1600, 'png');
        $originalSize = filesize($file->getRealPath());

        $response = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/comunidades/upload', [
                'image' => $file,
                'context' => 'card',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'ok' => true,
                'format' => 'webp',
            ]);

        $path = $response->json('path');
        $fullPath = public_path($path);
        $this->createdFiles[] = $fullPath;

        $this->assertStringEndsWith('.webp', $path);
        $this->assertStringStartsWith('img/uploads/comunidades/', $path);
        $this->assertFileExists($fullPath);

        // Verificar MIME real del archivo en disco
        $info = getimagesize($fullPath);
        $this->assertSame('image/webp', $info['mime']);
        $this->assertLessThanOrEqual(1280, $info[0]);
        $this->assertLessThanOrEqual(960, $info[1]);

        // Verificar reducción sustancial de peso
        $optimizedSize = filesize($fullPath);
        $this->assertLessThan($originalSize, $optimizedSize);
        $this->assertGreaterThan(50, $response->json('saved_percent'));
    }

    public function test_hero_and_icon_contexts_respect_dimension_limits(): void
    {
        // Hero: 2800x1800 -> max 1920x1080
        $heroFile = $this->makeRealisticUploadedImage('portada.jpg', 2800, 1800, 'jpg');
        $heroRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/gastronomia/upload', [
                'image' => $heroFile,
                'context' => 'hero',
            ])
            ->assertStatus(201);

        $heroFull = public_path($heroRes->json('path'));
        $this->createdFiles[] = $heroFull;
        $heroInfo = getimagesize($heroFull);
        $this->assertSame('image/webp', $heroInfo['mime']);
        $this->assertLessThanOrEqual(1920, $heroInfo[0]);
        $this->assertLessThanOrEqual(1080, $heroInfo[1]);

        // Icon: 1000x1000 -> max 512x512
        $iconFile = $this->makeRealisticUploadedImage('regla.png', 1000, 1000, 'png');
        $iconRes = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/consejos-recomendaciones/upload', [
                'image' => $iconFile,
                'context' => 'icon',
            ])
            ->assertStatus(201);

        $iconFull = public_path($iconRes->json('path'));
        $this->createdFiles[] = $iconFull;
        $iconInfo = getimagesize($iconFull);
        $this->assertSame('image/webp', $iconInfo['mime']);
        $this->assertLessThanOrEqual(512, $iconInfo[0]);
        $this->assertLessThanOrEqual(512, $iconInfo[1]);
    }

    public function test_home_editor_upload_endpoint_converts_to_webp(): void
    {
        $file = $this->makeRealisticUploadedImage('cenote.jpg', 1800, 1200, 'jpg');

        $res = $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/pagina-principal/upload', [
                'image' => $file,
                'context' => 'card',
            ])
            ->assertStatus(201)
            ->assertJson(['ok' => true, 'format' => 'webp']);

        $fullPath = public_path($res->json('path'));
        $this->createdFiles[] = $fullPath;

        $this->assertStringStartsWith('img/uploads/home/', $res->json('path'));
        $this->assertFileExists($fullPath);
        $this->assertSame('image/webp', getimagesize($fullPath)['mime']);
    }

    public function test_non_image_upload_is_rejected_with_validation_error(): void
    {
        $badFile = UploadedFile::fake()->createWithContent('malicioso.txt', 'no soy una imagen');

        $this->withSession(['admin_authenticated' => true])
            ->postJson('/admin/paginas/comunidades/upload', [
                'image' => $badFile,
            ])
            ->assertStatus(422);
    }

    public function test_unauthenticated_upload_is_blocked(): void
    {
        $file = UploadedFile::fake()->image('foto.jpg', 100, 100);

        $this->post('/admin/paginas/comunidades/upload', ['image' => $file])
            ->assertRedirect('/admin/login');
    }
}
