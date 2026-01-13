<?php

namespace Modules\Wallet\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Wallet\Services\WalletService;
use Modules\Wallet\Enums\TransactionStatus;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Models\Transaction;
use Modules\Organiztion\App\Models\Organization;
use Modules\Stores\App\Models\Store;

use Modules\Wallet\Http\Requests\Admin\StoreManualDepositRequest;
use Modules\Wallet\Http\Requests\Admin\UpdateManualDepositRequest;

class ManualDepositController extends Controller
{
    use HasDataTable;

    public function __construct(protected WalletService $walletService)
    {
    }

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Transaction::class,
            'wallet::manual_deposit.partials.table',
            'transactions',
            ['transactionable'],
            function ($query) {
                $query->whereJsonContains('meta->channel', 'admin')
                      ->where('type', TransactionType::DEPOSIT);
            }
        );
    }

    public function create()
    {
        return view('wallet::manual_deposit.create');
    }

    public function getEntities(Request $request)
    {
        $type = $request->input('type');
        $search = $request->input('search');

        if ($type === 'organization') {
            $query = Organization::query()->select('id', 'establishment_name', 'full_name');
            if ($search) {
                $query->where('establishment_name', 'like', "%{$search}%")
                      ->orWhere('full_name', 'like', "%{$search}%");
            }
            $data = $query->orderBy('id', 'desc')->limit(50)->get()->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->establishment_name ?? $item->full_name
                ];
            });
        } elseif ($type === 'shop') {
            $query = Store::query()->select('id', 'full_name');
            if ($search) {
                $query->where('full_name', 'like', "%{$search}%");
            }
            $data = $query->orderBy('full_name')->limit(50)->get()->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->full_name
                ];
            });
        } else {
            return response()->json([]);
        }

        return response()->json($data);
    }

    public function store(StoreManualDepositRequest $request)
    {
        $model = null;
        if ($request->type === 'organization') {
            $model = Organization::find($request->entity_id);
        } elseif ($request->type === 'shop') {
            $model = Store::find($request->entity_id);
        }

        if (!$model) {
            return back()->withErrors(['entity_id' => __('Entity not found')]);
        }

        try {
            $this->walletService->deposit(
                $model,
                $request->amount,
                __('Manual deposit by admin'),
                'admin',
                null,
                null,
                TransactionStatus::COMPLETED
            );

            noty()->success(__('Deposit successful'));
            return redirect()->route('wallet.manual-deposit.index');

        } catch (\Exception $e) {
            noty()->error($e->getMessage());
            return back()->withInput();
        }
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Ensure it is a manual deposit
        if ($transaction->type !== TransactionType::DEPOSIT || ($transaction->meta['channel'] ?? '') !== 'admin') {
             abort(404);
        }

        return view('wallet::manual_deposit.edit', compact('transaction'));
    }

    public function update(UpdateManualDepositRequest $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->type !== TransactionType::DEPOSIT || ($transaction->meta['channel'] ?? '') !== 'admin') {
             abort(404);
        }

        try {
            // Calculate difference
            $oldAmount = $transaction->amount;
            $newAmount = $request->amount;
            $diff = $newAmount - $oldAmount;

            if ($diff == 0) {
                 noty()->success(__('Updated successfully'));
                 return redirect()->route('wallet.manual-deposit.index');
            }

            // Update Wallet
            $wallet = $transaction->transactionable->wallet; // Assuming relationship or fetch it
            if (!$wallet) {
                 // Try to fetch wallet manually if relation not loaded
                 $wallet = \Modules\Wallet\Models\Wallet::where('walletable_type', $transaction->transactionable_type)
                            ->where('walletable_id', $transaction->transactionable_id)
                            ->firstOrFail();
            }

            if ($diff > 0) {
                // Add more funds
                $wallet->balance += $diff;
            } else {
                // Deduct funds (diff is negative)
                $wallet->balance += $diff; // Adding negative number = subtraction
                // We allow negative balance for admin corrections if needed, or check if balance < 0
            }
            $wallet->save();

            // Update Transaction
            $transaction->amount = $newAmount;
            $transaction->balance_after = $wallet->balance; 
            $transaction->save();

            noty()->success(__('Updated successfully'));
            return redirect()->route('wallet.manual-deposit.index');

        } catch (\Exception $e) {
            noty()->error($e->getMessage());
            return back()->withInput();
        }
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->type !== TransactionType::DEPOSIT || ($transaction->meta['channel'] ?? '') !== 'admin') {
             abort(404);
        }

        try {
            // Reverse transaction (deduct amount from wallet)
            $wallet = $transaction->transactionable->wallet;
            if (!$wallet) {
                 $wallet = \Modules\Wallet\Models\Wallet::where('walletable_type', $transaction->transactionable_type)
                            ->where('walletable_id', $transaction->transactionable_id)
                            ->firstOrFail();
            }

            $wallet->balance -= $transaction->amount;
            $wallet->save();

            $transaction->delete();

            return response()->json([
                'ok' => true,
                'message' => __('Deleted Successfully'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => __('Delete Failed') . ': ' . $e->getMessage(),
            ], 500);
        }
    }
}
