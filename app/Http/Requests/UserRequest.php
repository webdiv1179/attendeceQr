<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
    public function rules()
    {
        $userId = $this->route('Users');
        return [
            'name' => 'required|string|max:255',


            'email' => $this->isMethod('post')
                ? 'required|email|unique:users,email'
                : 'nullable|email|unique:users,email,' . $userId,


            'password' => $this->isMethod('post')
                ? 'required|string|min:6|confirmed'
                : 'nullable|string|min:6|confirmed',

            'phone' => 'required|string|max:22',
            'image' => 'nullable|image',
            'role' => 'nullable|in:admin,student,teacher',
            'gender' => 'nullable|in:male,female',
        ];
    }


}
