<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Saytdagi barcha karta va sahifa rasmlari (yangiliklar, kurslar, ustozlar) uchun yagona standart o'lcham (4:3).
     */
    public const STANDARD_WIDTH = 1200;

    public const STANDARD_HEIGHT = 900;

    /**
     * Nisbat farqi ushbu chegaradan kichik bo'lsa (masalan 4:3, 3:2, 16:10),
     * chetlari bilinmas darajada moslab to'liq to'ldiriladi; aks holda (9:16, 1:1, 21:9)
     * rasm siqilmasligi va yaqinlashib kesilib ketmasligi uchun yumshoq blur fonli to'liq moslashtirish qo'llanadi.
     */
    private const SMART_COVER_MISMATCH_LIMIT = 1.22;

    public function __construct(
        private FileUploadValidator $fileValidator
    ) {}

    /**
     * Yuklangan rasmni hech qanday cho'zilishsiz va xunuk yaqinlashishsiz
     * yagona standart 4:3 (1200×900) o'lchamga keltirib saqlash.
     */
    public function storeStandardCardImage(
        UploadedFile $file,
        string $directory = 'uploads',
        int $width = self::STANDARD_WIDTH,
        int $height = self::STANDARD_HEIGHT,
        bool $portraitFocus = false,
        int $quality = 86
    ): string {
        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new \RuntimeException("Yuklangan rasm faylini o'qib bo'lmadi.");
        }

        [$source, $srcWidth, $srcHeight, $mime] = $this->createImageResource($realPath);
        $source = $this->normalizeOrientation($realPath, $mime, $source, $srcWidth, $srcHeight);

        $canvas = $this->renderToStandardCanvas($source, $srcWidth, $srcHeight, $width, $height, $portraitFocus);
        imagedestroy($source);

        $extension = function_exists('imagewebp') ? 'webp' : 'jpg';
        $binary = $this->encodeImageBinary($canvas, $extension, $quality);
        imagedestroy($canvas);

        $path = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $binary);

        if (! Storage::disk('public')->exists($path)) {
            throw new \RuntimeException("Standart rasmni saqlab bo'lmadi: {$path}");
        }

        return $path;
    }

    /**
     * Bazada allaqachon saqlangan rasmni standart 4:3 (1200×900) o'lchamga o'tkazish.
     * Agar rasm allaqachon aniq shu o'lchamda bo'lsa, o'zgartirilmaydi va null qaytaradi.
     */
    public function normalizeStoredImage(
        string $existingPath,
        string $directory,
        int $width = self::STANDARD_WIDTH,
        int $height = self::STANDARD_HEIGHT,
        bool $portraitFocus = false,
        int $quality = 86
    ): ?string {
        $disk = Storage::disk('public');
        if (! $disk->exists($existingPath)) {
            return null;
        }

        $rawBytes = $disk->get($existingPath);
        if (! is_string($rawBytes) || $rawBytes === '') {
            return null;
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'stdimg_');
        if ($tmpFile === false) {
            return null;
        }

        try {
            file_put_contents($tmpFile, $rawBytes);

            $info = @getimagesize($tmpFile);
            if (! is_array($info) || empty($info[0]) || empty($info[1])) {
                return null;
            }

            if ((int) $info[0] === $width && (int) $info[1] === $height) {
                return null;
            }

            [$source, $srcWidth, $srcHeight, $mime] = $this->createImageResource($tmpFile);
            $source = $this->normalizeOrientation($tmpFile, $mime, $source, $srcWidth, $srcHeight);

            $canvas = $this->renderToStandardCanvas($source, $srcWidth, $srcHeight, $width, $height, $portraitFocus);
            imagedestroy($source);

            $extension = function_exists('imagewebp') ? 'webp' : 'jpg';
            $binary = $this->encodeImageBinary($canvas, $extension, $quality);
            imagedestroy($canvas);

            $newPath = trim($directory, '/').'/'.Str::uuid().'.'.$extension;
            $disk->put($newPath, $binary);

            if (! $disk->exists($newPath)) {
                return null;
            }

            return $newPath;
        } finally {
            @unlink($tmpFile);
        }
    }

    /**
     * Rasmni yagona standart o'lchamga sifatli joylash:
     * - Nisbati yaqin bo'lsa: tabiiy to'liq qoplash (portretlarda bosh qismi kesilmasligi uchun yuqoridan hisoblanadi).
     * - Nisbati katta farq qilsa (vertikal, kvadrat, juda keng): blur ambient fon + asl rasmni kesmasdan va siqmasdan markazga joylash.
     *
     * @param  \GdImage  $source
     * @return \GdImage
     */
    private function renderToStandardCanvas($source, int $srcWidth, int $srcHeight, int $targetWidth, int $targetHeight, bool $portraitFocus)
    {
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas) {
            throw new \RuntimeException('Standart rasm uchun canvas yaratilmadi.');
        }

        $bgColor = imagecolorallocate($canvas, 15, 23, 42);
        imagefill($canvas, 0, 0, $bgColor);
        imagealphablending($canvas, true);
        imagesavealpha($canvas, false);

        $sourceRatio = $srcWidth / max(1, $srcHeight);
        $targetRatio = $targetWidth / max(1, $targetHeight);
        $mismatch = max($sourceRatio / $targetRatio, $targetRatio / $sourceRatio);

        if ($mismatch <= self::SMART_COVER_MISMATCH_LIMIT) {
            if ($sourceRatio > $targetRatio) {
                $cropHeight = $srcHeight;
                $cropWidth = max(1, (int) round($srcHeight * $targetRatio));
                $srcX = (int) floor(($srcWidth - $cropWidth) / 2);
                $srcY = 0;
            } else {
                $cropWidth = $srcWidth;
                $cropHeight = max(1, (int) round($srcWidth / $targetRatio));
                $srcX = 0;
                $verticalAnchor = $portraitFocus ? 0.20 : 0.50;
                $srcY = (int) floor(($srcHeight - $cropHeight) * $verticalAnchor);
            }

            imagecopyresampled(
                $canvas,
                $source,
                0,
                0,
                $srcX,
                $srcY,
                $targetWidth,
                $targetHeight,
                $cropWidth,
                $cropHeight
            );

            return $canvas;
        }

        // 1. Yumshoq blur ambient fon (rasmning o'z rang palitrasidan)
        $blurW = 80;
        $blurH = max(1, (int) round($blurW / $targetRatio));
        $blurBuf = imagecreatetruecolor($blurW, $blurH);

        if ($blurBuf) {
            if ($sourceRatio > $targetRatio) {
                $bgCropH = $srcHeight;
                $bgCropW = max(1, (int) round($srcHeight * $targetRatio));
                $bgSrcX = (int) floor(($srcWidth - $bgCropW) / 2);
                $bgSrcY = 0;
            } else {
                $bgCropW = $srcWidth;
                $bgCropH = max(1, (int) round($srcWidth / $targetRatio));
                $bgSrcX = 0;
                $bgSrcY = (int) floor(($srcHeight - $bgCropH) / 2);
            }

            imagecopyresampled($blurBuf, $source, 0, 0, $bgSrcX, $bgSrcY, $blurW, $blurH, $bgCropW, $bgCropH);

            if (function_exists('imagefilter')) {
                for ($i = 0; $i < 6; $i++) {
                    @imagefilter($blurBuf, IMG_FILTER_GAUSSIAN_BLUR);
                }
                @imagefilter($blurBuf, IMG_FILTER_SMOOTH, 6);
                @imagefilter($blurBuf, IMG_FILTER_BRIGHTNESS, -24);
            }

            imagecopyresampled($canvas, $blurBuf, 0, 0, 0, 0, $targetWidth, $targetHeight, $blurW, $blurH);
            imagedestroy($blurBuf);
        }

        // 2. Asl rasmni nisbatini 100% saqlagan holda (siqmasdan va yaqinlashtirmasdan) markazga joylash
        $fitScale = min($targetWidth / max(1, $srcWidth), $targetHeight / max(1, $srcHeight));
        $dstW = max(1, min($targetWidth, (int) round($srcWidth * $fitScale)));
        $dstH = max(1, min($targetHeight, (int) round($srcHeight * $fitScale)));
        $dstX = (int) floor(($targetWidth - $dstW) / 2);
        $dstY = (int) floor(($targetHeight - $dstH) / 2);

        imagecopyresampled(
            $canvas,
            $source,
            $dstX,
            $dstY,
            0,
            0,
            $dstW,
            $dstH,
            $srcWidth,
            $srcHeight
        );

        return $canvas;
    }

    public function uploadAndOptimize(UploadedFile $file, string $directory = 'uploads', int $maxWidth = 1200, int $maxHeight = 800): string
    {
        // Validate file security before processing
        $this->fileValidator->validateImage($file);

        $extension = strtolower((string) $file->getClientOriginalExtension());
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $filename = time().'_'.uniqid().'.'.$extension;
        $path = trim($directory, '/').'/'.$filename;

        [$source, $width, $height, $mime] = $this->createImageResource($file->getRealPath());
        $source = $this->normalizeOrientation($file->getRealPath(), $mime, $source, $width, $height);

        $ratio = min(
            1,
            $maxWidth > 0 ? ($maxWidth / max(1, $width)) : 1,
            $maxHeight > 0 ? ($maxHeight / max(1, $height)) : 1
        );

        $targetWidth = max(1, (int) round($width * $ratio));
        $targetHeight = max(1, (int) round($height * $ratio));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas) {
            imagedestroy($source);

            throw new \RuntimeException('Rasm uchun canvas yaratilmadi.');
        }

        $this->prepareCanvas($canvas);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        $binary = $this->encodeImageBinary($canvas, $extension, 80);

        imagedestroy($canvas);
        imagedestroy($source);

        Storage::disk('public')->put($path, $binary);

        if (! Storage::disk('public')->exists($path)) {
            throw new \RuntimeException("Rasmni saqlab bo'lmadi: {$path}");
        }

        return $path;
    }

    public function deleteImage(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    public function createThumbnail(string $originalPath, string $directory = 'thumbnails', int $width = 300, int $height = 200): ?string
    {
        if (! Storage::disk('public')->exists($originalPath)) {
            return null;
        }

        $extension = strtolower((string) pathinfo($originalPath, PATHINFO_EXTENSION));
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $filename = 'thumb_'.pathinfo($originalPath, PATHINFO_FILENAME).'.'.$extension;
        $thumbnailPath = trim($directory, '/').'/'.$filename;
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $absolutePath = $disk->path($originalPath);

        [$source, $sourceWidth, $sourceHeight, $mime] = $this->createImageResource($absolutePath);
        $source = $this->normalizeOrientation($absolutePath, $mime, $source, $sourceWidth, $sourceHeight);

        $canvas = imagecreatetruecolor($width, $height);
        if (! $canvas) {
            imagedestroy($source);

            throw new \RuntimeException('Thumbnail uchun canvas yaratilmadi.');
        }

        $this->prepareCanvas($canvas);

        $sourceRatio = $sourceWidth / max(1, $sourceHeight);
        $targetRatio = $width / max(1, $height);

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $srcX = (int) floor(($sourceWidth - $cropWidth) / 2);
            $srcY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $srcX = 0;
            $srcY = (int) floor(($sourceHeight - $cropHeight) / 2);
        }

        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $width, $height, $cropWidth, $cropHeight);

        $binary = $this->encodeImageBinary($canvas, $extension, 80);

        imagedestroy($canvas);
        imagedestroy($source);

        Storage::disk('public')->put($thumbnailPath, $binary);

        return $thumbnailPath;
    }

    public function getImageUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        return app_storage_asset($path) ?? app_public_asset("storage/{$path}");
    }

    public function storeSquareWebp(UploadedFile $file, string $directory = 'uploads', int $size = 320, int $quality = 82): string
    {
        // Validate file security before processing
        $this->fileValidator->validateImage($file);

        [$source, $width, $height, $mime] = $this->createImageResource($file->getRealPath());
        $source = $this->normalizeOrientation($file->getRealPath(), $mime, $source, $width, $height);

        $canvas = imagecreatetruecolor($size, $size);
        if (! $canvas) {
            imagedestroy($source);

            throw new \RuntimeException('Canvas yaratilmadi.');
        }

        $this->prepareCanvas($canvas);

        $cropSide = min($width, $height);
        $srcX = (int) floor(($width - $cropSide) / 2);
        $srcY = (int) floor(($height - $cropSide) / 2);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $srcX,
            $srcY,
            $size,
            $size,
            $cropSide,
            $cropSide
        );

        $binary = $this->encodeImageBinary($canvas, 'webp', $quality);

        imagedestroy($canvas);
        imagedestroy($source);

        $path = trim($directory, '/').'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, $binary);

        if (! Storage::disk('public')->exists($path)) {
            throw new \RuntimeException("Rasmni saqlab bo'lmadi: {$path}");
        }

        return $path;
    }

    /** @return array{\GdImage, int, int, string} */
    private function createImageResource(string $path): array
    {
        $contents = @file_get_contents($path);

        if ($contents === false) {
            throw new \RuntimeException("Faylni o'qib bo'lmadi.");
        }

        $image = @imagecreatefromstring($contents);

        if (! $image) {
            throw new \RuntimeException('Rasm yaratilolmadi.');
        }

        $dimensions = @getimagesize($path);
        if (! is_array($dimensions) || empty($dimensions[0]) || empty($dimensions[1])) {
            imagedestroy($image);

            throw new \RuntimeException("Rasm o'lchami aniqlanmadi.");
        }

        $mime = strtolower((string) ($dimensions['mime'] ?? ''));

        return [$image, (int) $dimensions[0], (int) $dimensions[1], $mime];
    }

    /**
     * @param \GdImage $image
     * @return \GdImage
     */
    private function normalizeOrientation(string $path, string $mime, $image, int &$width, int &$height)
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        if (! in_array($mime, ['image/jpeg', 'image/jpg'], true)) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        if ($rotated !== $image && $rotated) {
            imagedestroy($image);
            $image = $rotated;

            if (in_array($orientation, [6, 8], true)) {
                [$width, $height] = [$height, $width];
            }
        }

        return $image;
    }

    /** @param \GdImage $canvas */
    private function prepareCanvas($canvas): void
    {
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);

        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefill($canvas, 0, 0, $transparent);
    }

    /** @param \GdImage $image */
    private function encodeImageBinary($image, string $extension, int $quality): string
    {
        $extension = strtolower($extension);
        $quality = max(0, min(100, $quality));

        ob_start();
        $encoded = match ($extension) {
            'png' => imagepng($image, null, (int) round((100 - $quality) / 10)),
            'webp' => imagewebp($image, null, $quality),
            'jpg', 'jpeg' => imagejpeg($image, null, $quality),
            default => imagejpeg($image, null, $quality),
        };
        $binary = ob_get_clean();

        if (! $encoded || ! is_string($binary) || $binary === '') {
            throw new \RuntimeException('Rasmni saqlash formati yaratilolmadi.');
        }

        return $binary;
    }
}
