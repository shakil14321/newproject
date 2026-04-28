<?php

namespace Modules\Blog\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveBlogRequest extends FormRequest
{
    public function rules() : array
    {
        return [
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
}
