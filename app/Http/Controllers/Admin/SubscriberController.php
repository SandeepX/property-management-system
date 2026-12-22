<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SubscriberService;
use App\Models\Subscriber;
use Session;

class SubscriberController extends Controller
{
    public function __construct(protected SubscriberService $subscribers) {}

    public function getSubscribers()
    {
        $subscribers = Subscriber::latest()->get();

        return view('admin.pages.subscriber.index')->with('subscribers', $subscribers);
    }

    public function deleteSubscriber($emailAd)
    {
        $this->subscribers->unsubscribe($emailAd);

        Session::flash('success', 'User Unsubscribed!');

        return redirect()->back();
    }
}
