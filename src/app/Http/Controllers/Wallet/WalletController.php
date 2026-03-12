<?php

namespace App\Http\Controllers\Wallet;

use App\Dto\Transaction\TransactionDto;
use App\Dto\Wallet\WalletDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateWalletRequest;
use App\Http\Resources\WalletResource;
use App\Models\Wallet;
use App\Policies\WalletPolicy;
use App\Services\Wallet\CreateWalletService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class WalletController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        return response()->json(

            data: array_map(
                fn($m) => new WalletDto(
                    $m['id'],
                    $m['currency'],
                    $m['balance'],
                    array_map(fn($t) => new TransactionDto(
                        $t['id'],
                        $t['amount'],
                        $t['type'],
                        $t['wallet_id']
                    ), $m['transactions'])
                ),
                Auth::guard()->user()->wallets()->with('transactions')->get()->toarray()
            ),
            status: 200
        );
    }
    public function show($id)
    {
        $wallet = Wallet::find($id)->with('transactions')->first();
        $this->authorize('view', [Wallet::class, $wallet]);
        return response()->json(
            data: new WalletDto($wallet->id, $wallet->currency, $wallet->balance),
            status: 200
        );
    }
    public function store(CreateWalletRequest $req, CreateWalletService $service)
    {
        $walletDto = $service->execute($req->dto(), auth()->guard()->user());
        return response()->json(
            data: $walletDto,
            status: 201
        );
    }
}
