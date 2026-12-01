<?php

namespace App\Filesystem;

use App\Models\MediaFile;
use League\Flysystem\Config;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\StorageAttributes;
use League\Flysystem\UnableToCopyFile;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToWriteFile;

/**
 * Fayllarni fayl tizimi o'rniga bazada saqlaydigan Flysystem adapteri.
 * Vercel kabi read-only muhitlarda rasm va hujjatlarni yo'qotmasdan saqlaydi.
 */
class MediaDatabaseAdapter implements FilesystemAdapter
{
    public function fileExists(string $path): bool
    {
        return MediaFile::query()->where('path', $this->normalize($path))->exists();
    }

    public function directoryExists(string $path): bool
    {
        $prefix = trim($this->normalize($path), '/');

        if ($prefix === '') {
            return true;
        }

        return MediaFile::query()->where('path', 'like', $prefix.'/%')->exists();
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $this->store($path, $contents);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        if (! is_resource($contents)) {
            throw UnableToWriteFile::atLocation($path, 'Fayl oqimi noto\'g\'ri.');
        }

        $this->store($path, (string) stream_get_contents($contents));
    }

    public function read(string $path): string
    {
        $row = MediaFile::query()->where('path', $this->normalize($path))->first();

        if (! $row) {
            throw UnableToReadFile::fromLocation($path, 'Fayl topilmadi.');
        }

        return (string) base64_decode((string) $row->data, true);
    }

    public function readStream(string $path)
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            throw UnableToReadFile::fromLocation($path, 'Oqim yaratilmadi.');
        }

        fwrite($stream, $this->read($path));
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        $deleted = MediaFile::query()->where('path', $this->normalize($path))->delete();

        if ($deleted === 0) {
            throw UnableToDeleteFile::atLocation($path, 'Fayl topilmadi.');
        }
    }

    public function deleteDirectory(string $path): void
    {
        $prefix = trim($this->normalize($path), '/');

        if ($prefix !== '') {
            MediaFile::query()->where('path', 'like', $prefix.'/%')->delete();
        }
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Bazada papkalar mavjud emas — yo'l prefiksi yetarli.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Barcha media fayllar ochiq.
    }

    public function visibility(string $path): FileAttributes
    {
        return $this->attributes($path);
    }

    public function mimeType(string $path): FileAttributes
    {
        return $this->attributes($path);
    }

    public function lastModified(string $path): FileAttributes
    {
        return $this->attributes($path);
    }

    public function fileSize(string $path): FileAttributes
    {
        return $this->attributes($path);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $prefix = trim($this->normalize($path), '/');
        $query = MediaFile::query()
            ->select(['path', 'mime', 'size', 'updated_at'])
            ->orderBy('path');

        if ($prefix !== '') {
            $query->where('path', 'like', $prefix.'/%');
        }

        $files = $query->get();

        foreach ($files as $file) {
            yield $this->fileAttributes($file);
        }

        if (! $deep) {
            $directories = [];

            foreach ($files as $file) {
                $relative = $prefix === '' ? $file->path : substr($file->path, strlen($prefix) + 1);
                $segment = explode('/', $relative)[0] ?? '';

                if ($segment !== '' && str_contains($relative, '/')) {
                    $directories[$segment] = true;
                }
            }

            foreach (array_keys($directories) as $segment) {
                yield new DirectoryAttributes($prefix === '' ? $segment : $prefix.'/'.$segment);
            }
        }
    }

    public function move(string $source, string $destination, Config $config): void
    {
        if ($this->normalize($source) === $this->normalize($destination)) {
            throw UnableToMoveFile::sourceAndDestinationAreTheSame($source, $destination);
        }

        try {
            $this->store($destination, $this->read($source));
            $this->delete($source);
        } catch (\Throwable $exception) {
            throw UnableToMoveFile::fromLocationTo($source, $destination, $exception);
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        try {
            $this->store($destination, $this->read($source));
        } catch (\Throwable $exception) {
            throw UnableToCopyFile::fromLocationTo($source, $destination, $exception);
        }
    }

    private function store(string $path, string $contents): void
    {
        $normalized = $this->normalize($path);

        if ($normalized === '') {
            throw UnableToWriteFile::atLocation($path, 'Fayl yo\'li bo\'sh.');
        }

        try {
            MediaFile::query()->updateOrCreate(
                ['path' => $normalized],
                [
                    'mime' => $this->detectMime($normalized, $contents),
                    'size' => strlen($contents),
                    'data' => base64_encode($contents),
                ]
            );
        } catch (\Throwable $exception) {
            throw UnableToWriteFile::atLocation($path, $exception->getMessage(), $exception);
        }
    }

    private function attributes(string $path): FileAttributes
    {
        $row = MediaFile::query()->where('path', $this->normalize($path))->first();

        if (! $row) {
            throw UnableToRetrieveMetadata::create($path, 'metadata', 'Fayl topilmadi.');
        }

        return $this->fileAttributes($row);
    }

    private function fileAttributes(MediaFile $row): FileAttributes
    {
        return new FileAttributes(
            (string) $row->path,
            (int) $row->size,
            'public',
            (int) ($row->updated_at?->timestamp ?? 0),
            (string) ($row->mime ?: 'application/octet-stream')
        );
    }

    private function detectMime(string $path, string $contents): string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo !== false) {
                $mime = finfo_buffer($finfo, $contents);
                finfo_close($finfo);

                if (is_string($mime) && $mime !== '') {
                    return $mime;
                }
            }
        }

        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            default => 'application/octet-stream',
        };
    }

    private function normalize(string $path): string
    {
        return trim(str_replace('\\', '/', $path), '/');
    }
}
