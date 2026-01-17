<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * Define the validation rules.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::exists('mab_categories', 'name')],
        ];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'The category name is mandatory.',
            'name.unique'   => 'This category already exists in our database.',
            'name.max'      => 'Keep the category name under 100 characters.',
        ];
    }
}
