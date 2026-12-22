<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogReview;
use App\Models\BlogTag;
use App\CustomServices\ImageService;
use App\Enums\PublishStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BlogService
{
    /* ---------------------------------------------------------------------
     | Blogs
     | -------------------------------------------------------------------*/

    public function storeBlog(array $data, bool $isPublished, ?UploadedFile $image = null): Blog
    {
        $blog = new Blog;
        $this->fillBlog($blog, $data, $isPublished);

        if ($image) {
            $blog->blog_image = ImageService::saveImage($image);
        }

        $blog->save();
        $blog->tags()->attach(array_filter((array) ($data['blog_tags'] ?? [])));

        return $blog;
    }

    public function updateBlog(Blog $blog, array $data, bool $isPublished, ?UploadedFile $image = null): Blog
    {
        $this->fillBlog($blog, $data, $isPublished);

        if ($image) {
            $oldFileName = $blog->blog_image;
            $blog->blog_image = ImageService::saveImage($image);

            if (! empty($oldFileName) && $oldFileName !== $blog->blog_image) {
                ImageService::deleteImage($oldFileName);
            }
        }

        $blog->save();
        $blog->tags()->sync(array_filter((array) ($data['blog_tags'] ?? [])));

        return $blog;
    }

    public function deleteBlog(Blog $blog): void
    {
        $image = $blog->blog_image;
        $blog->tags()->detach();
        $blog->reviews()->delete();

        if (! empty($image)) {
            ImageService::deleteImage($image);
        }

        $blog->delete();
    }

    public function deleteBlogImage(Blog $blog): void
    {
        $oldFileName = $blog->blog_image;
        $blog->blog_image = null;
        $blog->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }

    protected function fillBlog(Blog $blog, array $data, bool $isPublished): void
    {
        $title = ucwords(strtolower((string) $data['title']));

        $blog->title = $title;
        $blog->slug = Str::slug($title, '-');
        $blog->category_id = $data['blog_category'] ?? null;
        $blog->subtitle = $data['subtitle'] ?? null;
        $blog->author = $data['author'] ?? null;
        $blog->description = $data['description'] ?? null;
        $blog->isPublished = $isPublished ? PublishStatus::Published->value : PublishStatus::Draft->value;
    }

    /* ---------------------------------------------------------------------
     | Categories
     | -------------------------------------------------------------------*/

    public function storeCategory(array $data, bool $active): BlogCategory
    {
        $category = new BlogCategory;
        $this->fillCategory($category, $data, $active);
        $category->save();

        return $category;
    }

    public function updateCategory(BlogCategory $category, array $data, bool $active): BlogCategory
    {
        $this->fillCategory($category, $data, $active);
        $category->save();

        return $category;
    }

    public function deleteCategory(BlogCategory $category): void
    {
        Blog::where('category_id', $category->id)->update(['category_id' => null]);
        $category->delete();
    }

    protected function fillCategory(BlogCategory $category, array $data, bool $active): void
    {
        $title = ucwords(strtolower((string) $data['title']));

        $category->title = $title;
        $category->slug = Str::slug($title, '-');
        $category->description = $data['description'] ?? null;
        $category->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Tags
     | -------------------------------------------------------------------*/

    public function storeTag(array $data, bool $active): BlogTag
    {
        $tag = new BlogTag;
        $this->fillTag($tag, $data, $active);
        $tag->save();

        return $tag;
    }

    public function updateTag(BlogTag $tag, array $data, bool $active): BlogTag
    {
        $this->fillTag($tag, $data, $active);
        $tag->save();

        return $tag;
    }

    public function deleteTag(BlogTag $tag): void
    {
        $tag->blogs()->detach();
        $tag->delete();
    }

    protected function fillTag(BlogTag $tag, array $data, bool $active): void
    {
        $title = ucwords(strtolower((string) $data['title']));

        $tag->title = $title;
        $tag->slug = Str::slug($title, '-');
        $tag->description = $data['description'] ?? null;
        $tag->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Reviews
     | -------------------------------------------------------------------*/

    public function storeReview(Blog $blog, array $data, User $user): BlogReview
    {
        $review = new BlogReview;
        $review->blog_id = $blog->id;
        $review->user_id = $user->id;
        $review->client_message = strip_tags((string) $data['client_message']);
        $review->client_rating = $data['rating'] ?? null;
        $review->status = 0;
        $review->save();

        return $review;
    }
}
