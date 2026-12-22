<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePrivacyPolicyRequest;
use App\Http\Requests\Admin\UpdatePrivacyPolicyRequest;
use App\Models\PrivacyPolicy;
use App\Services\SiteContentService;
use Session;

class PrivacyPolicyController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function index()
    {
        $policies = PrivacyPolicy::latest()->get();

        return view('admin.pages.privacy.index', compact('policies'));
    }

    public function create()
    {
        return view('admin.pages.privacy.create');
    }

    public function store(StorePrivacyPolicyRequest $request)
    {
        $topics = array_filter((array) $request->topics);
        $descriptions = array_filter((array) $request->descriptions);

        $this->content->storePrivacyPolicies($topics, $descriptions);

        Session::flash('success', 'Policy Plans Has Been Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('policy.index');
    }

    public function edit($id)
    {
        $policy = PrivacyPolicy::findOrFail($id);

        return view('admin.pages.privacy.edit', compact('policy'));
    }

    public function update(UpdatePrivacyPolicyRequest $request, $id)
    {
        $policy = PrivacyPolicy::findOrFail($id);

        $this->content->updatePrivacyPolicy($policy, $request->validated());

        Session::flash('success', 'Privacy Policy Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $policy = PrivacyPolicy::findOrFail($id);
        $this->content->deletePrivacyPolicy($policy);

        Session::flash('success', 'Privacy Policy Has Been Deleted!');

        return redirect()->back();
    }
}
