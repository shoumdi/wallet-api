<?php

namespace App\Services\Wallet;

use App\Dto\Wallet\CreateWalletDto;
use App\Dto\Wallet\WalletDto;
use App\Models\Wallet;
use Illuminate\Contracts\Auth\Authenticatable;

class CreateWalletService
{
    public function execute(CreateWalletDto $dto, Authenticatable $user)
    {
        $wallet = $user->wallets()->create([
            'currency'=>$dto->currency,
            'balance'=>$dto->balance
        ]);
        return new WalletDto(
            $wallet->id,
            $wallet->currency,
            $wallet->balance,
            // $wallet->load('transactions')
        );
    }
}
