<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class updateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'title' => ['required', 'string', 'max:100', 'unique:mab_events,title,' . $this->route('id')],
            'description' => ['required', 'string', 'max:1000'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'place' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:mab_categories,id'],
            'capacity' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:active,archived'],
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The event title is mandatory.',
            'title.unique'   => 'This event already exists in our database.',
            'title.max'      => 'Keep the event title under 100 characters.',
            'description.required' => 'The event description is mandatory.',
            'description.max'      => 'Keep the event description under 1000 characters.',
            'start_date.required' => 'The start date is mandatory.',
            'start_date.after_or_equal' => 'The start date must be today or a future date.',
            'end_date.required' => 'The end date is mandatory.',
            'end_date.after_or_equal' => 'The end date must be the same as or after the start date.',
            'place.required' => 'The event place is mandatory.',
            'place.max'      => 'Keep the event place under 255 characters.',
            'price.required' => 'The event price is mandatory.',
            'price.numeric'  => 'The event price must be a valid number.',
            'price.min'      => 'The event price must be at least 0.',
            'category_id.required' => 'The event category is mandatory.',
            'category_id.exists'   => 'The selected category does not exist.',
            'capacity.required' => 'The event capacity is mandatory.',
            'capacity.integer'  => 'The event capacity must be a valid integer.',
            'capacity.min'      => 'The event capacity must be at least 1.',
            'image.required' => 'The event image is mandatory.',
            'image.image'    => 'The event image must be a valid image file.',
            'image.max'      => 'The event image must not exceed 2MB in size.',
            'is_free.required' => 'The is_free field is mandatory.',
            'is_free.boolean'  => 'The is_free field must be true or false.',
            'created_by.required' => 'The event creator is mandatory.',
            'created_by.exists'   => 'The selected creator does not exist.',
        ];
    }
}
