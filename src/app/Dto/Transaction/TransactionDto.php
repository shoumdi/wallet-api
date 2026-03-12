<?php

namespace App\Dto\Transaction;

use App\Enums\TransactionType;

class TransactionDto
{
    public function __construct(
        public readonly int $id,
        public readonly float $amount,
        public readonly string $type,
        public readonly ?string $recipient = null,
    ) {}
}
