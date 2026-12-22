<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTermConditionRequest;
use App\Http\Requests\Admin\UpdateTermConditionRequest;
use App\Services\SiteContentService;
use App\Models\TermCondition;
use Session;

class TermConditionController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function index()
    {
        $terms = TermCondition::latest()->get();

        return view('admin.pages.terms.index', compact('terms'));
    }

    public function create()
    {
        return view('admin.pages.terms.create');
    }

    public function store(StoreTermConditionRequest $request)
    {
        $topics = array_filter((array) $request->topics);
        $descriptions = array_filter((array) $request->descriptions);

        $this->content->storeTermConditions($topics, $descriptions);

        Session::flash('success', 'Terms And Conditions Has Been Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('conditions.index');
    }

    public function edit($id)
    {
        $term = TermCondition::findOrFail($id);

        return view('admin.pages.terms.edit', compact('term'));
    }

    public function update(UpdateTermConditionRequest $request, $id)
    {
        $term = TermCondition::findOrFail($id);

        $this->content->updateTermCondition($term, $request->validated());

        Session::flash('success', 'Terms And Conditions Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $term = TermCondition::findOrFail($id);
        $this->content->deleteTermCondition($term);

        Session::flash('success', 'Terms And Conditions Has Been Deleted!');

        return redirect()->back();
    }
}
