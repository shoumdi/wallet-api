<?php

namespace App\Services\Transaction;

use App\Dto\Transaction\CreateTransactionDto;
use App\Dto\Transaction\TransactionDto;
use App\Enums\TransactionType;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WithdrawBalanceService
{

    public function execute(CreateTransactionDto $dto)
    {
        return DB::transaction(function () use ($dto) {

            $wallet = Wallet::find($dto->walletId);
            $wallet->withdraw($dto->amount);
            $transaction = $wallet->transactions()->create([
                'amount' => $dto->amount,
                'type' => (TransactionType::WITHDRAW)->name
            ]);
            return new TransactionDto(
                id: $transaction->id,
                amount: $transaction->amount,
                type: $transaction->type,
            );
        });
    }
}
