<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Team\StoreTeamMemberRequest;
use App\Http\Requests\Admin\Team\UpdateTeamMemberRequest;
use App\Services\TeamService;
use App\Models\TeamCategory;
use App\Models\TeamDesignation;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Session;

class TeamMemberController extends Controller
{
    public function __construct(protected TeamService $team) {}

    public function deleteImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $member = TeamMember::findOrFail($id);
            $this->team->deleteMemberImage($member);
        }
    }

    public function index()
    {
        $members = TeamMember::with(['category', 'designation'])->get();

        return view('admin.pages.teams.members.index', compact('members'));
    }

    public function create()
    {
        $teamCategories = TeamCategory::get();
        $designations = TeamDesignation::where('status', 1)->orderBy('sorting_order', 'asc')->get();

        return view('admin.pages.teams.members.create', compact('teamCategories', 'designations'));
    }

    public function store(StoreTeamMemberRequest $request)
    {
        $this->team->storeMember(
            $request->validated(),
            $request->has('status'),
            $request->file('image')
        );

        Session::flash('success', 'New Team Member Has Been Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('members.index');
    }

    public function edit($id)
    {
        $member = TeamMember::findOrFail($id);
        $teamCategories = TeamCategory::get();
        $designations = TeamDesignation::where('status', 1)->orderBy('sorting_order', 'asc')->get();

        return view('admin.pages.teams.members.edit', compact('teamCategories', 'designations', 'member'));
    }

    public function update(UpdateTeamMemberRequest $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $this->team->updateMember(
            $member,
            $request->validated(),
            $request->has('status'),
            $request->file('image')
        );

        Session::flash('success', 'Team Member Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $member = TeamMember::findOrFail($id);
        $this->team->deleteMember($member);

        Session::flash('success', 'Team Member Has Been Deleted!');

        return redirect()->route('members.index');
    }
}
