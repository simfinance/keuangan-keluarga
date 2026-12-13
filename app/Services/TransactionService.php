<?php



namespace App\Services;



use App\Category;

use App\Debt;
use App\DebtPayment;

use App\Transaction;

use App\TransactionAllocation;

use App\User;

use App\Wallet;

use App\WalletOwner;

use Illuminate\Support\Facades\DB;

use Illuminate\Validation\ValidationException;



class TransactionService

{

    public function create(array $data, User $user)

    {

        return DB::transaction(function () use ($data, $user) {



            $familyId = (int) $user->family_id;



            $type = $data['type'] ?? null;

            $categoryId = (int) ($data['category_id'] ?? 0);

            $amount = (int) ($data['amount'] ?? 0);

            $allocations = $data['allocations'] ?? [];

            $debt = $data['debt'] ?? null;

            if (!is_array($allocations))
            {
                throw ValidationException::withMessages([
                    'allocations' => 'Format alokasi pemilik dana tidak valid.'
                ]);
            }

            if ($debt !== null && !is_array($debt))
            {
                throw ValidationException::withMessages([
                    'debt' => 'Format data hutang/piutang tidak valid.'
                ]);
            }

            foreach ($allocations as $allocation)
            {
                if (!is_array($allocation))
                {
                    throw ValidationException::withMessages([
                        'allocations' => 'Format salah satu alokasi pemilik dana tidak valid.'
                    ]);
                }

                foreach (['user_id', 'amount', 'direction'] as $field)
                {
                    if (isset($allocation[$field]) && !is_scalar($allocation[$field]))
                    {
                        throw ValidationException::withMessages([
                            'allocations' => 'Data alokasi pemilik dana tidak valid.'
                        ]);
                    }
                }
            }



            if (!in_array($type, [

                'income',

                'expense',

                'ownership_transfer',

                'wallet_transfer'

            ]))

            {

                throw ValidationException::withMessages([

                    'type' => 'Tipe transaksi tidak valid.'

                ]);

            }



            if ($amount <= 0)

            {

                throw ValidationException::withMessages([

                    'amount' => 'Nominal transaksi harus lebih dari 0.'

                ]);

            }



            $wallet = Wallet::where('id', $data['wallet_id'] ?? 0)

                ->where('family_id', $familyId)

                ->where('status', true)

                ->lockForUpdate()

                ->first();



            if (!$wallet)

            {

                throw ValidationException::withMessages([

                    'wallet_id' => 'Wallet tidak valid atau sudah tidak aktif.'

                ]);

            }



            $destinationWallet = null;



            if ($type === 'wallet_transfer')

            {

                $destinationWalletId = (int) ($data['destination_wallet_id'] ?? 0);



                if ($destinationWalletId <= 0)

                {

                    throw ValidationException::withMessages([

                        'destination_wallet_id' =>

                            'Wallet tujuan harus ditentukan.'

                    ]);

                }

$destinationWallet = Wallet::where('id', $destinationWalletId)

                    ->where('family_id', $familyId)

                    ->where('status', true)

                    ->lockForUpdate()

                    ->first();



                if (!$destinationWallet)

                {

                    throw ValidationException::withMessages([

                        'destination_wallet_id' =>

                            'Wallet tujuan tidak valid atau sudah tidak aktif.'

                    ]);

                }

            }



            $category = Category::where('id', $categoryId)

                ->where('family_id', $familyId)

                ->where('type', $type)

                ->first();



            if (!$category)

            {

                throw ValidationException::withMessages([

                    'category_id' =>

                        'Kategori tidak valid atau tidak sesuai dengan jenis transaksi.'

                ]);

            }

if ($type === 'wallet_transfer')

            {

                $this->validateWalletTransfer(

                    $data,

                    $familyId,

                    $amount,

                    $wallet,

                    $destinationWallet,

                    $allocations

                );

            }

            else

            {

                $this->validateAllocations(

                    $allocations,

                    $familyId,

                    $amount,

                    $type,

                    $wallet

                );

            }



            if (!empty($debt))

            {

                $this->validateDebtData(
                    $debt,
                    $familyId,
                    $type,
                    $allocations
                );

            }



            $transaction = Transaction::create([

                'wallet_id' => $wallet->id,

                'destination_wallet_id' => $destinationWallet

                    ? $destinationWallet->id

                    : null,

                'category_id' => $category->id,

                'type' => $type,

                'family_id' => $familyId,

                'amount' => $amount,

                'date' => $data['date'],

                'notes' => $data['notes'] ?? '',

                'is_hutang' => !empty($debt),

                'debitur' => !empty($debt['debitur'])

                    ? (int) $debt['debitur']

                    : null

            ]);



            if ($type === 'income')

            {

                $this->ensureIncomeOwners(

                    $wallet,

                    $allocations

                );

            }



            $this->createAllocations(

                $transaction,

                $allocations

            );



            if ($type === 'ownership_transfer')

            {

                $this->ensureOwnershipTransferOwner(

                    $wallet,

                    $allocations

                );

            }



            if ($type === 'wallet_transfer')

            {

                $this->ensureWalletTransferDestinationOwner(

                    $destinationWallet,

                    $allocations

                );

            }



            if (!empty($debt))

            {

                $this->createDebt(

                    $transaction,

                    $debt,

                    $familyId

                );

            }



            return $transaction;

        });

    }





    public function update($id, array $data, User $user)

    {

        return DB::transaction(function () use ($id, $data, $user) {



            $familyId = (int) $user->family_id;



            $transaction = Transaction::where('id', $id)

                ->where('family_id', $familyId)

                ->lockForUpdate()

                ->first();



            if (!$transaction)

            {

                throw ValidationException::withMessages([

                    'transaction' => 'Transaksi tidak ditemukan.'

                ]);

            }



            
            // Payment transactions must only be managed through the debt-payment flow.
            if (DebtPayment::where('transaction_id', $transaction->id)->exists())
            {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi pembayaran hutang/piutang tidak dapat diubah atau dihapus dari menu transaksi biasa.'
                ]);
            }

            // Preserve the original debt and its payment history.
            $debtRecord = Debt::where('transaction_id', $transaction->id)
                ->lockForUpdate()
                ->first();

            if ($debtRecord && DebtPayment::where('debt_id', $debtRecord->id)->exists())
            {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi hutang/piutang yang sudah memiliki riwayat pembayaran tidak dapat diubah atau dihapus.'
                ]);
            }
$oldAllocations = TransactionAllocation::where(

                'transaction_id',

                $transaction->id

            )->get();



            $walletIds = [

                (int) $transaction->wallet_id

            ];



            if ($transaction->destination_wallet_id)

            {

                $walletIds[] = (int) $transaction->destination_wallet_id;

            }



            if (!empty($data['wallet_id']))

            {

                $walletIds[] = (int) $data['wallet_id'];

            }



            if (($data['type'] ?? null) === 'wallet_transfer'

                && !empty($data['destination_wallet_id']))

            {

                $walletIds[] = (int) $data['destination_wallet_id'];

            }



            $wallets = $this->lockWallets(

                $familyId,

                $walletIds

            );



            $wallet = $wallets->get((int) ($data['wallet_id'] ?? 0));



            if (!$wallet || !$wallet->status)

            {

                throw ValidationException::withMessages([

                    'wallet_id' => 'Wallet tidak valid atau sudah tidak aktif.'

                ]);

            }



            $type = $data['type'] ?? null;

            $categoryId = (int) ($data['category_id'] ?? 0);

            $amount = (int) ($data['amount'] ?? 0);

            $allocations = $data['allocations'] ?? [];

            $debt = $data['debt'] ?? null;

            if (!is_array($allocations))
            {
                throw ValidationException::withMessages([
                    'allocations' => 'Format alokasi pemilik dana tidak valid.'
                ]);
            }

            if ($debt !== null && !is_array($debt))
            {
                throw ValidationException::withMessages([
                    'debt' => 'Format data hutang/piutang tidak valid.'
                ]);
            }

            foreach ($allocations as $allocation)
            {
                if (!is_array($allocation))
                {
                    throw ValidationException::withMessages([
                        'allocations' => 'Format salah satu alokasi pemilik dana tidak valid.'
                    ]);
                }

                foreach (['user_id', 'amount', 'direction'] as $field)
                {
                    if (isset($allocation[$field]) && !is_scalar($allocation[$field]))
                    {
                        throw ValidationException::withMessages([
                            'allocations' => 'Data alokasi pemilik dana tidak valid.'
                        ]);
                    }
                }
            }



            if (!in_array($type, [

                'income',

                'expense',

                'ownership_transfer',

                'wallet_transfer'

            ]))

            {

                throw ValidationException::withMessages([

                    'type' => 'Tipe transaksi tidak valid.'

                ]);

            }



            if ($amount <= 0)

            {

                throw ValidationException::withMessages([

                    'amount' => 'Nominal transaksi harus lebih dari 0.'

                ]);

            }



            $destinationWallet = null;



            if ($type === 'wallet_transfer')

            {

                $destinationWalletId = (int) (

                    $data['destination_wallet_id'] ?? 0

                );



                if ($destinationWalletId <= 0)

                {

                    throw ValidationException::withMessages([

                        'destination_wallet_id' =>

                            'Wallet tujuan harus ditentukan.'

                    ]);

                }

$destinationWallet = $wallets->get($destinationWalletId);



                if (!$destinationWallet || !$destinationWallet->status)

                {

                    throw ValidationException::withMessages([

                        'destination_wallet_id' =>

                            'Wallet tujuan tidak valid atau sudah tidak aktif.'

                    ]);

                }

            }



            $category = Category::where('id', $categoryId)

                ->where('family_id', $familyId)

                ->where('type', $type)

                ->first();



            if (!$category)

            {

                throw ValidationException::withMessages([

                    'category_id' =>

                        'Kategori tidak valid atau tidak sesuai dengan jenis transaksi.'

                ]);

            }

$ownerUserIds = $this->collectAllocationUserIds(

                $oldAllocations->toArray(),

                $allocations

            );



            $ownerWalletIds = $walletIds;



            $this->lockWalletOwners(

                $ownerWalletIds,

                $ownerUserIds

            );



            if ($type === 'wallet_transfer')

            {

                $this->validateWalletTransfer(

                    $data,

                    $familyId,

                    $amount,

                    $wallet,

                    $destinationWallet,

                    $allocations,

                    $transaction->id

                );

            }

            else

            {

                $this->validateAllocations(

                    $allocations,

                    $familyId,

                    $amount,

                    $type,

                    $wallet,

                    $transaction->id

                );

            }



            if (!empty($debt))

            {

                $this->validateDebtData(
                    $debt,
                    $familyId,
                    $type,
                    $allocations
                );

            }



            $this->validateProjectedTransactionBalances(

                $transaction,

                $type,

                $amount,

                $allocations,

                $wallet,

                $destinationWallet

            );



            $transaction->wallet_id = $wallet->id;

            $transaction->destination_wallet_id = $destinationWallet

                ? $destinationWallet->id

                : null;

            $transaction->category_id = $category->id;

            $transaction->type = $type;

            $transaction->amount = $amount;

            $transaction->date = $data['date'];

            $transaction->notes = $data['notes'] ?? '';

            $transaction->is_hutang = !empty($debt);

            $transaction->debitur = !empty($debt['debitur'])

                ? (int) $debt['debitur']

                : null;

            $transaction->save();



            TransactionAllocation::where(

                'transaction_id',

                $transaction->id

            )->delete();



            Debt::where(

                'transaction_id',

                $transaction->id

            )->delete();



            if ($type === 'income')

            {

                $this->ensureIncomeOwners(

                    $wallet,

                    $allocations

                );

            }



            $this->createAllocations(

                $transaction,

                $allocations

            );



            if ($type === 'ownership_transfer')

            {

                $this->ensureOwnershipTransferOwner(

                    $wallet,

                    $allocations

                );

            }



            if ($type === 'wallet_transfer')

            {

                $this->ensureWalletTransferDestinationOwner(

                    $destinationWallet,

                    $allocations

                );

            }



            if (!empty($debt))

            {

                $this->createDebt(

                    $transaction,

                    $debt,

                    $familyId

                );

            }



            return $transaction->fresh();

        });

    }



    public function delete($id, User $user)

    {

        return DB::transaction(function () use ($id, $user) {



            $familyId = (int) $user->family_id;



            $transaction = Transaction::where('id', $id)

                ->where('family_id', $familyId)

                ->lockForUpdate()

                ->first();



            if (!$transaction)

            {

                throw ValidationException::withMessages([

                    'transaction' => 'Transaksi tidak ditemukan.'

                ]);

            }



            
            // Payment transactions must only be managed through the debt-payment flow.
            if (DebtPayment::where('transaction_id', $transaction->id)->exists())
            {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi pembayaran hutang/piutang tidak dapat dihapus dari menu transaksi biasa.'
                ]);
            }

            // Preserve the original debt and its payment history.
            $debtRecord = Debt::where('transaction_id', $transaction->id)
                ->lockForUpdate()
                ->first();

            if ($debtRecord && DebtPayment::where('debt_id', $debtRecord->id)->exists())
            {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi hutang/piutang yang sudah memiliki riwayat pembayaran tidak dapat dihapus.'
                ]);
            }
$allocations = TransactionAllocation::where(

                'transaction_id',

                $transaction->id

            )->get();



            $walletIds = [

                (int) $transaction->wallet_id

            ];



            if ($transaction->destination_wallet_id)

            {

                $walletIds[] = (int) $transaction->destination_wallet_id;

            }



            $wallets = $this->lockWallets(

                $familyId,

                $walletIds

            );



            $userIds = $this->collectAllocationUserIds(

                $allocations->toArray()

            );



            $this->lockWalletOwners(

                $walletIds,

                $userIds

            );



            $this->validateBalancesAfterRemovingTransaction(

                $transaction,

                $allocations,

                $wallets

            );



            Debt::where(

                'transaction_id',

                $transaction->id

            )->delete();



            TransactionAllocation::where(

                'transaction_id',

                $transaction->id

            )->delete();



            $transaction->delete();



            return true;

        });

    }



    private function lockWallets($familyId, array $walletIds)

    {

        $walletIds = array_values(array_unique(array_filter(

            array_map('intval', $walletIds),

            function ($id) {

                return $id > 0;

            }

        )));



        if (empty($walletIds))

        {

            return collect();

        }



        return Wallet::where('family_id', $familyId)

            ->whereIn('id', $walletIds)

            ->orderBy('id')

            ->lockForUpdate()

            ->get()

            ->keyBy('id');

    }



    private function lockWalletOwners(array $walletIds, array $userIds)

    {

        $walletIds = array_values(array_unique(array_filter(

            array_map('intval', $walletIds),

            function ($id) {

                return $id > 0;

            }

        )));



        $userIds = array_values(array_unique(array_filter(

            array_map('intval', $userIds),

            function ($id) {

                return $id > 0;

            }

        )));



        if (empty($walletIds) || empty($userIds))

        {

            return;

        }



        WalletOwner::whereIn('wallet_id', $walletIds)

            ->whereIn('user_id', $userIds)

            ->orderBy('wallet_id')

            ->orderBy('user_id')

            ->lockForUpdate()

            ->get();

    }



    private function collectAllocationUserIds(

        array $oldAllocations,

        array $newAllocations = []

    )

    {

        $userIds = [];



        foreach (array_merge(

            $oldAllocations,

            $newAllocations

        ) as $allocation)

        {

            $userId = (int) ($allocation['user_id'] ?? 0);



            if ($userId > 0)

            {

                $userIds[] = $userId;

            }

        }



        return array_values(array_unique($userIds));

    }



    private function validateProjectedTransactionBalances(

        Transaction $oldTransaction,

        $newType,

        $newAmount,

        $newAllocations,

        Wallet $newWallet,

        $newDestinationWallet

    )

    {

        $walletIds = [

            (int) $oldTransaction->wallet_id,

            (int) $newWallet->id

        ];



        if ($oldTransaction->destination_wallet_id)

        {

            $walletIds[] = (int) $oldTransaction->destination_wallet_id;

        }



        if ($newDestinationWallet)

        {

            $walletIds[] = (int) $newDestinationWallet->id;

        }



        $walletIds = array_values(array_unique($walletIds));



        foreach ($walletIds as $walletId)

        {

            $wallet = $newWallet->id == $walletId

                ? $newWallet

                : ($newDestinationWallet &&

                    $newDestinationWallet->id == $walletId

                    ? $newDestinationWallet

                    : Wallet::find($walletId));



            if (!$wallet)

            {

                continue;

            }



            $baseBalance = $this->getWalletBalance(

                $wallet,

                $oldTransaction->id

            );



            $effect = 0;



            if ($newType === 'income'

                && (int) $newWallet->id === $walletId)

            {

                $effect += (int) $newAmount;

            }



            if ($newType === 'expense'

                && (int) $newWallet->id === $walletId)

            {

                $effect -= (int) $newAmount;

            }



            if ($newType === 'wallet_transfer')

            {

                if ((int) $newWallet->id === $walletId)

                {

                    $effect -= (int) $newAmount;

                }



                if ($newDestinationWallet

                    && (int) $newDestinationWallet->id === $walletId)

                {

                    $effect += (int) $newAmount;

                }

            }



            $projectedBalance = $baseBalance + $effect;



            if ($projectedBalance < 0)

            {

                throw ValidationException::withMessages([

                    'amount' =>

                        'Saldo wallet tidak mencukupi setelah perubahan transaksi. ' .

                        'Saldo wallet akan menjadi negatif.'

                ]);

            }

        }



        $ownerEffects = [];



        foreach ($newAllocations as $allocation)

        {

            $userId = (int) ($allocation['user_id'] ?? 0);

            $amount = (int) ($allocation['amount'] ?? 0);

            $direction = $allocation['direction'] ?? null;



            if ($userId <= 0 || $amount <= 0)

            {

                continue;

            }



            if ($newType === 'wallet_transfer')

            {

                $walletId = $direction === 'credit'

                    ? (int) $newDestinationWallet->id

                    : (int) $newWallet->id;

            }

            else

            {

                $walletId = (int) $newWallet->id;

            }



            if (!isset($ownerEffects[$walletId]))

            {

                $ownerEffects[$walletId] = [];

            }



            if (!isset($ownerEffects[$walletId][$userId]))

            {

                $ownerEffects[$walletId][$userId] = 0;

            }



            if ($direction === 'credit')

            {

                $ownerEffects[$walletId][$userId] += $amount;

            }

            else

            {

                $ownerEffects[$walletId][$userId] -= $amount;

            }

        }



        $oldAllocationPairs = [];



        foreach ($oldTransaction->allocations as $allocation)

        {

            $oldAllocationPairs[] = [

                'wallet_id' => $oldTransaction->type === 'wallet_transfer'

                    && $allocation->direction === 'credit'

                    ? (int) $oldTransaction->destination_wallet_id

                    : (int) $oldTransaction->wallet_id,

                'user_id' => (int) $allocation->user_id

            ];

        }



        $checkPairs = [];



        foreach ($oldAllocationPairs as $pair)

        {

            $checkPairs[] = $pair;

        }



        foreach ($ownerEffects as $walletId => $users)

        {

            foreach ($users as $userId => $effect)

            {

                $checkPairs[] = [

                    'wallet_id' => (int) $walletId,

                    'user_id' => (int) $userId

                ];

            }

        }



        $seen = [];



        foreach ($checkPairs as $pair)

        {

            $walletId = (int) $pair['wallet_id'];

            $userId = (int) $pair['user_id'];

            $key = $walletId . ':' . $userId;



            if (isset($seen[$key]))

            {

                continue;

            }



            $seen[$key] = true;



            $baseBalance = $this->getOwnerBalance(

                $walletId,

                $userId,

                $oldTransaction->id

            );



            $effect = $ownerEffects[$walletId][$userId] ?? 0;

            $projectedBalance = $baseBalance + $effect;



            if ($projectedBalance < 0)

            {

                $owner = WalletOwner::where('wallet_id', $walletId)

                    ->where('user_id', $userId)

                    ->first();



                $userName = $owner && $owner->user

                    ? $owner->user->nama

                    : 'pemilik dana';



                throw ValidationException::withMessages([

                    'allocations' =>

                        'Saldo ' . $userName .

                        ' pada wallet tersebut akan menjadi negatif.'

                ]);

            }

        }

    }



    private function validateBalancesAfterRemovingTransaction(

        Transaction $transaction,

        $allocations,

        $wallets

    )

    {

        $type = $transaction->type;

        $amount = (int) $transaction->amount;



        /*

         \* Prinsip validasi hapus:

         \*

         \* saldo_setelah_hapus = saldo_sekarang - efek_transaksi

         \*

         \* saldo_sekarang sudah termasuk saldo_awal.

         \* Jadi transaksi yang dihapus tidak dihitung ulang dengan cara

         \* mengeluarkannya dari ledger. Efek transaksi cukup dibalik satu kali.

         */

        $walletEffects = [];



        if ($type === 'income')

        {

            $walletEffects[(int) $transaction->wallet_id] = $amount;

        }

        elseif ($type === 'expense')

        {

            $walletEffects[(int) $transaction->wallet_id] = -$amount;

        }

        elseif ($type === 'wallet_transfer')

        {

            $sourceWalletId = (int) $transaction->wallet_id;
            $destinationWalletId = (int) $transaction->destination_wallet_id;

            $walletEffects[$sourceWalletId] =
                ($walletEffects[$sourceWalletId] ?? 0) - $amount;

            $walletEffects[$destinationWalletId] =
                ($walletEffects[$destinationWalletId] ?? 0) + $amount;

        }



        foreach ($walletEffects as $walletId => $effect)

        {

            $wallet = $wallets->firstWhere('id', (int) $walletId);



            if (!$wallet)

            {

                continue;

            }



            $currentBalance = $this->getWalletBalance($wallet);

            $balanceAfterDelete = $currentBalance - $effect;



            if ($balanceAfterDelete < 0)

            {

                throw ValidationException::withMessages([

                    'transaction' =>

                        'Transaksi tidak dapat dihapus karena saldo wallet ' .

                        $wallet->nama .

                        ' akan menjadi negatif.'

                ]);

            }

        }



        /*

         \* Untuk pemilik dana, efek transaksi dihitung berdasarkan allocation.

         \* Jika satu transaksi memiliki beberapa allocation, semuanya merupakan

         \* bagian dari satu nilai transaksi dan tidak boleh dianggap sebagai

         \* transaksi terpisah. Karena itu efek setiap kombinasi wallet + user

         \* dijumlahkan terlebih dahulu, lalu dibalik tepat satu kali.

         */

        $ownerEffects = [];



        foreach ($allocations as $allocation)

        {

            $walletId = $type === 'wallet_transfer'

                && $allocation->direction === 'credit'

                ? (int) $transaction->destination_wallet_id

                : (int) $transaction->wallet_id;



            $userId = (int) $allocation->user_id;

            $key = $walletId . ':' . $userId;



            if (!isset($ownerEffects[$key]))

            {

                $ownerEffects[$key] = [

                    'wallet_id' => $walletId,

                    'user_id' => $userId,

                    'effect' => 0

                ];

            }



            $allocationAmount = (int) $allocation->amount;



            if ($allocation->direction === 'credit')

            {

                $ownerEffects[$key]['effect'] += $allocationAmount;

            }

            else

            {

                $ownerEffects[$key]['effect'] -= $allocationAmount;

            }

        }



        foreach ($ownerEffects as $ownerEffect)

        {

            $walletId = (int) $ownerEffect['wallet_id'];

            $userId = (int) $ownerEffect['user_id'];

            $effect = (int) $ownerEffect['effect'];



            if ($effect === 0)

            {

                continue;

            }



            $currentBalance = $this->getOwnerBalance(

                $walletId,

                $userId

            );



            $balanceAfterDelete = $currentBalance - $effect;



            if ($balanceAfterDelete < 0)

            {

                $owner = WalletOwner::where('wallet_id', $walletId)

                    ->where('user_id', $userId)

                    ->first();



                $userName = $owner && $owner->user

                    ? $owner->user->nama

                    : 'pemilik dana';



                throw ValidationException::withMessages([

                    'transaction' =>

                        'Transaksi tidak dapat dihapus karena saldo ' .

                        $userName .

                        ' pada wallet tersebut akan menjadi negatif.'

                ]);

            }

        }

    }



    private function validateWalletTransfer(

        array $data,

        $familyId,

        $amount,

        Wallet $wallet,

        Wallet $destinationWallet,

        $allocations,

        $excludeTransactionId = null

    )

    {

        if (!$destinationWallet)

        {

            throw ValidationException::withMessages([

                'destination_wallet_id' =>

                    'Wallet tujuan harus ditentukan.'

            ]);

        }



        if (empty($allocations))

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Pemilik dana sumber dan tujuan harus ditentukan.'

            ]);

        }



        $debitAllocations = [];

        $creditAllocations = [];



        foreach ($allocations as $allocation)

        {

            $userId = (int) ($allocation['user_id'] ?? 0);

            $allocationAmount = (int) ($allocation['amount'] ?? 0);

            $direction = $allocation['direction'] ?? null;



            if ($userId <= 0)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pemilik dana tidak valid.'

                ]);

            }



            if ($allocationAmount <= 0)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Nominal alokasi harus lebih dari 0.'

                ]);

            }



            if (!in_array($direction, ['debit', 'credit']))

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Arah alokasi dana tidak valid.'

                ]);

            }



            if ($direction === 'debit')

            {

                $debitAllocations[] = [

                    'user_id' => $userId,

                    'amount' => $allocationAmount,

                    'notes' => $allocation['notes'] ?? null

                ];

            }



            if ($direction === 'credit')

            {

                $creditAllocations[] = [

                    'user_id' => $userId,

                    'amount' => $allocationAmount,

                    'notes' => $allocation['notes'] ?? null

                ];

            }

        }



        if (count($debitAllocations) !== 1)

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Transfer harus memiliki tepat satu pemilik dana sumber.'

            ]);

        }



        if (count($creditAllocations) !== 1)

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Transfer harus memiliki tepat satu pemilik dana tujuan.'

            ]);

        }



        $sourceOwnerData = $debitAllocations[0];

        $destinationOwnerData = $creditAllocations[0];



        if ($sourceOwnerData['amount'] !== $amount)

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Nominal pemilik sumber harus sama dengan nominal transfer.'

            ]);

        }



        if ($destinationOwnerData['amount'] !== $amount)

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Nominal pemilik tujuan harus sama dengan nominal transfer.'

            ]);

        }



        $sourceUserId = $sourceOwnerData['user_id'];

        $destinationUserId = $destinationOwnerData['user_id'];



        /*

         \* Source owner wajib sudah menjadi pemilik wallet sumber.

         \*

         \* Destination owner TIDAK wajib sudah terdaftar.

         \* Jika belum ada, akan dibuat otomatis setelah transaksi berhasil.

         \*

         \* Ini penting untuk:

         \* - transfer Umi -> Abi

         \* - BCA Umi -> Cash Abi

         \* - BCA Umi -> Cash Umi

         */

        $users = User::where('family_id', (string) $familyId)

            ->whereIn('id', [

                $sourceUserId,

                $destinationUserId

            ])

            ->get();



        if ($users->count() !== count(array_unique([

            $sourceUserId,

            $destinationUserId

        ])))

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Pemilik sumber atau tujuan bukan anggota keluarga.'

            ]);

        }



        $sourceOwner = WalletOwner::where('wallet_id', $wallet->id)

            ->where('user_id', $sourceUserId)

            ->lockForUpdate()

            ->first();



        if (!$sourceOwner)

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Pemilik sumber belum terdaftar pada wallet sumber.'

            ]);

        }



        /*

         \* Destination owner boleh belum ada.

         \*

         \* Jangan memaksa destination owner sudah terdaftar,

         \* karena transaksi inilah yang dapat membuatnya menjadi

         \* pemilik wallet tujuan.

         */



        $walletSaldo = $this->getWalletBalance(

            $wallet,

            $excludeTransactionId

        );



        if ($amount > $walletSaldo)

        {

            throw ValidationException::withMessages([

                'amount' =>

                    'Saldo wallet sumber tidak mencukupi. Saldo tersedia Rp ' .

                    number_format($walletSaldo, 0, ',', '.') .

                    '.'

            ]);

        }



        $sourceOwnerSaldo = $this->getOwnerBalance(

            $wallet->id,

            $sourceUserId,

            $excludeTransactionId

        );



        if ($amount > $sourceOwnerSaldo)

        {

            $sourceUser = $users->firstWhere('id', $sourceUserId);



            throw ValidationException::withMessages([

                'allocations' =>

                    'Saldo ' .

                    ($sourceUser->nama ?? 'pemilik dana') .

                    ' pada wallet sumber tidak mencukupi. Saldo tersedia Rp ' .

                    number_format($sourceOwnerSaldo, 0, ',', '.') .

                    '.'

            ]);

        }

    }



    private function getWalletBalance(

        Wallet $wallet,

        $excludeTransactionId = null

    )

    {

        $income = Transaction::where('wallet_id', $wallet->id)

            ->whereIn('type', [

                'income',

                'pemasukan'

            ])

            ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                $query->where('id', '!=', $excludeTransactionId);

            })

            ->sum('amount');



        $expense = Transaction::where('wallet_id', $wallet->id)

            ->whereIn('type', [

                'expense',

                'pengeluaran',

                'outcome'

            ])

            ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                $query->where('id', '!=', $excludeTransactionId);

            })

            ->sum('amount');



        $transferOut = Transaction::where('wallet_id', $wallet->id)

            ->where('type', 'wallet_transfer')

            ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                $query->where('id', '!=', $excludeTransactionId);

            })

            ->sum('amount');



        $transferIn = Transaction::where(

            'destination_wallet_id',

            $wallet->id

        )

            ->where('type', 'wallet_transfer')

            ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                $query->where('id', '!=', $excludeTransactionId);

            })

            ->sum('amount');



        return (int) $wallet->saldo_awal

            + (int) $income

            - (int) $expense

            - (int) $transferOut

            + (int) $transferIn;

    }



    private function getOwnerBalance(

        $walletId,

        $userId,

        $excludeTransactionId = null

    )

    {

        $owner = WalletOwner::where('wallet_id', $walletId)

            ->where('user_id', $userId)

            ->first();



        if (!$owner)

        {

            return 0;

        }



        $saldoAwal = (int) $owner->saldo_awal;



        /*

         \* CREDIT pada wallet yang sedang dihitung:

         \*

         \* income:

         \*   wallet_id = walletId

         \*

         \* ownership_transfer:

         \*   wallet_id = walletId

         \*

         \* wallet_transfer masuk:

         \*   destination_wallet_id = walletId

         */

        $incomeCredit = TransactionAllocation::where('user_id', $userId)

            ->where('direction', 'credit')

            ->whereHas('transaction', function ($query) use (

                $walletId,

                $excludeTransactionId

            ) {

                $query->where('wallet_id', $walletId)

                    ->whereIn('type', [

                        'income',

                        'pemasukan',

                        'ownership_transfer'

                    ])

                    ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                        $query->where('id', '!=', $excludeTransactionId);

                    });

            })

            ->sum('amount');



        $transferInCredit = TransactionAllocation::where('user_id', $userId)

            ->where('direction', 'credit')

            ->whereHas('transaction', function ($query) use (

                $walletId,

                $excludeTransactionId

            ) {

                $query->where('destination_wallet_id', $walletId)

                    ->where('type', 'wallet_transfer')

                    ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                        $query->where('id', '!=', $excludeTransactionId);

                    });

            })

            ->sum('amount');



        /*

         \* DEBIT pada wallet yang sedang dihitung:

         \*

         \* expense:

         \*   uang keluar dari wallet

         \*

         \* ownership_transfer:

         \*   kepemilikan berpindah

         \*

         \* wallet_transfer:

         \*   uang keluar menuju wallet lain

         */

        $debit = TransactionAllocation::where('user_id', $userId)

            ->where('direction', 'debit')

            ->whereHas('transaction', function ($query) use (

                $walletId,

                $excludeTransactionId

            ) {

                $query->where('wallet_id', $walletId)

                    ->whereIn('type', [

                        'expense',

                        'pengeluaran',

                        'outcome',

                        'ownership_transfer',

                        'wallet_transfer'

                    ])

                    ->when($excludeTransactionId !== null, function ($query) use ($excludeTransactionId) {

                        $query->where('id', '!=', $excludeTransactionId);

                    });

            })

            ->sum('amount');



        return (int) $saldoAwal

            + (int) $incomeCredit

            + (int) $transferInCredit

            - (int) $debit;

    }



    private function validateAllocations(

        $allocations,

        $familyId,

        $amount,

        $type,

        Wallet $wallet,

        $excludeTransactionId = null

    )

    {

        if (empty($allocations))

        {

            throw ValidationException::withMessages([

                'allocations' => 'Pemilik dana harus ditentukan.'

            ]);

        }



        $userIds = [];

        $debitTotal = 0;

        $creditTotal = 0;



        foreach ($allocations as $allocation)

        {

            $userId = (int) ($allocation['user_id'] ?? 0);

            $allocationAmount = (int) ($allocation['amount'] ?? 0);

            $direction = $allocation['direction'] ?? null;



            if ($userId <= 0)

            {

                throw ValidationException::withMessages([

                    'allocations' => 'Pemilik dana tidak valid.'

                ]);

            }



            if ($allocationAmount <= 0)

            {

                throw ValidationException::withMessages([

                    'allocations' => 'Nominal alokasi harus lebih dari 0.'

                ]);

            }



            if (!in_array($direction, ['debit', 'credit']))

            {

                throw ValidationException::withMessages([

                    'allocations' => 'Arah alokasi dana tidak valid.'

                ]);

            }



            $userIds[] = $userId;



            if ($direction === 'debit')

            {

                $debitTotal += $allocationAmount;

            }



            if ($direction === 'credit')

            {

                $creditTotal += $allocationAmount;

            }

        }



        $uniqueUserIds = array_unique($userIds);



        $validUserIds = User::where('family_id', (string) $familyId)

            ->whereIn('id', $uniqueUserIds)

            ->pluck('id')

            ->map(function ($id) {

                return (int) $id;

            })

            ->toArray();



        $invalidUserIds = array_diff(

            $uniqueUserIds,

            $validUserIds

        );



        if (!empty($invalidUserIds))

        {

            throw ValidationException::withMessages([

                'allocations' =>

                    'Terdapat pemilik dana yang bukan anggota keluarga.'

            ]);

        }



        /*

         * Pemasukan adalah momen ketika anggota keluarga dapat pertama

         * kali memperoleh dana di wallet tersebut. Karena itu user yang

         * menerima pemasukan tidak wajib sudah menjadi wallet owner.

         * Owner akan dibuat otomatis dengan saldo awal 0 sebelum

         * allocation pemasukan disimpan.

         *

         * Untuk expense, user sumber tetap wajib sudah memiliki

         * kepemilikan dana di wallet sumber.

         * Ownership transfer memiliki aturan sendiri di bawah.

         */

        if ($type === 'expense')

        {

            $walletOwnerIds = WalletOwner::where('wallet_id', $wallet->id)

                ->whereIn('user_id', $uniqueUserIds)

                ->pluck('user_id')

                ->map(function ($id) {

                    return (int) $id;

                })

                ->toArray();



            $nonOwnerIds = array_diff(

                $uniqueUserIds,

                $walletOwnerIds

            );



            if (!empty($nonOwnerIds))

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pemilik dana belum terdaftar sebagai pemilik wallet.'

                ]);

            }

        }



        if ($type === 'income')

        {

            if ($creditTotal !== $amount || $debitTotal !== 0)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pemasukan harus seluruhnya menjadi penambahan saldo pemilik.'

                ]);

            }



            return;

        }



        if ($type === 'expense')

        {

            if ($debitTotal !== $amount || $creditTotal !== 0)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pengeluaran harus seluruhnya berasal dari pemilik dana.'

                ]);

            }



            foreach ($allocations as $allocation)

            {

                if ($allocation['direction'] !== 'debit')

                {

                    continue;

                }



                $owner = WalletOwner::where('wallet_id', $wallet->id)

                    ->where('user_id', (int) $allocation['user_id'])

                    ->lockForUpdate()

                    ->first();



                if (!$owner)

                {

                    $owner = WalletOwner::create([

                        'wallet_id' => $wallet->id,

                        'user_id' => (int) $allocation['user_id'],

                        'saldo_awal' => 0,

                        'status' => true

                    ]);

                }



                $saldoOwner = $this->getOwnerBalance(

                    $wallet->id,

                    (int) $allocation['user_id'],

                    $excludeTransactionId

                );



                $debitAmount = (int) $allocation['amount'];



                if ($debitAmount > $saldoOwner)

                {

                    throw ValidationException::withMessages([

                        'allocations' =>

                            'Saldo ' .

                            ($owner->user->nama ?? 'pemilik dana') .

                            ' tidak mencukupi. Saldo tersedia Rp ' .

                            number_format($saldoOwner, 0, ',', '.') .

                            '.'

                    ]);

                }

            }



            return;

        }



        if ($type === 'ownership_transfer')

        {

            if ($debitTotal !== $amount || $creditTotal !== $amount)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Perubahan kepemilikan harus memiliki debit dan credit dengan nominal yang sama.'

                ]);

            }



            $debitUsers = [];

            $creditUsers = [];



            foreach ($allocations as $allocation)

            {

                if ($allocation['direction'] === 'debit')

                {

                    $debitUsers[] = (int) $allocation['user_id'];

                }



                if ($allocation['direction'] === 'credit')

                {

                    $creditUsers[] = (int) $allocation['user_id'];

                }

            }



            if (empty($debitUsers) || empty($creditUsers))

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Perubahan kepemilikan harus memiliki pemilik asal dan pemilik tujuan.'

                ]);

            }



            if (count($debitUsers) !== 1)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Perubahan kepemilikan harus memiliki tepat satu pemilik asal.'

                ]);

            }



            if (count($creditUsers) !== 1)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Perubahan kepemilikan harus memiliki tepat satu pemilik tujuan.'

                ]);

            }



            if ($debitUsers[0] === $creditUsers[0])

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pemilik asal dan pemilik tujuan tidak boleh sama.'

                ]);

            }



            /*

             \* Hanya pemilik asal yang wajib sudah terdaftar.

             \* Pemilik tujuan akan dibuat otomatis.

             */

            $sourceOwner = WalletOwner::where('wallet_id', $wallet->id)

                ->where('user_id', $debitUsers[0])

                ->lockForUpdate()

                ->first();



            if (!$sourceOwner)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Pemilik asal tidak terdaftar pada wallet.'

                ]);

            }



            $saldoOwner = $this->getOwnerBalance(

                $wallet->id,

                $debitUsers[0],

                $excludeTransactionId

            );



            if ($amount > $saldoOwner)

            {

                throw ValidationException::withMessages([

                    'allocations' =>

                        'Saldo pemilik asal tidak mencukupi. Saldo tersedia Rp ' .

                        number_format($saldoOwner, 0, ',', '.') .

                        '.'

                ]);

            }

        }

    }



    private function ensureIncomeOwners(

        Wallet $wallet,

        $allocations

    )

    {

        foreach ($allocations as $allocation)

        {

            if (($allocation['direction'] ?? null) !== 'credit')

            {

                continue;

            }



            $userId = (int) ($allocation['user_id'] ?? 0);



            if ($userId <= 0)

            {

                continue;

            }



            $owner = WalletOwner::where('wallet_id', $wallet->id)

                ->where('user_id', $userId)

                ->lockForUpdate()

                ->first();



            if (!$owner)

            {

                WalletOwner::create([

                    'wallet_id' => $wallet->id,

                    'user_id' => $userId,

                    'saldo_awal' => 0,

                    'status' => true

                ]);

            }

            elseif (!$owner->status)

            {

                $owner->status = true;

                $owner->save();

            }

        }

    }



    private function ensureOwnershipTransferOwner(

        Wallet $wallet,

        $allocations

    )

    {

        foreach ($allocations as $allocation)

        {

            if (($allocation['direction'] ?? null) !== 'credit')

            {

                continue;

            }



            $userId = (int) $allocation['user_id'];



            $owner = WalletOwner::where('wallet_id', $wallet->id)

                ->where('user_id', $userId)

                ->lockForUpdate()

                ->first();



            if (!$owner)

            {

                WalletOwner::create([

                    'wallet_id' => $wallet->id,

                    'user_id' => $userId,

                    'saldo_awal' => 0,

                    'status' => true

                ]);

            }

            else

            {

                if (!$owner->status)

                {

                    $owner->status = true;

                    $owner->save();

                }

            }

        }

    }



    private function ensureWalletTransferDestinationOwner(

        Wallet $destinationWallet,

        $allocations

    )

    {

        foreach ($allocations as $allocation)

        {

            if (($allocation['direction'] ?? null) !== 'credit')

            {

                continue;

            }



            $userId = (int) $allocation['user_id'];



            $owner = WalletOwner::where(

                'wallet_id',

                $destinationWallet->id

            )

                ->where('user_id', $userId)

                ->lockForUpdate()

                ->first();



            if (!$owner)

            {

                WalletOwner::create([

                    'wallet_id' => $destinationWallet->id,

                    'user_id' => $userId,

                    'saldo_awal' => 0,

                    'status' => true

                ]);

            }

            else

            {

                if (!$owner->status)

                {

                    $owner->status = true;

                    $owner->save();

                }

            }

        }

    }



    private function createAllocations(

        Transaction $transaction,

        $allocations

    )

    {

        foreach ($allocations as $allocation)

        {

            TransactionAllocation::create([

                'transaction_id' => $transaction->id,

                'user_id' => (int) $allocation['user_id'],

                'direction' => $allocation['direction'],

                'amount' => (int) $allocation['amount'],

                'notes' => $allocation['notes'] ?? null

            ]);

        }

    }




    private function validateDebtData(
        $debtData,
        $familyId,
        $type,
        array $allocations = []
    )
    {
        foreach (['debitur', 'kreditur', 'pihak_user_id'] as $field)
        {
            if (isset($debtData[$field]) && !is_scalar($debtData[$field]))
            {
                throw ValidationException::withMessages([
                    'debt' => 'Identitas pihak hutang/piutang tidak valid.'
                ]);
            }
        }

        $pihakNamaValue = $debtData['pihak_nama'] ?? '';

        if (!is_string($pihakNamaValue))
        {
            throw ValidationException::withMessages([
                'debt.pihak_nama' => 'Nama pihak luar tidak valid.'
            ]);
        }

        $arah = $debtData['arah'] ?? null;
        $debitur = !empty($debtData['debitur'])
            ? (int) $debtData['debitur']
            : null;
        $kreditur = !empty($debtData['kreditur'])
            ? (int) $debtData['kreditur']
            : null;
        $pihakNama = trim($pihakNamaValue);
        $pihakUserId = !empty($debtData['pihak_user_id'])
            ? (int) $debtData['pihak_user_id']
            : null;

        $deskripsi = $debtData['deskripsi'] ?? null;
        if ($deskripsi !== null && (!is_string($deskripsi) || mb_strlen($deskripsi) > 255))
        {
            throw ValidationException::withMessages([
                'debt.deskripsi' => 'Keterangan hutang/piutang maksimal 255 karakter.'
            ]);
        }

        $dueDate = $debtData['due_date'] ?? null;
        if ($dueDate !== null && $dueDate !== '')
        {
            $dateParts = is_string($dueDate)
                ? explode('-', $dueDate)
                : [];

            if (
                count($dateParts) !== 3
                || !preg_match('/^\d{4}$/', $dateParts[0])
                || !preg_match('/^\d{2}$/', $dateParts[1])
                || !preg_match('/^\d{2}$/', $dateParts[2])
                || !checkdate((int) $dateParts[1], (int) $dateParts[2], (int) $dateParts[0])
            )
            {
                throw ValidationException::withMessages([
                    'debt.due_date' => 'Tanggal jatuh tempo harus menggunakan tanggal yang valid.'
                ]);
            }
        }

        if (!in_array($arah, ['hutang', 'piutang'], true))
        {
            throw ValidationException::withMessages([
                'debt.arah' => 'Jenis hutang/piutang tidak valid.'
            ]);
        }

        if (!in_array($type, [
            'income',
            'expense',
            'wallet_transfer',
            'ownership_transfer'
        ], true))
        {
            throw ValidationException::withMessages([
                'debt' => 'Jenis transaksi ini tidak mendukung hutang/piutang.'
            ]);
        }

        $familyUserIds = array_values(array_unique(array_filter([
            $debitur,
            $kreditur
        ])));

        if (count($familyUserIds) === 2)
        {
            $validCount = User::where('family_id', (string) $familyId)
                ->whereIn('id', $familyUserIds)
                ->count();

            if ($validCount !== 2)
            {
                throw ValidationException::withMessages([
                    'debt' => 'Debitur atau kreditur bukan anggota keluarga yang valid.'
                ]);
            }

            if ($debitur === $kreditur)
            {
                throw ValidationException::withMessages([
                    'debt' => 'Debitur dan kreditur tidak boleh merupakan orang yang sama.'
                ]);
            }

            $debitByUser = [];
            $creditByUser = [];
            $debitTotal = 0;
            $creditTotal = 0;

            foreach ($allocations as $allocation)
            {
                $userId = (int) ($allocation['user_id'] ?? 0);
                $amount = (int) ($allocation['amount'] ?? 0);
                $direction = $allocation['direction'] ?? null;

                if ($direction === 'debit')
                {
                    $debitByUser[$userId] = ($debitByUser[$userId] ?? 0) + $amount;
                    $debitTotal += $amount;
                }
                elseif ($direction === 'credit')
                {
                    $creditByUser[$userId] = ($creditByUser[$userId] ?? 0) + $amount;
                    $creditTotal += $amount;
                }
            }

            if ($type === 'income')
            {
                if ($arah !== 'hutang' || ($creditByUser[$debitur] ?? 0) !== $creditTotal)
                {
                    throw ValidationException::withMessages([
                        'debt' =>
                            'Untuk pemasukan berupa pinjaman, debitur harus menjadi penerima seluruh alokasi dan arah harus Hutang.'
                    ]);
                }

                return;
            }

            if ($type === 'expense')
            {
                if ($arah !== 'piutang' || ($debitByUser[$kreditur] ?? 0) !== $debitTotal)
                {
                    throw ValidationException::withMessages([
                        'debt' =>
                            'Untuk pengeluaran berupa pinjaman, kreditur harus menjadi sumber seluruh alokasi dan arah harus Piutang.'
                    ]);
                }

                return;
            }

            // For wallet transfers and same-wallet ownership changes:
            // source owner lends; destination/new owner borrows.
            $debitUserIds = array_keys($debitByUser);
            $creditUserIds = array_keys($creditByUser);

            if (
                $arah !== 'hutang'
                || count($debitByUser) !== 1
                || count($creditByUser) !== 1
                || (int) ($debitUserIds[0] ?? 0) !== $kreditur
                || (int) ($creditUserIds[0] ?? 0) !== $debitur
                || $debitTotal <= 0
                || $debitTotal !== $creditTotal
            )
            {
                throw ValidationException::withMessages([
                    'debt' =>
                        'Pada perpindahan dana dengan hutang, pemilik sumber harus menjadi kreditur dan pemilik tujuan menjadi debitur.'
                ]);
            }

            return;
        }

        // External party: exactly one side is a family member.
        if (($debitur && $kreditur) || (!$debitur && !$kreditur))
        {
            throw ValidationException::withMessages([
                'debt' => 'Tentukan satu anggota keluarga dan satu pihak luar.'
            ]);
        }

        if ($type === 'wallet_transfer' || $type === 'ownership_transfer')
        {
            throw ValidationException::withMessages([
                'debt' =>
                    'Untuk hutang/piutang dengan pihak luar, gunakan pemasukan (pinjaman diterima) atau pengeluaran (pinjaman diberikan).'
            ]);
        }

        $familyPartyId = $debitur ?: $kreditur;
        $familyPartyValid = User::where('family_id', (string) $familyId)
            ->where('id', $familyPartyId)
            ->exists();

        if (!$familyPartyValid)
        {
            throw ValidationException::withMessages([
                'debt' => 'Pihak keluarga bukan anggota keluarga yang valid.'
            ]);
        }

        if ($pihakNama === '' && !$pihakUserId)
        {
            throw ValidationException::withMessages([
                'debt.pihak_nama' => 'Nama pihak luar harus diisi.'
            ]);
        }

        if ($pihakUserId)
        {
            $pihakValid = User::where('family_id', (string) $familyId)
                ->where('id', $pihakUserId)
                ->exists();

            if (!$pihakValid)
            {
                throw ValidationException::withMessages([
                    'debt.pihak_user_id' => 'Pihak terkait bukan anggota keluarga yang valid.'
                ]);
            }
        }

        $debitTotal = 0;
        $creditTotal = 0;
        $debitByUser = [];
        $creditByUser = [];

        foreach ($allocations as $allocation)
        {
            $userId = (int) ($allocation['user_id'] ?? 0);
            $amount = (int) ($allocation['amount'] ?? 0);
            $direction = $allocation['direction'] ?? null;

            if ($direction === 'debit')
            {
                $debitByUser[$userId] = ($debitByUser[$userId] ?? 0) + $amount;
                $debitTotal += $amount;
            }
            elseif ($direction === 'credit')
            {
                $creditByUser[$userId] = ($creditByUser[$userId] ?? 0) + $amount;
                $creditTotal += $amount;
            }
        }

        if ($type === 'income')
        {
            if (
                $arah !== 'hutang'
                || !$debitur
                || $kreditur
                || ($creditByUser[$debitur] ?? 0) !== $creditTotal
            )
            {
                throw ValidationException::withMessages([
                    'debt' =>
                        'Pemasukan dari pinjaman pihak luar harus mencatat anggota keluarga sebagai debitur dan penerima seluruh alokasi.'
                ]);
            }

            return;
        }

        if ($type === 'expense')
        {
            if (
                $arah !== 'piutang'
                || !$kreditur
                || $debitur
                || ($debitByUser[$kreditur] ?? 0) !== $debitTotal
            )
            {
                throw ValidationException::withMessages([
                    'debt' =>
                        'Pengeluaran berupa pinjaman kepada pihak luar harus mencatat anggota keluarga sebagai kreditur dan sumber seluruh alokasi.'
                ]);
            }

            return;
        }

        throw ValidationException::withMessages([
            'debt' => 'Kombinasi transaksi dan hutang/piutang tidak valid.'
        ]);
    }

    private function createDebt(

        Transaction $transaction,

        $debtData,

        $familyId

    )

    {

        $debitur = !empty($debtData['debitur'])

            ? (int) $debtData['debitur']

            : null;



        $kreditur = !empty($debtData['kreditur'])

            ? (int) $debtData['kreditur']

            : null;



        $pihakUserId = !empty($debtData['pihak_user_id'])

            ? (int) $debtData['pihak_user_id']

            : null;



        $pihakNama = trim($debtData['pihak_nama'] ?? '');



        if ($pihakNama === '')

        {

            $pihakNama = null;

        }



        Debt::create([

            'family_id' => $familyId,

            'transaction_id' => $transaction->id,

            'arah' => $debtData['arah'],

            'pihak_nama' => $pihakNama,

            'pihak_user_id' => $pihakUserId,

            'is_saldo_awal' => false,

            'debitur' => $debitur,

            'kreditur' => $kreditur,

            'amount' => $transaction->amount,

            'date' => $transaction->date,

            'due_date' => $debtData['due_date'] ?? null,

            'status' => 'belum_lunas',

            'deskripsi' => !empty($debtData['deskripsi'])

                ? trim($debtData['deskripsi'])

                : ($transaction->notes ?: 'Transaksi hutang/piutang')

        ]);

    }

    public function payDebt(array $data, User $user)
    {
        return DB::transaction(function () use ($data, $user) {
            $familyId = (int) $user->family_id;
            $debtId = (int) ($data['debt_id'] ?? 0);
            $amount = (int) ($data['amount'] ?? 0);

            if ($debtId <= 0)
            {
                throw ValidationException::withMessages([
                    'debt_id' => 'Hutang/piutang tidak valid.'
                ]);
            }

            if ($amount <= 0)
            {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran harus lebih dari 0.'
                ]);
            }

            $debt = Debt::where('id', $debtId)
                ->where('family_id', $familyId)
                ->lockForUpdate()
                ->first();

            if (!$debt)
            {
                throw ValidationException::withMessages([
                    'debt_id' => 'Hutang/piutang tidak ditemukan.'
                ]);
            }

            $paid = (int) DebtPayment::where('debt_id', $debt->id)->sum('amount');
            $remaining = max(0, (int) $debt->amount - $paid);

            if ($remaining <= 0)
            {
                throw ValidationException::withMessages([
                    'amount' => 'Hutang/piutang ini sudah lunas.'
                ]);
            }

            if ($amount > $remaining)
            {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran melebihi sisa hutang/piutang sebesar Rp ' . number_format($remaining, 0, ',', '.') . '.'
                ]);
            }

            $date = $data['date'] ?? null;

            if (!$date)
            {
                throw ValidationException::withMessages([
                    'date' => 'Tanggal pembayaran harus diisi.'
                ]);
            }

            $walletId = (int) ($data['wallet_id'] ?? 0);
            $destinationWalletId = (int) ($data['destination_wallet_id'] ?? 0);

            $wallet = Wallet::where('id', $walletId)
                ->where('family_id', $familyId)
                ->where('status', true)
                ->lockForUpdate()
                ->first();

            if (!$wallet)
            {
                throw ValidationException::withMessages([
                    'wallet_id' => 'Wallet sumber pembayaran tidak valid.'
                ]);
            }

            $isInternal = !empty($debt->debitur) && !empty($debt->kreditur);

            if ($isInternal)
            {
                $sourceUserId = (int) $debt->debitur;
                $destinationUserId = (int) $debt->kreditur;

                if ($sourceUserId === $destinationUserId)
                {
                    throw ValidationException::withMessages([
                        'debt_id' => 'Debitur dan kreditur tidak boleh merupakan orang yang sama.'
                    ]);
                }

                $validUsers = User::where('family_id', (string) $familyId)
                    ->whereIn('id', [$sourceUserId, $destinationUserId])
                    ->count();

                if ($validUsers !== 2)
                {
                    throw ValidationException::withMessages([
                        'debt_id' => 'Debitur atau kreditur bukan anggota keluarga yang valid.'
                    ]);
                }

                if ($destinationWalletId <= 0)
                {
                    throw ValidationException::withMessages([
                        'destination_wallet_id' => 'Wallet tujuan pembayaran harus dipilih untuk hutang/piutang antar anggota keluarga.'
                    ]);
                }

                if ($destinationWalletId === (int) $wallet->id)
                {
                    $category = Category::where('id', $data['category_id'] ?? 0)
                        ->where('family_id', $familyId)
                        ->where('type', 'ownership_transfer')
                        ->first();

                    if (!$category)
                    {
                        throw ValidationException::withMessages([
                            'category_id' => 'Kategori perubahan kepemilikan tidak valid.'
                        ]);
                    }

                    $transaction = $this->create([
                        'wallet_id' => $wallet->id,
                        'category_id' => $category->id,
                        'type' => 'ownership_transfer',
                        'amount' => $amount,
                        'date' => $date,
                        'notes' => $data['notes'] ?? '',
                        'allocations' => [
                            [
                                'user_id' => $sourceUserId,
                                'direction' => 'debit',
                                'amount' => $amount,
                                'notes' => 'Pembayaran hutang/piutang'
                            ],
                            [
                                'user_id' => $destinationUserId,
                                'direction' => 'credit',
                                'amount' => $amount,
                                'notes' => 'Pembayaran hutang/piutang'
                            ]
                        ]
                    ], $user);
                }
                else
                {
                    $destinationWallet = Wallet::where('id', $destinationWalletId)
                        ->where('family_id', $familyId)
                        ->where('status', true)
                        ->lockForUpdate()
                        ->first();

                    if (!$destinationWallet)
                    {
                        throw ValidationException::withMessages([
                            'destination_wallet_id' => 'Wallet tujuan pembayaran tidak valid.'
                        ]);
                    }

                    $category = Category::where('id', $data['category_id'] ?? 0)
                        ->where('family_id', $familyId)
                        ->where('type', 'wallet_transfer')
                        ->first();

                    if (!$category)
                    {
                        throw ValidationException::withMessages([
                            'category_id' => 'Kategori perpindahan dana tidak valid.'
                        ]);
                    }

                    $transaction = $this->create([
                        'wallet_id' => $wallet->id,
                        'destination_wallet_id' => $destinationWallet->id,
                        'category_id' => $category->id,
                        'type' => 'wallet_transfer',
                        'amount' => $amount,
                        'date' => $date,
                        'notes' => $data['notes'] ?? '',
                        'allocations' => [
                            [
                                'user_id' => $sourceUserId,
                                'direction' => 'debit',
                                'amount' => $amount,
                                'notes' => 'Pembayaran hutang/piutang'
                            ],
                            [
                                'user_id' => $destinationUserId,
                                'direction' => 'credit',
                                'amount' => $amount,
                                'notes' => 'Pembayaran hutang/piutang'
                            ]
                        ]
                    ], $user);
                }
            }
            else
            {
                $familyUserId = !empty($debt->debitur)
                    ? (int) $debt->debitur
                    : (int) $debt->kreditur;

                $familyUserValid = User::where('family_id', (string) $familyId)
                    ->where('id', $familyUserId)
                    ->exists();

                if (!$familyUserValid)
                {
                    throw ValidationException::withMessages([
                        'debt_id' => 'Anggota keluarga yang terkait dengan hutang/piutang tidak valid.'
                    ]);
                }

                if ($debt->arah === 'hutang')
                {
                    $type = 'expense';
                    $direction = 'debit';
                }
                else
                {
                    $type = 'income';
                    $direction = 'credit';
                }

                $category = Category::where('id', $data['category_id'] ?? 0)
                    ->where('family_id', $familyId)
                    ->where('type', $type)
                    ->first();

                if (!$category)
                {
                    throw ValidationException::withMessages([
                        'category_id' => 'Kategori pembayaran tidak sesuai dengan jenis transaksi.'
                    ]);
                }

                $transaction = $this->create([
                    'wallet_id' => $wallet->id,
                    'category_id' => $category->id,
                    'type' => $type,
                    'amount' => $amount,
                    'date' => $date,
                    'notes' => $data['notes'] ?? '',
                    'allocations' => [
                        [
                            'user_id' => $familyUserId,
                            'direction' => $direction,
                            'amount' => $amount,
                            'notes' => 'Pembayaran hutang/piutang'
                        ]
                    ]
                ], $user);
            }

            $payment = DebtPayment::create([
                'debt_id' => $debt->id,
                'transaction_id' => $transaction->id,
                'amount' => $amount,
                'date' => $date,
                'notes' => $data['notes'] ?? null
            ]);

            $newPaid = $paid + $amount;

            $debt->status = $newPaid >= (int) $debt->amount
                ? 'lunas'
                : 'belum_lunas';

            $debt->save();

            return $payment;
        });
    }

}