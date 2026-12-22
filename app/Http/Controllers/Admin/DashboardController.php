<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Reports\Contracts\ReportRepositoryInterface;

class DashboardController extends Controller
{
    public function __construct(protected ReportRepositoryInterface $reports) {}

    public function index()
    {
        $overview = $this->reports->overview();
        $verificationSummary = $this->reports->propertyVerificationSummary();
        $featuredSummary = $this->reports->propertyFeaturedSummary();
        $propertiesByCategory = $this->reports->propertiesByCategory();
        $usersByRole = $this->reports->usersByRole();
        $latestProperties = $this->reports->latestProperties(6);
        $latestManagerRequests = $this->reports->latestManagerRequests(5);
        $latestContactMessages = $this->reports->latestContactMessages(5);
        $latestPropertyRequests = $this->reports->latestPropertyRequests(5);
        $latestUsers = $this->reports->latestUsers(5);
        $unreadNotifications = auth()->user()->unreadNotifications()->count();

        return view('admin.pages.dashboard', compact(
            'overview',
            'verificationSummary',
            'featuredSummary',
            'propertiesByCategory',
            'usersByRole',
            'latestProperties',
            'latestManagerRequests',
            'latestContactMessages',
            'latestPropertyRequests',
            'latestUsers',
            'unreadNotifications'
        ));
    }
}
