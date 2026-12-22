<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Services\SiteContentService;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Session;

class TestimonialController extends Controller
{
    public function __construct(protected SiteContentService $content) {}

    public function deleteImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $testimonial = Testimonial::findOrFail($id);
            $this->content->deleteTestimonialImage($testimonial);
        }
    }

    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.pages.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.pages.testimonials.create');
    }

    public function store(StoreTestimonialRequest $request)
    {
        $this->content->storeTestimonial(
            $request->validated(),
            $request->has('status'),
            $request->file('client_image')
        );

        Session::flash('success', 'New Testimonial Has Been Added!');

        return redirect()->route('testimonials.create');
    }

    public function show($id)
    {
        return redirect()->route('testimonials.create');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('admin.pages.testimonials.edit', compact('testimonial'));
    }

    public function update(UpdateTestimonialRequest $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $this->content->updateTestimonial(
            $testimonial,
            $request->validated(),
            $request->has('status'),
            $request->file('client_image')
        );

        Session::flash('success', 'Testimonial Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->content->deleteTestimonial($testimonial);

        Session::flash('success', 'Testimonial Has Been Deleted!');

        return redirect()->route('testimonials.index');
    }
}
