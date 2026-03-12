<?php

namespace App\Http\Controllers\Transaction;

use App\Dto\Wallet\WalletDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Http\Resources\WalletResource;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\Transaction\DepositBalanceService;
use App\Services\Transaction\TransferBalanceService;
use App\Services\Transaction\WithdrawBalanceService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;

class TransactionController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        return response()->json(
            data: WalletDto::collection(Wallet::with('transactions')->all()),
            status: 200
        );
    }

    public function deposit(TransactionRequest $request, DepositBalanceService $service)
    {
        $this->authorize('create', [Transaction::class, $request->dto()->walletId]);
        return response()->json(
            data: $service->execute($request->dto()),
            status: 201
        );
    }

    public function withdraw(TransactionRequest $request, WithdrawBalanceService $service)
    {
        $this->authorize('create', [Transaction::class, $request->dto()->walletId]);
        return response()->json(
            data: $service->execute($request->dto()),
            status: 201
        );
    }

    public function transfer(TransactionRequest $request, TransferBalanceService $service)
    {
        $this->authorize('create', [Transaction::class, $request->dto()->walletId]);
        return response()->json(
            data: $service->execute($request->dto()),
            status: 201
        );
    }
}
