<?php

namespace App\Http\Controllers\Admin\Blogs;

use App\Models\BlogCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blogs\StoreBlogCategoryRequest;
use App\Http\Requests\Admin\Blogs\UpdateBlogCategoryRequest;
use App\Services\BlogService;
use Session;

class BlogCategoryController extends Controller
{
    public function __construct(protected BlogService $blogs) {}

    public function index()
    {
        $blogCategories = BlogCategory::latest()->get();

        return view('admin.pages.blogs.category.index', compact('blogCategories'));
    }

    public function create()
    {
        return view('admin.pages.blogs.category.create');
    }

    public function store(StoreBlogCategoryRequest $request)
    {
        $this->blogs->storeCategory($request->validated(), $request->has('status'));

        Session::flash('success', 'New Blog Cateogory Has Been Added!');

        return redirect()->route('blogs-category.create');
    }

    public function show($id)
    {
        return redirect()->route('blogs-category.index');
    }

    public function edit($id)
    {
        $category = BlogCategory::findOrFail($id);

        return view('admin.pages.blogs.category.edit', compact('category'));
    }

    public function update(UpdateBlogCategoryRequest $request, $id)
    {
        $category = BlogCategory::findOrFail($id);
        $this->blogs->updateCategory($category, $request->validated(), $request->has('status'));

        Session::flash('success', 'Blog Cateogory Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $category = BlogCategory::findOrFail($id);
        $this->blogs->deleteCategory($category);

        Session::flash('success', 'Blog Cateogory Has Been Deleted!');

        return redirect()->route('blogs-category.index');
    }
}
