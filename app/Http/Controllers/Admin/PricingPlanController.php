<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePricingPlanRequest;
use App\Http\Requests\Admin\UpdatePricingPlanRequest;
use App\Models\PricingPlan;
use App\Services\SiteContentService;
use Session;

class PricingPlanController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function index()
    {
        $pricingPlans = PricingPlan::latest()->get();

        return view('admin.pages.pricing.index', compact('pricingPlans'));
    }

    public function create()
    {
        return view('admin.pages.pricing.create');
    }

    public function store(StorePricingPlanRequest $request)
    {
        $this->content->storePricingPlan(
            $request->validated(),
            $request->has('status'),
            $request->has('isFeatured')
        );

        Session::flash('success', 'New Pricing Plan Has Been Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $pricingPlan = PricingPlan::findOrFail($id);
        $features = json_decode($pricingPlan->features);

        return view('admin.pages.pricing.edit', compact('features', 'pricingPlan'));
    }

    public function update(UpdatePricingPlanRequest $request, $id)
    {
        $plan = PricingPlan::findOrFail($id);

        $this->content->updatePricingPlan(
            $plan,
            $request->validated(),
            $request->has('status'),
            $request->has('isFeatured')
        );

        Session::flash('success', 'Pricing Plan Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $plan = PricingPlan::findOrFail($id);
        $this->content->deletePricingPlan($plan);

        Session::flash('success', 'Pricing Plan Has Been Deleted!');

        return redirect()->route('pricing.index');
    }
}
