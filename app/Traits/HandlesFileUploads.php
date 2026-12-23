<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use RuntimeException;

/**
 * Upload and delete images or files on the disk set by UPLOADS_DISK.
 *
 * UPLOADS_DISK=uploads (default) saves to public/ so old URLs keep working.
 * UPLOADS_DISK=minio (or s3) saves to the bucket set in the .env file.
 */
trait HandlesFileUploads
{
    /**
     * Sizes used for the small and medium copies of an image.
     */
    protected function imageSizes(): array
    {
        return [
            'small' => [150, 100],
            'medium' => [360, 240],
        ];
    }

    /**
     * Name of the disk that holds uploads.
     */
    protected function uploadsDisk(): string
    {
        return (string) config('filesystems.uploads_disk', 'uploads');
    }

    /**
     * Folder inside the disk that holds uploads.
     */
    protected function uploadsFolder(): string
    {
        return trim((string) config('filesystems.uploads.folder', 'common/images'), '/');
    }

    /**
     * True when the upload disk is on a cloud store (S3 or MinIO).
     */
    protected function uploadsOnCloud(?string $disk = null): bool
    {
        $disk = $disk ?? $this->uploadsDisk();

        return config("filesystems.disks.{$disk}.driver") === 's3';
    }

    /**
     * Turn a stored name or a relative path into a full key inside the disk.
     */
    protected function uploadKey(?string $path, ?string $folder = null): string
    {
        $path = ltrim((string) $path, '/');

        if ($path === '') {
            return '';
        }

        $folder = trim($folder ?? $this->uploadsFolder(), '/');

        if ($folder !== '' && $path !== $folder && ! str_starts_with($path, $folder.'/')) {
            $path = $folder.'/'.$path;
        }

        return $path;
    }

    /**
     * Save one uploaded file. Returns the key inside the disk.
     */
    public function uploadFile(UploadedFile $file, ?string $folder = null): string
    {
        $key = $this->uploadKey($this->makeFileName($file), $folder);

        $this->putFileContents($key, file_get_contents($file->getRealPath()));

        return $key;
    }

    /**
     * Save raw bytes as a file. Returns the key inside the disk.
     */
    public function uploadFileContents(string $contents, string $fileName, ?string $folder = null): string
    {
        $key = $this->uploadKey($fileName, $folder);

        $this->putFileContents($key, $contents);

        return $key;
    }

    /**
     * Save a base64 encoded file (API uploads). Returns the key inside the disk.
     */
    public function uploadBase64File(string $base64, ?string $folder = null, bool $withCopies = false): string
    {
        [$contents, $extension] = $this->decodeBase64File($base64);

        $key = $this->uploadFileContents(
            $contents,
            'file_'.time().'_'.Str::lower(Str::random(8)).'.'.$extension,
            $folder
        );

        if ($withCopies) {
            foreach (array_keys($this->imageSizes()) as $size) {
                $this->uploadFileContents($contents, $size.'/'.basename($key), $folder);
            }
        }

        return $key;
    }

    /**
     * Save an image plus its small and medium copies. Returns the key of the original.
     */
    public function uploadImage(UploadedFile $file, ?string $folder = null): string
    {
        $key = $this->uploadFile($file, $folder);
        $manager = ImageManager::usingDriver(GdDriver::class);
        $source = $file->getRealPath();

        foreach ($this->imageSizes() as $size => [$width, $height]) {
            $copy = $manager->decodePath($source)->resize($width, $height);
            $copyKey = $this->uploadKey($size.'/'.basename($key), $folder);

            $this->putFileContents($copyKey, (string) $copy->encodeUsingPath($copyKey));
        }

        return $key;
    }

    /**
     * Delete one file. Returns true when the file was there and is gone.
     */
    public function deleteFile(?string $path, ?string $folder = null): bool
    {
        if (empty($path) || filter_var($path, FILTER_VALIDATE_URL)) {
            return false;
        }

        $storage = Storage::disk($this->uploadsDisk());
        $key = $this->uploadKey($path, $folder);

        if (! $storage->exists($key)) {
            return false;
        }

        return (bool) $storage->delete($key);
    }

    /**
     * Delete several files in one call.
     */
    public function deleteFiles(array $paths, ?string $folder = null): bool
    {
        $deleted = true;

        foreach ($paths as $path) {
            if (! $this->deleteFile($path, $folder)) {
                $deleted = false;
            }
        }

        return $deleted;
    }

    /**
     * Delete an image and its small and medium copies.
     *
     * The name has "WithCopies" so it never hides a class method named deleteImage.
     */
    public function deleteImageWithCopies(?string $path, ?string $folder = null): bool
    {
        if (empty($path) || filter_var($path, FILTER_VALIDATE_URL)) {
            return false;
        }

        $name = basename($path);
        $paths = [$name];

        foreach (array_keys($this->imageSizes()) as $size) {
            $paths[] = $size.'/'.$name;
        }

        return $this->deleteFiles($paths, $folder);
    }

    /**
     * True when the file is on the upload disk.
     */
    public function fileExists(?string $path, ?string $folder = null): bool
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk($this->uploadsDisk())->exists($this->uploadKey($path, $folder));
    }

    /**
     * Public URL of a stored file.
     */
    public function fileUrl(?string $path, ?string $folder = null, ?string $default = null): string
    {
        if (empty($path)) {
            return $default ? asset($default) : '';
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $storage = Storage::disk($this->uploadsDisk());
        $key = $this->uploadKey($path, $folder);

        if ($this->uploadsOnCloud()) {
            if (config('filesystems.uploads.signed_urls')) {
                return $storage->temporaryUrl(
                    $key,
                    now()->addMinutes((int) config('filesystems.uploads.signed_url_ttl', 60))
                );
            }

            return $this->cloudBaseUrl().'/'.ltrim($key, '/');
        }

        return asset($key);
    }

    /**
     * Read the bytes and the extension of a base64 string. Fails when the data is not valid.
     */
    protected function decodeBase64File(string $base64): array
    {
        $payload = str_contains($base64, ',')
            ? substr($base64, strpos($base64, ',') + 1)
            : $base64;

        $payload = strtr(trim($payload), ' ', '+');
        $contents = base64_decode($payload, true);

        if ($contents === false || $contents === '') {
            throw new RuntimeException('The base64 file data is not valid.');
        }

        $extensions = [
            'image/gif' => 'gif',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/bmp' => 'bmp',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        ];

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents);

        return [$contents, $extensions[$mime] ?? 'jpg'];
    }

    /**
     * Base URL of a cloud bucket, built from the disk config when "url" is empty.
     */
    protected function cloudBaseUrl(?string $disk = null): string
    {
        $config = (array) config('filesystems.disks.'.($disk ?? $this->uploadsDisk()));
        $url = rtrim((string) ($config['url'] ?? ''), '/');

        if (filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        $endpoint = rtrim((string) ($config['endpoint'] ?? ''), '/');
        $bucket = (string) ($config['bucket'] ?? '');

        if ($endpoint === '') {
            $region = $config['region'] ?? 'us-east-1';

            return 'https://'.$bucket.'.s3.'.$region.'.amazonaws.com';
        }

        if ($config['use_path_style_endpoint'] ?? false) {
            return $endpoint.'/'.$bucket;
        }

        $scheme = parse_url($endpoint, PHP_URL_SCHEME) ?: 'https';
        $host = parse_url($endpoint, PHP_URL_HOST) ?: $endpoint;

        return $scheme.'://'.$bucket.'.'.$host;
    }

    /**
     * Build a safe, unique file name with the same extension as the upload.
     */
    protected function makeFileName(UploadedFile $file): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());

        return ($name !== '' ? $name : 'file').'_'.time().'_'.Str::lower(Str::random(8))
            .($extension !== '' ? '.'.$extension : '');
    }

    /**
     * Write bytes to the disk and fail loudly when the write fails.
     */
    protected function putFileContents(string $key, string $contents): void
    {
        $written = Storage::disk($this->uploadsDisk())->put($key, $contents);

        if ($written === false) {
            throw new RuntimeException("Could not save file [{$key}] on disk [{$this->uploadsDisk()}].");
        }
    }
}
