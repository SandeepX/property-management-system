<?php

namespace App\CustomServices;

use App\Traits\HandlesFileUploads;
use Illuminate\Http\UploadedFile;

/**
 * Keeps the old static ImageService API, but all work is done by the
 * HandlesFileUploads trait on the disk set in UPLOADS_DISK.
 *
 * The database only stores the file name, so the return values stay the same
 * for local and MinIO storage.
 */
class ImageService
{
    use HandlesFileUploads;

    public const FOLDER = 'common/images';

    // save Images
    public static function saveImage(UploadedFile $image): string
    {
        return basename((new self)->uploadFile($image, self::FOLDER));
    }

    // delete Image
    public static function deleteImage(?string $oldFileName): bool
    {
        return (new self)->deleteFile($oldFileName, self::FOLDER);
    }

    // save a base64 encoded image or file
    public static function saveBase64Image(string $base64, bool $withCopies = false): string
    {
        return basename((new self)->uploadBase64File($base64, self::FOLDER, $withCopies));
    }

    // save image with small and medium copies
    public static function saveMultipleSizeImage(UploadedFile $image): string
    {
        return basename((new self)->uploadImage($image, self::FOLDER));
    }

    // delete image with its small and medium copies
    public static function deleteMultipleSizeImage(?string $oldFileName): bool
    {
        return (new self)->deleteImageWithCopies($oldFileName, self::FOLDER);
    }

    // public url of a stored image
    public static function url(?string $fileName, ?string $default = null): string
    {
        return (new self)->fileUrl($fileName, self::FOLDER, $default);
    }
}
