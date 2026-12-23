# File and Image Storage

All image and file uploads and deletes go through one trait: `App\Traits\HandlesFileUploads`
(`app/Traits/HandlesFileUploads.php`).

The disk comes from the `.env` file, so the same code works with local files or a
MinIO/S3 bucket.

## Pick the disk

| `UPLOADS_DISK` | Files go to | Notes |
| --- | --- | --- |
| `uploads` (default) | `public/common/images` | Old URLs keep working. No bucket needed. |
| `minio` | MinIO bucket | Set the `MINIO_*` variables. |
| `s3` | AWS S3 bucket | Set the `AWS_*` variables. |

Other settings:

- `UPLOADS_FOLDER` — key prefix inside the disk. Default `common/images`.
- `UPLOADS_SIGNED_URLS` — `true` for a private bucket. Links then expire.
- `UPLOADS_SIGNED_URL_TTL` — minutes before a signed link expires. Default `60`.

MinIO example:

```dotenv
UPLOADS_DISK=minio
MINIO_ACCESS_KEY_ID=minioadmin
MINIO_SECRET_ACCESS_KEY=minioadmin
MINIO_BUCKET=property-management
MINIO_ENDPOINT=http://127.0.0.1:9100
MINIO_USE_PATH_STYLE_ENDPOINT=true
# Public base URL of the bucket. Leave empty to build it from endpoint + bucket.
MINIO_URL=http://127.0.0.1:9100/property-management
```

Create the bucket first. Make it readable for anonymous users when
`UPLOADS_SIGNED_URLS=false`.

## MinIO with Docker

`docker compose up -d` starts MinIO for you. The stack does these steps:

1. The `minio` service runs the bucket server. It listens on port `9100` and
   the web console listens on port `9101`.
2. The `minio-init` service makes the bucket and gives anonymous users read
   access. It runs one time, then stops.
3. The app gets `UPLOADS_DISK=minio` by default and talks to
   `http://minio:9000` inside the Docker network. Set `MINIO_DOCKER_ENDPOINT`
   to use a bucket that is not part of this stack.

Open the console at <http://localhost:9101> and log in with
`MINIO_ROOT_USER` / `MINIO_ROOT_PASSWORD` (default `minioadmin` /
`minioadmin`). The bucket `property-management` is already there.

Useful settings in `.env`:

| Variable | Default | Meaning |
| --- | --- | --- |
| `MINIO_PORT` | `9100` | Host port of the API (the S3 endpoint). |
| `MINIO_CONSOLE_PORT` | `9101` | Host port of the web console. |
| `MINIO_ROOT_USER` / `MINIO_ROOT_PASSWORD` | `minioadmin` | Login of the server. |
| `MINIO_BUCKET` | `property-management` | Bucket name. |
| `MINIO_URL` | `http://localhost:9100/property-management` | URL that the browser uses. |
| `MINIO_DOCKER_ENDPOINT` | `http://minio:9000` | Endpoint for the app container. |

`MINIO_ENDPOINT` is for commands on your machine (`php artisan tinker`).
The app container uses `MINIO_DOCKER_ENDPOINT`, because `127.0.0.1` inside a
container is the container itself, not your machine.

MinIO stopped publishing its free `minio/minio` and `minio/mc` images in 2026.
The stack uses `cgr.dev/chainguard/minio` (same server, still published) and the
AWS CLI image to make the bucket. To change the MinIO version, set
`MINIO_IMAGE_TAG`.

## Use the trait

```php
use App\Traits\HandlesFileUploads;

class DocumentController extends Controller
{
    use HandlesFileUploads;

    public function store(Request $request)
    {
        // Uploads are saved as common/images/<name>. Returns the key.
        $key = $this->uploadFile($request->file('file'));
        $name = basename($key);

        // URL for a view or an API resource.
        $url = $this->fileUrl($name);

        // Delete one file. With a name, the folder is added for you.
        $this->deleteFile($name);

        // Image with small (150x100) and medium (360x240) copies.
        $image = basename($this->uploadImage($request->file('image')));
        $this->deleteImageWithCopies($image);

        // Base64 upload from the API. Second argument also saves copies.
        $base64Name = basename($this->uploadBase64File($request->input('image'), null, true));
    }
}
```

Other methods: `uploadFileContents()`, `deleteFiles()`, `fileExists()`, `cloudBaseUrl()`.

A name without a folder gets the `UPLOADS_FOLDER` prefix. A path that already
holds the folder or a sub folder is used as it is, for example
`medium/photo.png` becomes `common/images/medium/photo.png`.

## Old code

`App\CustomServices\ImageService` keeps its old static names but now calls the
trait, so existing services did not change:

- `ImageService::saveImage($file)` and `ImageService::deleteImage($name)`
- `ImageService::saveMultipleSizeImage($file)` and `ImageService::deleteMultipleSizeImage($name)`
- `ImageService::saveBase64Image($base64, $withCopies = false)`
- `ImageService::url($name)` — new

The database still stores the bare file name, so local and MinIO data look the
same.

`file_url($name)` (in `app/Helpers/helpers.php`) and `photoToUrl($name)` return
the URL for the current disk. Blade views use `file_url()`; only the fixed
placeholders (`no-photo.png`, `default-user.png`, `no-image.png`, favicons)
still use `asset()`.

## Tests and local runs

`UPLOADS_DISK=uploads` needs no setup. To check the MinIO path, run
`docker compose up -d`, set the `.env` values, then run:

```bash
php artisan tinker --execute='dump(App\CustomServices\ImageService::url("photo.png"));'
```

The `.env` of this project uses `UPLOADS_DISK=minio`. To go back to local files,
set `UPLOADS_DISK=uploads` and run `php artisan config:clear`.
