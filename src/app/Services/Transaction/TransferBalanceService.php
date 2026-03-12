<?php

namespace App\Services\Transaction;

use App\Dto\Transaction\CreateTransactionDto;
use App\Dto\Transaction\TransactionDto;
use App\Enums\TransactionType;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class TransferBalanceService
{

    public function execute(CreateTransactionDto $dto)
    {

        return DB::transaction(function () use($dto) {
            $wallet = Wallet::find($dto->walletId);
            $wallet->withdraw($dto->amount);
            $recepient = Wallet::find($dto->recipientId);
            $recepient->deposit($dto->amount);
            $transaction = $wallet->transactions()->create([
                'amount' => $dto->amount,
                'type' => (TransactionType::TRANSFER)->name
            ]);
            return new TransactionDto(
                $transaction->id,
                $transaction->amount,
                $transaction->type,
                $recepient->user->username
            );
        });
    }
}
