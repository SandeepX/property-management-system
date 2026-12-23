<?php

use App\CustomServices\ImageService;
use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

function sendResponse($message, $error = false, $code = 200, ?array $parameters = null)
{
    $response = [
        'error' => $error,
        'message' => $message,
        'code' => $code,
    ];

    if (! is_null($parameters)) {
        foreach ($parameters as $key => $value) {
            $response[$key] = $value;
        }
    }

    return response()->json($response, 200);
}

function file_url($path, ?string $default = null)
{
    return ImageService::url($path, $default);
}

function photoToUrl($path, $directory_path = '/common/images/')
{
    return file_url($path);
}

function base64_to_jpeg($base64_string, $output_path)
{
    $data = explode(',', $base64_string);
    $imageData = str_replace(' ', '+', end($data));
    $source = base64_decode($imageData);
    $filename = generateFilename($output_path, get_extension_from_base64($imageData));
    file_put_contents($output_path.$filename, $source);

    return $filename;
}

function get_extension_from_base64($base64_string)
{
    $imageData = base64_decode($base64_string);
    $f = finfo_open();

    $mime_type = finfo_buffer($f, $imageData, FILEINFO_MIME_TYPE);
    $extensions = [
        'image/gif' => 'gif',
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/bmp' => 'bmp',
        'image/webp' => 'webp',
    ];

    return $extensions[$mime_type];
}

function generateFilename($path, $extension)
{
    $filename = substr(hash('sha256', Str::random(), false), 0, 16).'.'.$extension;
    if (app('files')->exists($path.$filename)) {
        generateFilename($path, $extension);
    }

    return $filename;
}

function paginate($items, $perPage = 15, $page = null, $options = [])
{
    $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
    $items = $items instanceof Collection ? $items : Collection::make($items);

    return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
}

function androidPushNotification($token, $message, $options)
{
    $client = new Client;

    $title = 'Incognito';

    $headers = [
        'Authorization' => 'key = '.config('services.firebase.key'),
        'Content-Type' => 'application/json',
    ];

    $notification = [
        'title' => $title,
        'body' => $message,
        'sound' => 'default',
    ];

    $options['title'] = $title;
    $options['body'] = $message;
    $options['sound'] = 'default';

    $data = [
        'to' => $token,
        'data' => $options,
    ];

    $response = $client->request('POST', 'https://fcm.googleapis.com/fcm/send', [
        'headers' => $headers,
        'json' => $data,
    ]);

    return $response;
}
