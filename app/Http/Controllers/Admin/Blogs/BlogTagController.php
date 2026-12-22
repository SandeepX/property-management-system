<?php

namespace App\Http\Controllers\Admin\Blogs;

use App\Models\BlogTag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blogs\StoreBlogTagRequest;
use App\Http\Requests\Admin\Blogs\UpdateBlogTagRequest;
use App\Services\BlogService;
use Session;

class BlogTagController extends Controller
{
    public function __construct(protected BlogService $blogs) {}

    public function index()
    {
        $tags = BlogTag::latest()->get();

        return view('admin.pages.blogs.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.pages.blogs.tags.create');
    }

    public function store(StoreBlogTagRequest $request)
    {
        $this->blogs->storeTag($request->validated(), $request->has('status'));

        Session::flash('success', 'New Blog Tag Has Been Added!');

        return redirect()->route('blogs-tag.create');
    }

    public function show($id)
    {
        return redirect()->route('blogs-tag.index');
    }

    public function edit($id)
    {
        $tag = BlogTag::findOrFail($id);

        return view('admin.pages.blogs.tags.edit', compact('tag'));
    }

    public function update(UpdateBlogTagRequest $request, $id)
    {
        $tag = BlogTag::findOrFail($id);
        $this->blogs->updateTag($tag, $request->validated(), $request->has('status'));

        Session::flash('success', 'Tag Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $tag = BlogTag::findOrFail($id);
        $this->blogs->deleteTag($tag);

        Session::flash('success', 'Tag Has Been Deleted!');

        return redirect()->route('blogs-tag.index');
    }
}
