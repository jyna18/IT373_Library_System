<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Category;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'introduction' => 'nullable|string|max:1000',
            'full_story' => 'nullable|string|min:200',
            'source_url' => 'nullable|url|max:2048',
            'year'   => 'nullable|integer|min:1000',
            'category_id' => [
                'required',
                'integer',
                Rule::in(Category::whereIn('name', [
                    'Horror', 'Romance', 'Fiction', 'Adventure', 'Fantasy',
                    "Children's Reading", 'Action',
                ])->pluck('id')->all()),
            ],
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
