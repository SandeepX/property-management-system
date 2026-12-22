<?php

namespace App\Services;

use App\CustomServices\ImageService;
use App\Enums\PublishStatus;
use App\Jobs\SendNewsLetterMail;
use App\Models\NewsLetter;
use App\Models\Subscriber;
use Illuminate\Http\UploadedFile;

class NewsletterService
{
    public function store(array $data, bool $isPublished, ?UploadedFile $image = null): NewsLetter
    {
        $letter = new NewsLetter;
        $letter->title = ucwords(strtolower((string) $data['title']));
        $letter->body = $data['body'];
        $letter->isPublished = $isPublished ? PublishStatus::Published->value : PublishStatus::Draft->value;

        if ($image) {
            $letter->image = ImageService::saveImage($image);
        }

        $letter->save();

        if ($letter->isPublished == PublishStatus::Published->value) {
            $this->sendToSubscribers($letter);
        }

        return $letter;
    }

    /**
     * @return bool False when the newsletter was already published.
     */
    public function publish(NewsLetter $letter): bool
    {
        if ($letter->isPublished == PublishStatus::Published->value) {
            return false;
        }

        $this->sendToSubscribers($letter);
        $letter->isPublished = PublishStatus::Published->value;
        $letter->save();

        return true;
    }

    public function sendToSubscribers(NewsLetter $letter): void
    {
        $subscribers = Subscriber::select('email')->where('status', 1)->get();

        foreach ($subscribers as $subscriber) {
            dispatch(new SendNewsLetterMail($subscriber->email, $letter));
        }
    }

    public function delete(NewsLetter $letter): void
    {
        $letter->delete();
    }
}
