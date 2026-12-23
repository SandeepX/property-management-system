<?php

namespace App\CustomServices;

use App\Traits\HandlesFileUploads;
use Illuminate\Http\UploadedFile;

class ImageService
{
    use HandlesFileUploads;

    public const FOLDER = 'common/images';

    public static function saveImage(UploadedFile $image): string
    {
        return basename((new self)->uploadFile($image, self::FOLDER));
    }

    public static function deleteImage(?string $oldFileName): bool
    {
        return (new self)->deleteFile($oldFileName, self::FOLDER);
    }

    public static function saveBase64Image(string $base64, bool $withCopies = false): string
    {
        return basename((new self)->uploadBase64File($base64, self::FOLDER, $withCopies));
    }

    public static function saveMultipleSizeImage(UploadedFile $image): string
    {
        return basename((new self)->uploadImage($image, self::FOLDER));
    }

    public static function deleteMultipleSizeImage(?string $oldFileName): bool
    {
        return (new self)->deleteImageWithCopies($oldFileName, self::FOLDER);
    }

    public static function url(?string $fileName, ?string $default = null): string
    {
        return (new self)->fileUrl($fileName, self::FOLDER, $default);
    }
}
