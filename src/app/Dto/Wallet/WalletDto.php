<?php

namespace App\Dto\Wallet;

use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class WalletDto
{
    public function __construct(
        public readonly int $id,
        public readonly string $currency,
        public readonly float $balance,
        public readonly ?array $transactions = null,
    ) {}

    public static function fromModel(Wallet $model): self
    {
        return new self(
            $model->id,
            $model->currency,
            $model->balance,
        );
    }
    public static function collection(Collection $wallets)
    {
        return array_map(fn($m) => WalletDto::fromModel($m), $wallets->toArray());
    }
}
