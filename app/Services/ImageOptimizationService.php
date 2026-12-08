<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\EncodedImageInterface;
use RuntimeException;

class ImageOptimizationService
{
    /**
     * Perfiles de optimización según el uso de la imagen en la web.
     * Cada perfil define dimensiones máximas, presupuesto objetivo de peso
     * y escalones de calidad WebP para reducir el peso al máximo manteniendo nitidez.
     */
    private const PROFILES = [
        'hero' => [
            'max_width' => 1920,
            'max_height' => 1080,
            'target_bytes' => 220 * 1024, // 220 KB
            'hard_max_bytes' => 420 * 1024,
            'qualities' => [80, 72, 64, 54, 46],
        ],
        'card' => [
            'max_width' => 1280,
            'max_height' => 960,
            'target_bytes' => 120 * 1024, // 120 KB
            'hard_max_bytes' => 260 * 1024,
            'qualities' => [78, 68, 58, 50, 42],
        ],
        'modal' => [
            'max_width' => 1400,
            'max_height' => 1050,
            'target_bytes' => 150 * 1024, // 150 KB
            'hard_max_bytes' => 300 * 1024,
            'qualities' => [78, 68, 60, 50, 44],
        ],
        'icon' => [
            'max_width' => 512,
            'max_height' => 512,
            'target_bytes' => 45 * 1024, // 45 KB
            'hard_max_bytes' => 90 * 1024,
            'qualities' => [80, 70, 60, 50],
        ],
    ];

    /**
     * Convierte cualquier imagen subida a WebP optimizado, corrige orientación EXIF,
     * elimina metadatos, redimensiona proporcionalmente y comprime de forma adaptativa.
     *
     * @return array{
     *   path: string,
     *   url: string,
     *   format: string,
     *   width: int,
     *   height: int,
     *   quality: int,
     *   original_bytes: int,
     *   optimized_bytes: int,
     *   saved_bytes: int,
     *   saved_percent: float,
     *   human_original: string,
     *   human_optimized: string,
     *   message: string
     * }
     */
    public function storeAsOptimizedWebp(
        UploadedFile $file,
        string $scope,
        string $context = 'card'
    ): array {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw new RuntimeException('No se pudo leer el archivo temporal de la imagen.');
        }

        $originalBytes = max(1, (int) ($file->getSize() ?: filesize($realPath)));
        $profile = self::PROFILES[$context] ?? self::PROFILES['card'];
        $safeScope = Str::slug($scope) ?: 'general';

        $manager = $this->createManager();

        try {
            $image = $manager->decodePath($realPath);
        } catch (\Throwable $e) {
            throw new RuntimeException('El archivo no es una imagen válida o está dañado.', 0, $e);
        }

        // 1. Corregir orientación EXIF (fotos verticales de celular)
        try {
            $image->orient();
        } catch (\Throwable $e) {
            // Ignorar si la imagen no tiene EXIF o no requiere orientación
        }

        // 2. Redimensionar proporcionalmente sin ampliar imágenes pequeñas
        $image->scaleDown($profile['max_width'], $profile['max_height']);

        // 3. Compresión adaptativa a WebP eliminando metadatos (strip: true)
        [$encoded, $usedQuality] = $this->encodeAdaptively($image, $profile);

        // 4. Si aún supera hard_max_bytes (imagen muy compleja), reducir un 20% adicional
        if ($encoded->size() > $profile['hard_max_bytes'] && $image->width() > 640) {
            $image->scaleDown(
                (int) round($image->width() * 0.8),
                (int) round($image->height() * 0.8)
            );
            [$encoded, $usedQuality] = $this->encodeAdaptively($image, $profile);
        }

        // 5. Escritura atómica en public/img/uploads/{scope}/{slug}.webp
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'imagen';
        $baseName = Str::limit($baseName, 60, '');
        $filename = $baseName . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5)) . '.webp';

        $relativeDir = 'img/uploads/' . $safeScope;
        $targetDir = public_path($relativeDir);
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0775, true) && ! is_dir($targetDir)) {
            throw new RuntimeException('No se pudo crear el directorio de subida de imágenes.');
        }

        $finalPath = $targetDir . DIRECTORY_SEPARATOR . $filename;
        $tempPath = $finalPath . '.tmp';

        $bytesWritten = file_put_contents($tempPath, $encoded->toString(), LOCK_EX);
        if ($bytesWritten === false || ! is_file($tempPath)) {
            @unlink($tempPath);
            throw new RuntimeException('No se pudo guardar la imagen optimizada en disco.');
        }

        if (! @rename($tempPath, $finalPath)) {
            @unlink($tempPath);
            throw new RuntimeException('No se pudo finalizar el guardado de la imagen.');
        }

        $optimizedBytes = (int) filesize($finalPath);
        $savedBytes = max(0, $originalBytes - $optimizedBytes);
        $savedPercent = $originalBytes > 0
            ? round((($originalBytes - $optimizedBytes) / $originalBytes) * 100, 1)
            : 0.0;

        $relativePath = $relativeDir . '/' . $filename;
        $humanOriginal = $this->formatBytes($originalBytes);
        $humanOptimized = $this->formatBytes($optimizedBytes);

        $savingsText = $savedPercent > 0
            ? " (-{$savedPercent}%, antes {$humanOriginal})"
            : '';

        return [
            'path' => $relativePath,
            'url' => asset($relativePath),
            'format' => 'webp',
            'width' => $image->width(),
            'height' => $image->height(),
            'quality' => $usedQuality,
            'original_bytes' => $originalBytes,
            'optimized_bytes' => $optimizedBytes,
            'saved_bytes' => $savedBytes,
            'saved_percent' => $savedPercent,
            'human_original' => $humanOriginal,
            'human_optimized' => $humanOptimized,
            'message' => "Imagen optimizada a WebP: {$humanOptimized} ({$image->width()}×{$image->height()}){$savingsText}.",
        ];
    }

    /**
     * Elimina de forma segura una imagen previamente subida (solo bajo public/img/uploads/).
     */
    public function deleteUploaded(?string $relativePath): bool
    {
        $clean = ltrim(str_replace('\\', '/', trim((string) $relativePath)), '/');
        if (! Str::startsWith($clean, 'img/uploads/') || str_contains($clean, '..')) {
            return false;
        }

        $fullPath = public_path($clean);
        if (is_file($fullPath)) {
            return @unlink($fullPath);
        }

        return false;
    }

    /**
     * Prueba escalones de calidad WebP descendentes hasta alcanzar el presupuesto objetivo.
     *
     * @return array{0: EncodedImageInterface, 1: int}
     */
    private function encodeAdaptively(object $image, array $profile): array
    {
        $qualities = $profile['qualities'];
        $targetBytes = $profile['target_bytes'];

        $bestEncoded = null;
        $bestQuality = $qualities[0];

        foreach ($qualities as $quality) {
            $encoded = $image->encode(new WebpEncoder(quality: $quality, strip: true));
            $bestEncoded = $encoded;
            $bestQuality = $quality;

            if ($encoded->size() <= $targetBytes) {
                break;
            }
        }

        return [$bestEncoded, $bestQuality];
    }

    private function createManager(): ImageManager
    {
        $driver = extension_loaded('imagick') ? ImagickDriver::class : GdDriver::class;

        return ImageManager::usingDriver($driver);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            return number_format($bytes / (1024 * 1024), 2) . ' MB';
        }

        return number_format(max(1, $bytes) / 1024, 1) . ' KB';
    }
}
