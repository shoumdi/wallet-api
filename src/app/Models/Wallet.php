<?php

namespace App\Models;

use App\Exceptions\Domain\InsuficientBalanceException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = ['currency', 'balance'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * @param amount : the amount of withrdrown money
     * @throws InsuficientBalanceException
     */
    public function withdraw(float $amount)
    {
        if (($this->balance -= $amount) < 0) throw new InsuficientBalanceException();
        $this->save();
    }

    /**
     * @param amount : the amount of diposited money
     */
    public function deposit(float $amount)
    {
        $this->balance += $amount;
        $this->save();
    }
}
