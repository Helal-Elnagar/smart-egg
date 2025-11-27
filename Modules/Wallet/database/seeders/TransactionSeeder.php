<?php

namespace Modules\Wallet\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Modules\Wallet\Models\Transaction;
use Modules\Wallet\Enums\TransactionType;
use Modules\Wallet\Enums\TransactionStatus;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please seed users first.');
            return;
        }

        $transactionTypes = TransactionType::cases();
        $statuses = TransactionStatus::cases();

        foreach ($users as $user) {
            $balance = $user->balance ?? 0;

            // Create 5 sample transactions for each user
            for ($i = 1; $i <= 5; $i++) {
                $type = $transactionTypes[array_rand($transactionTypes)];
                $status = $statuses[array_rand($statuses)];
                $amount = rand(10, 500);
                
                $balanceBefore = $balance;
                
                // Calculate balance after based on transaction type and status
                if ($status === TransactionStatus::COMPLETED) {
                    if ($type->isCredit()) {
                        $balance += $amount;
                    } elseif ($type->isDebit()) {
                        // Only deduct if balance is sufficient
                        if ($balance >= $amount) {
                            $balance -= $amount;
                        } else {
                            // Mark transaction as failed if insufficient balance
                            $status = TransactionStatus::FAILED;
                        }
                    }
                }
                
                $balanceAfter = $balance;

                Transaction::create([
                    'user_id' => $user->id,
                    'reference' => 'TXN-' . strtoupper(uniqid()),
                    'type' => $type,
                    'status' => $status,
                    'amount' => $amount,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'description' => $type->label() . ' transaction for user ' . $user->name,
                ]);
            }

            // Update user's final balance
            $user->update(['balance' => $balance]);
        }

        $this->command->info('Transactions seeded successfully!');
    }
}
