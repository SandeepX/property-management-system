<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsLetterRequest;
use App\Models\NewsLetter;
use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Session;

class NewsLetterController extends Controller
{
    public function __construct(protected NewsletterService $newsletters) {}

    public function publish($id)
    {
        $newsLetter = NewsLetter::findOrFail($id);

        if (! $this->newsletters->publish($newsLetter)) {
            Session::flash('success', 'Newsletter was already sent!');

            return redirect()->back();
        }

        Session::flash('success', 'Newsletter Has Been Sent!');

        return redirect()->back();
    }

    public function index()
    {
        $newsLetters = NewsLetter::latest()->get();

        return view('admin.pages.newsletter.index', compact('newsLetters'));
    }

    public function create()
    {
        return view('admin.pages.newsletter.create');
    }

    public function store(StoreNewsLetterRequest $request)
    {
        $this->newsletters->store(
            $request->validated(),
            $request->has('isPublished'),
            $request->file('image')
        );

        Session::flash('success', 'New Newsletter Has Been Sent!');

        return redirect()->route('newsletter.create');
    }

    public function show($id)
    {
        $newsLetter = NewsLetter::findOrFail($id);

        return view('admin.pages.newsletter.single', compact('newsLetter'));
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        $newsLetter = NewsLetter::findOrFail($id);
        $this->newsletters->delete($newsLetter);

        Session::flash('success', 'New Newsletter Has Been Deleted!');

        return redirect()->back();
    }
}
