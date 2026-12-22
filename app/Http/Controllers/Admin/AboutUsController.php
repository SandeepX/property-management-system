<?php

namespace App\Http\Controllers\Admin;

use App\Models\AboutUs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutRequest;
use App\Services\SiteContentService;
use Illuminate\Http\Request;
use Session;

class AboutUsController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function deleteImage(Request $request, $column)
    {
        if ($request->ajax()) {
            if (! $this->content->deleteAboutImage($column)) {
                return response()->json('No image found.', 400);
            }
        }
    }

    public function editAbout()
    {
        $about = AboutUs::first();

        return view('admin.pages.about.about', compact('about'));
    }

    public function updateAbout(UpdateAboutRequest $request)
    {
        $this->content->updateAbout(
            $request->validated(),
            $request->file('ceo_image'),
            $request->file('bg_image')
        );

        Session::flash('success', 'About Us Has Been Updated');

        return redirect()->back();
    }
}
