<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Services\SiteContentService;
use Session;

class FaqController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function index()
    {
        $faqs = Faq::latest()->get();

        return view('admin.pages.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.pages.faqs.create');
    }

    public function store(StoreFaqRequest $request)
    {
        $this->content->storeFaq($request->validated(), $request->has('status'));

        Session::flash('success', 'New Faq Has Been Added!');

        return redirect()->route('faqs.index');
    }

    public function show($id)
    {
        return redirect()->route('faqs.index');
    }

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);

        return view('admin.pages.faqs.edit', compact('faq'));
    }

    public function update(UpdateFaqRequest $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $this->content->updateFaq($faq, $request->validated(), $request->has('status'));

        Session::flash('success', 'Faq Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $this->content->deleteFaq($faq);

        Session::flash('success', 'Faq Has Been Deleted!');

        return redirect()->route('faqs.index');
    }
}
