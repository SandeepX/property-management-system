<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    // Get the category that owns the blog.
    public function category()
    {
        return $this->belongsTo('App\Models\BlogCategory', 'category_id');
    }

    // get the tags of the blog
    public function tags()
    {
        return $this->belongsToMany('App\Models\BlogTag', 'blogs-tags',
            'blog_id', 'tag_id')->withTimestamps();
    }

    // get reviews for the blog
    public function reviews()
    {
        return $this->hasMany('App\Models\BlogReview', 'blog_id');
    }

    public function scopePublished($query)
    {
        return $query->where('isPublished', true);
    }

    public function scopeDraft($query)
    {
        return $query->where('isPublished', false);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $categoryId === null || $categoryId === ''
            ? $query
            : $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, ?string $term)
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.$term.'%';

        return $query->where(function ($q) use ($like) {
            $q->where('title', 'LIKE', $like)
                ->orWhere('subtitle', 'LIKE', $like)
                ->orWhere('description', 'LIKE', $like);
        });
    }

    public function scopeLatestFirst($query)
    {
        return $query->latest();
    }
}
