<?php

namespace App\Dto\Wallet;

class CreateWalletDto
{
    public function __construct(
        public readonly string $currency,
        public readonly float $balance,
    ) {}
}
