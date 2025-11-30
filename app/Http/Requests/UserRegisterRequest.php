<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'firstname'     => 'required|string|max:60',
            'lastname'      => 'required|string|max:60',
            'email'         => 'required|string|email|max:150|unique:users,email',
            'password'      => 'required|string|min:6|confirmed',
            'image'         => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg,wemp|max:2048',
            'phone'         => 'sometimes|nullable|string|max:20',
            // 'refer'         => 'sometimes|nullable|string|exists:users,referral_id',

        ];
    }
}

