<?php

namespace App\Http\Requests\Admin\Blogs;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('blog');

        return [
            'title' => 'required|max:191|unique:blogs,title,'.$id,
            'subtitle' => 'required|max:191',
            'blog_category' => 'required',
            'author' => 'required|max:191',
            'description' => 'required',
            'blog_image' => 'sometimes|nullable|image',
        ];
    }
}
