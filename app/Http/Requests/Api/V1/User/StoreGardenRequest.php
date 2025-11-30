<?php

namespace App\Http\Requests\Api\V1\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreGardenRequest extends FormRequest
{
    public function authorize()
    {
        return true; // auth middleware is applied on route
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:1000',
            'country' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            // 'facilities' removed — use 'activities' (categories) instead
            'activities' => 'nullable|array',
            'activities.*' => 'integer|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
            "age"=> "required|string|max:255",
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:60',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('Name is required'),
            'location.required' => __('Location (address) is required'),
        ];
    }
}
