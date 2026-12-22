<?php

namespace App\Http\Controllers\Admin\Blogs;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blogs\StoreBlogRequest;
use App\Http\Requests\Admin\Blogs\UpdateBlogRequest;
use App\Services\BlogService;
use Illuminate\Http\Request;
use Session;

class BlogController extends Controller
{
    public function __construct(protected BlogService $blogs) {}

    public function deleteImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $blog = Blog::findOrFail($id);
            $this->blogs->deleteBlogImage($blog);
        }
    }

    public function index()
    {
        $blogs = Blog::with(['category'])->latest()->get();

        return view('admin.pages.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $blogCategories = BlogCategory::where('status', 1)->latest()->get();
        $tags = BlogTag::where('status', 1)->latest()->get();

        return view('admin.pages.blogs.create', compact('blogCategories', 'tags'));
    }

    public function store(StoreBlogRequest $request)
    {
        $this->blogs->storeBlog(
            $request->validated(),
            $request->has('isPublished'),
            $request->file('blog_image')
        );

        Session::flash('success', 'New Blog Has Been Added!');

        return redirect()->back();
    }

    public function show($id)
    {
        return redirect()->route('blogs.index');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $blogTags = $blog->tags->pluck('id')->all();
        $blogCategories = BlogCategory::where('status', 1)->latest()->get();
        $tags = BlogTag::where('status', 1)->latest()->get();

        return view('admin.pages.blogs.edit', compact('blogCategories', 'tags', 'blog', 'blogTags'));
    }

    public function update(UpdateBlogRequest $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $this->blogs->updateBlog(
            $blog,
            $request->validated(),
            $request->has('isPublished'),
            $request->file('blog_image')
        );

        Session::flash('success', 'Blog Has Been Updated!');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $this->blogs->deleteBlog($blog);

        Session::flash('success', 'Blog Has Been Deleted!');

        return redirect()->route('blogs.index');
    }
}
