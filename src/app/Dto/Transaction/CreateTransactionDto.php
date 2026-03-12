<?php

namespace App\Dto\Transaction;

class CreateTransactionDto
{
    public function __construct(
        public readonly float $amount,
        public readonly int $walletId,
        public readonly ?int $recipientId,
    ) {}
}
