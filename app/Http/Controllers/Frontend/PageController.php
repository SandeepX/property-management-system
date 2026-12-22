<?php

namespace App\Http\Controllers\Frontend;

use App\Models\AboutUs;
use App\Models\Blog;
use App\Models\Faq;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CalculateEmiRequest;
use App\Http\Requests\Frontend\ContactMessageRequest;
use App\Http\Requests\Frontend\SubscriberRequest;
use App\Models\PricingPlan;
use App\Models\PrivacyPolicy;
use App\Models\Property;
use App\Models\PropertyFeature;
use App\Models\PropertyStatus;
use App\Models\PropertySubCategory;
use App\Services\ContactMessageService;
use App\Services\PropertyService;
use App\Services\SubscriberService;
use App\Models\TeamMember;
use App\Models\TermCondition;
use App\Models\Testimonial;
use Session;

class PageController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactMessages,
        protected SubscriberService $subscribers,
        protected PropertyService $properties
    ) {}

    public function getHome()
    {
        $featuredProperties = Property::with(['saleStatus', 'category', 'subCategory', 'information'])
            ->verified()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $newProperties = Property::with(['saleStatus', 'category', 'subCategory', 'information'])
            ->verified()
            ->unfeatured()
            ->latest()
            ->take(6)
            ->get();

        $trendingProperties = Property::with(['saleStatus', 'category', 'subCategory', 'information'])
            ->verified()
            ->trending()
            ->take(6)
            ->get();

        $blogs = Blog::published()->latest()->take(5)->get();
        $testimonials = Testimonial::where('status', 1)->latest()->take(5)->get();

        // for map
        $allProperties = Property::with(['category', 'subCategory', 'address', 'information'])
            ->verified()
            ->get();

        $propertyTypes = PropertySubCategory::where('status', 1)->get();

        return view('frontend.pages.home.home', compact(
            'featuredProperties',
            'newProperties',
            'trendingProperties',
            'allProperties',
            'propertyTypes',
            'blogs',
            'testimonials'
        ));
    }

    public function getAbout()
    {
        $aboutUs = AboutUs::first();
        $boardMembers = TeamMember::where('category_id', 1)->get();
        $techMembers = TeamMember::with(['designation'])
            ->where('category_id', 2)
            ->whereHas('designation', function ($query) {
                $query->where('status', 1);
            })
            ->where('status', 1)
            ->get()
            ->sortBy('designation.sorting_order');

        return view('frontend.pages.about.about', compact('aboutUs', 'boardMembers', 'techMembers'));
    }

    public function getFaqs()
    {
        $faqs = Faq::where('status', 1)->get();
        $recentProperties = Property::active()
            ->verified()
            ->recent()
            ->take(3)
            ->get();

        return view('frontend.pages.faq.faq', compact('faqs', 'recentProperties'));
    }

    public function getTestimonials()
    {
        $testimonials = Testimonial::where('status', 1)->latest()->get();

        return view('frontend.pages.testimonials.testimonials', compact('testimonials'));
    }

    public function getContactPage()
    {
        return view('frontend.pages.contact.contact');
    }

    public function postContactMessage(ContactMessageRequest $request)
    {
        $this->contactMessages->store($request->validated());

        Session::flash('success', 'Your Message Has Been Delivered.');

        return redirect()->back();
    }

    public function getPricingPage()
    {
        $basicPlan = PricingPlan::where('status', 1)->where('slug', 'basic')->first();
        $advancePlan = PricingPlan::where('status', 1)->where('slug', 'advance')->first();
        $premiumPlan = PricingPlan::where('status', 1)->where('slug', 'premium')->first();

        $totalBasicPlanFeatures = $this->countPlanFeatures($basicPlan);
        $totalAdvancePlanFeatures = $this->countPlanFeatures($advancePlan);
        $totalPremiumPlanFeatures = $this->countPlanFeatures($premiumPlan);

        return view('frontend.pages.plans.price.price', compact(
            'basicPlan',
            'advancePlan',
            'premiumPlan',
            'totalBasicPlanFeatures',
            'totalAdvancePlanFeatures',
            'totalPremiumPlanFeatures'
        ));
    }

    public function getPrivacyPolicyPage()
    {
        $policies = PrivacyPolicy::all();
        $propertyStatuses = PropertyStatus::all();
        $propertyTypes = PropertySubCategory::where('status', 1)->get();
        $propertyFeatures = PropertyFeature::latest()->get();

        return view('frontend.pages.privacy.privacy', compact(
            'policies',
            'propertyStatuses',
            'propertyFeatures',
            'propertyTypes'
        ));
    }

    public function getTermsAndConditiosPage()
    {
        $terms = TermCondition::all();
        $propertyStatuses = PropertyStatus::all();
        $propertyTypes = PropertySubCategory::where('status', 1)->get();
        $propertyFeatures = PropertyFeature::latest()->get();

        return view('frontend.pages.terms.terms', compact(
            'terms',
            'propertyStatuses',
            'propertyFeatures',
            'propertyTypes'
        ));
    }

    public function storeSubscriber(SubscriberRequest $request)
    {
        $result = $this->subscribers->subscribe($request->email);

        Session::flash(
            'success',
            $result === 'already'
                ? 'You Have Already Subscribed, Thank You'
                : 'Please check your email to confirm subscription, Thank You!'
        );

        return redirect()->back()->with('subscribe', 'subscribe');
    }

    public function confirmSubscription($token)
    {
        $this->subscribers->confirm($token);

        Session::flash('success', 'Thank you! For Subscribing.');

        return redirect()->back();
    }

    public function calculateEmi(CalculateEmiRequest $request)
    {
        $result = $this->properties->calculateEmi($request->validated());

        if ($request->ajax()) {
            return view('frontend.pages.partials.emi-result', compact('result'))->render();
        }

        return response('');
    }

    public function showPropertyMap()
    {
        $allProperties = Property::with(['category', 'subCategory', 'address', 'information'])
            ->verified()
            ->get();

        $propertyTypes = PropertySubCategory::where('status', 1)->get();

        return view('frontend.pages.property-map.property-map', compact('allProperties', 'propertyTypes'));
    }

    protected function countPlanFeatures(?PricingPlan $plan): int
    {
        if (! $plan || empty($plan->features)) {
            return 0;
        }

        $features = json_decode($plan->features, true);

        return is_array($features) ? count($features) : 0;
    }
}
