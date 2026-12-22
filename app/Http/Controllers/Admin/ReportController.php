<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Reports\Contracts\ReportRepositoryInterface;

class ReportController extends Controller
{
    public function __construct(protected ReportRepositoryInterface $reports) {}

    public function index()
    {
        $overview = $this->reports->overview();
        $verificationSummary = $this->reports->propertyVerificationSummary();
        $featuredSummary = $this->reports->propertyFeaturedSummary();
        $propertiesBySaleStatus = $this->reports->propertiesBySaleStatus();
        $propertiesByCategory = $this->reports->propertiesByCategory();
        $propertiesBySubCategory = $this->reports->propertiesBySubCategory();
        $usersByRole = $this->reports->usersByRole();
        $managerRequestsByType = $this->reports->managerRequestsByType();
        $latestProperties = $this->reports->latestProperties();
        $latestManagerRequests = $this->reports->latestManagerRequests();
        $latestContactMessages = $this->reports->latestContactMessages();

        return view('admin.pages.reports.index', compact(
            'overview',
            'verificationSummary',
            'featuredSummary',
            'propertiesBySaleStatus',
            'propertiesByCategory',
            'propertiesBySubCategory',
            'usersByRole',
            'managerRequestsByType',
            'latestProperties',
            'latestManagerRequests',
            'latestContactMessages'
        ));
    }
}
