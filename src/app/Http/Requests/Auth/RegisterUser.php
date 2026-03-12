<?php

namespace App\Http\Requests\Auth;

use App\Dto\Auth\RegisterUserDto;
use Illuminate\Foundation\Http\FormRequest;

class RegisterUser extends FormRequest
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
            'email'=>['required','string','email'],
            'username'=>['required','string','min:5'],
            'password'=>['required','string','min:8']
        ];
    }

    public function dto():RegisterUserDto{
        $this->validated();
        return new RegisterUserDto(
            username:$this->input('username'),
            email:$this->input('email'),
            password:$this->input('password')
        );
    }
}
