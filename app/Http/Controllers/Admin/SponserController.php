<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSponserRequest;
use App\Http\Requests\Admin\UpdateSponserRequest;
use App\Services\SiteContentService;
use App\Models\Sponser;
use Illuminate\Http\Request;
use Session;

class SponserController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function deleteImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $sponser = Sponser::findOrFail($id);
            $this->content->deleteSponserImage($sponser);
        }
    }

    public function index()
    {
        $sponsers = Sponser::latest()->get();

        return view('admin.pages.sponsers.index', compact('sponsers'));
    }

    public function create()
    {
        return view('admin.pages.sponsers.create');
    }

    public function store(StoreSponserRequest $request)
    {
        $this->content->storeSponser(
            $request->validated(),
            $request->has('status'),
            $request->file('company_logo')
        );

        Session::flash('success', 'New Sponser Has Been Added!');

        return redirect()->route('sponsers.create');
    }

    public function show($id)
    {
        return redirect()->route('sponsers.create');
    }

    public function edit($id)
    {
        $sponser = Sponser::findOrFail($id);

        return view('admin.pages.sponsers.edit', compact('sponser'));
    }

    public function update(UpdateSponserRequest $request, $id)
    {
        $sponser = Sponser::findOrFail($id);

        $this->content->updateSponser(
            $sponser,
            $request->validated(),
            $request->has('status'),
            $request->file('company_logo')
        );

        Session::flash('success', 'Sponser Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $sponser = Sponser::findOrFail($id);
        $this->content->deleteSponser($sponser);

        Session::flash('success', 'Sponser Has Been Deleted!');

        return redirect()->route('sponsers.index');
    }
}
