<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ContactUsRequest;
use App\Services\ContactMessageService;
use App\Services\SiteHelperService;

class SiteHelperController extends Controller
{
    public function __construct(
        private readonly SiteHelperService $siteHelperService,
        private readonly ContactMessageService $contactMessageService
    ) {}

    public function getAboutUs()
    {
        return $this->siteHelperService->getAboutUs();
    }

    public function getTermsAndConditions()
    {
        return $this->siteHelperService->getTermsAndConditions();
    }

    public function getPrivacyPolicy()
    {
        return $this->siteHelperService->getPrivacyPolicy();
    }

    public function contactUs(ContactUsRequest $request)
    {
        $this->contactMessageService->store($request->validated());

        return sendResponse('We have received your details and will contact you as soon as possible.');
    }

    public function getFaqs()
    {
        return $this->siteHelperService->getFaqs();
    }
}
