<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogReview;
use App\Models\BlogTag;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BlogReviewRequest;
use App\Models\Property;
use App\Services\BlogService;
use Illuminate\Support\Facades\Auth;
use Session;

class BlogListingController extends Controller
{
    public function __construct(protected BlogService $blogs) {}

    public function getAllBlogs()
    {
        $blogs = Blog::published()->latest()->paginate(8);
        $recentProperties = Property::active()->verified()->recent()->take(5)->get();
        $blogCategories = BlogCategory::active()->latest()->take(5)->get();
        $tags = BlogTag::active()->latest()->take(10)->get();

        return view('frontend.pages.blogs.index', compact(
            'blogs',
            'recentProperties',
            'blogCategories',
            'tags'
        ));
    }

    public function getSingleBlog($slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();
        $blogTags = $blog->tags;
        $recentProperties = Property::active()->verified()->recent()->take(5)->get();
        $blogCategories = BlogCategory::active()->latest()->take(5)->get();
        $tags = BlogTag::active()->latest()->take(10)->get();
        $blogReviews = BlogReview::where('blog_id', $blog->id)->get();

        return view('frontend.pages.blogs.single', compact(
            'blog',
            'blogTags',
            'recentProperties',
            'blogCategories',
            'tags',
            'blogReviews'
        ));
    }

    public function getBlogsByCategory($slug)
    {
        $category = BlogCategory::active()->where('slug', $slug)->firstOrFail();
        $blogs = Blog::published()->where('category_id', $category->id)->latest()->paginate(8);
        $recentProperties = Property::active()->verified()->recent()->take(5)->get();
        $blogCategories = BlogCategory::active()->latest()->take(5)->get();
        $tags = BlogTag::active()->latest()->take(10)->get();

        return view('frontend.pages.blogs.index', compact(
            'blogs',
            'recentProperties',
            'blogCategories',
            'tags'
        ));
    }

    public function getBlogsByTag($slug)
    {
        $tag = BlogTag::active()->where('slug', $slug)->firstOrFail();
        $blogs = Blog::published()
            ->whereHas('tags', function ($query) use ($tag) {
                $query->where('id', $tag->id);
            })
            ->latest()
            ->paginate(8);
        $recentProperties = Property::active()->verified()->recent()->take(5)->get();
        $blogCategories = BlogCategory::active()->latest()->take(5)->get();
        $tags = BlogTag::active()->latest()->take(10)->get();

        return view('frontend.pages.blogs.index', compact(
            'blogs',
            'recentProperties',
            'blogCategories',
            'tags'
        ));
    }

    public function storeBlogReview(BlogReviewRequest $request, $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $this->blogs->storeReview($blog, $request->validated(), Auth::user());

        Session::flash('success', 'Thank You For Your Comment');

        return redirect()->back()->with('review', 'review');
    }
}
