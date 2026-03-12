<?php

namespace App\Http\Requests;

use App\Dto\Transaction\CreateTransactionDto;
use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    protected function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('id')
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['int', 'required', 'exists:wallets,id'],
            'amount' => ['required','numeric', 'min:1'],
            'recipient_id' => ['int', 'sometimes', 'exists:wallets,id']
        ];
    }

    public function dto(): CreateTransactionDto
    {
        $data = $this->validated();
        return new CreateTransactionDto(
            amount:(float)$data['amount'],
            walletId:$data['id'],
            recipientId:(isset($data['recipient_id'])) ? $data['recipient_id'] : null
        );
    }
}
