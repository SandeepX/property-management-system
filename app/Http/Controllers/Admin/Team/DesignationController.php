<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Team\StoreDesignationRequest;
use App\Http\Requests\Admin\Team\UpdateDesignationRequest;
use App\Services\TeamService;
use App\Models\TeamDesignation;
use Session;

class DesignationController extends Controller
{
    public function __construct(protected TeamService $team) {}

    public function index()
    {
        $designations = TeamDesignation::orderBy('sorting_order', 'asc')->get();

        return view('admin.pages.teams.designations.index', compact('designations'));
    }

    public function create()
    {
        return view('admin.pages.teams.designations.create');
    }

    public function store(StoreDesignationRequest $request)
    {
        $this->team->storeDesignation($request->validated(), $request->has('status'));

        Session::flash('success', 'New Designation Has Been Added!');

        return redirect()->route('designations.create');
    }

    public function show($id)
    {
        return redirect()->route('designations.index');
    }

    public function edit($id)
    {
        $designation = TeamDesignation::findOrFail($id);

        return view('admin.pages.teams.designations.edit', compact('designation'));
    }

    public function update(UpdateDesignationRequest $request, $id)
    {
        $designation = TeamDesignation::findOrFail($id);
        $this->team->updateDesignation($designation, $request->validated(), $request->has('status'));

        Session::flash('success', 'Designation Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $designation = TeamDesignation::findOrFail($id);
        $this->team->deleteDesignation($designation);

        Session::flash('success', 'Designation Has Been Deleted!');

        return redirect()->route('designations.index');
    }
}
