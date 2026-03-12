<?php

namespace App\Http\Requests\Auth;

use App\Dto\Auth\AuthenticateUserDto;
use App\Dto\Auth\RegiseterUserDto;
use Illuminate\Foundation\Http\FormRequest;

class AuthenticateUser extends FormRequest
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
            'password'=>['required','string','min:8']
        ];
    }

    public function dto():AuthenticateUserDto{
        $this->validated();
        return new AuthenticateUserDto(
            email:$this->input('email'),
            password:$this->input('password')
        );
    }
}
