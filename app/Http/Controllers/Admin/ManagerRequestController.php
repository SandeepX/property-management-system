<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateManagerRequestRequest;
use App\Models\ManagerRequest;
use App\Services\ManagerRequestService;
use Session;

class ManagerRequestController extends Controller
{
    public function __construct(protected ManagerRequestService $managerRequests) {}

    public function getAllManagerRequest()
    {
        $managerRequests = ManagerRequest::with(['property', 'manager', 'user'])->latest()->get();

        return view('admin.pages.requests.managers.index', compact('managerRequests'));
    }

    public function getSingleRequest($id)
    {
        $managerRequest = ManagerRequest::findOrFail($id);

        return view('admin.pages.requests.managers.single', compact('managerRequest'));
    }

    public function updateRequest(UpdateManagerRequestRequest $request, $id)
    {
        $managerRequest = ManagerRequest::findOrFail($id);

        $result = $this->managerRequests->completeRequest($managerRequest, $request->has('isCompleted'));

        if (! $result['ok']) {
            Session::flash('danger', $result['message']);

            return redirect()->route('admin.request.index');
        }

        Session::flash('success', 'Request Completed');

        return redirect()->route('admin.request.index');
    }
}
