<?php

namespace App\Services;

use App\AboutUs;
use App\Faq;
use App\Http\Resources\AboutUsResource;
use App\Http\Resources\Collection\FaqCollection;
use App\Http\Resources\Collection\TermConditionCollection;
use App\PrivacyPolicy;
use App\TermCondition;

class SiteHelperService
{
    public function getAboutUs(): AboutUsResource
    {
        return new AboutUsResource(AboutUs::query()->find(1));
    }

    public function getTermsAndConditions(): TermConditionCollection
    {
        return new TermConditionCollection(TermCondition::all());
    }

    public function getPrivacyPolicy(): TermConditionCollection
    {
        return new TermConditionCollection(PrivacyPolicy::all());
    }

    public function getFaqs(): FaqCollection
    {
        return new FaqCollection(Faq::all());
    }
}
