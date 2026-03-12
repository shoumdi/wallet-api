<?php

namespace App\Http\Requests;

use App\Dto\Wallet\CreateWalletDto;
use Illuminate\Foundation\Http\FormRequest;

class CreateWalletRequest extends FormRequest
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
            'currency'=>['required','string','max:3'],
            'balance'=>['required','numeric','min:0']
        ];
    }

    public function dto():CreateWalletDto{
        $data = $this->validated();
        return new CreateWalletDto(
            $data['currency'],
            $data['balance']
        );
    }
}
