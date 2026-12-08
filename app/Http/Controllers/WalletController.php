<?php

namespace App\Http\Controllers;

use App\User;
use App\Wallet;
use App\WalletOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $familyId = (int) auth()->user()->family_id;

        $wallets = Wallet::with(['owners.user'])
            ->where('family_id', $familyId)
            ->orderBy('status', 'desc')
            ->orderBy('nama')
            ->get();

        $familyUsers = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get();

        $walletData = $wallets->map(function ($wallet) {
            return [
                'id' => $wallet->id,
                'nama' => $wallet->nama,
                'deskripsi' => $wallet->deskripsi,
                'saldo_awal' => $wallet->saldo_awal,
                'status' => $wallet->status,
                'has_transactions' => $wallet->transactions()->exists(),
                'owners' => $wallet->owners->mapWithKeys(function ($owner) {
                    return [
                        $owner->user_id => $owner->saldo_awal
                    ];
                })->toArray()
            ];
        })->values();

        $totalSaldo = $wallets
            ->where('status', true)
            ->sum('saldo');

        return view('wallet.index', [
            'wallets' => $wallets,
            'familyUsers' => $familyUsers,
            'walletData' => $walletData,
            'totalSaldo' => $totalSaldo
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'saldo_awal' => 'required|integer|min:0',
            'owners' => 'nullable|array',
            'owners.*' => 'integer|min:0'
        ]);

        $familyId = (int) auth()->user()->family_id;
        $owners = $validated['owners'] ?? [];

        $this->validateOwners($owners, $familyId, $validated['saldo_awal']);

        DB::transaction(function () use ($validated, $familyId, $owners) {
            $wallet = Wallet::create([
                'family_id' => $familyId,
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? '',
                'saldo_awal' => $validated['saldo_awal'],
                'status' => true
            ]);

            foreach ($owners as $userId => $amount)
            {
                if ((int) $amount <= 0)
                {
                    continue;
                }

                WalletOwner::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => (int) $userId,
                    'saldo_awal' => (int) $amount,
                    'status' => true
                ]);
            }
        });

        return redirect()
            ->route('wallet.index')
            ->with('success', 'Wallet berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $familyId = (int) auth()->user()->family_id;

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'saldo_awal' => 'required|integer|min:0',
            'owners' => 'nullable|array',
            'owners.*' => 'integer|min:0'
        ]);

        $wallet = Wallet::where('id', $id)
            ->where('family_id', $familyId)
            ->first();

        if (!$wallet)
        {
            abort(404);
        }

        $owners = $validated['owners'] ?? [];

        $this->validateOwners($owners, $familyId, $validated['saldo_awal']);

        if ($wallet->transactions()->exists())
        {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'saldo_awal' => 'Wallet yang sudah memiliki transaksi tidak boleh mengubah saldo awal dan komposisi pemilik. Gunakan transaksi untuk perubahan saldo.'
                ]);
        }

        DB::transaction(function () use ($wallet, $validated, $owners) {
            $wallet->update([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? '',
                'saldo_awal' => $validated['saldo_awal']
            ]);

            WalletOwner::where('wallet_id', $wallet->id)->delete();

            foreach ($owners as $userId => $amount)
            {
                if ((int) $amount <= 0)
                {
                    continue;
                }

                WalletOwner::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => (int) $userId,
                    'saldo_awal' => (int) $amount,
                    'status' => true
                ]);
            }
        });

        return redirect()
            ->route('wallet.index')
            ->with('success', 'Wallet berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $familyId = (int) auth()->user()->family_id;

        $wallet = Wallet::where('id', $id)
            ->where('family_id', $familyId)
            ->first();

        if (!$wallet)
        {
            abort(404);
        }

        $wallet->update([
            'status' => !$wallet->status
        ]);

        return redirect()
            ->route('wallet.index')
            ->with(
                'success',
                $wallet->status
                    ? 'Wallet diaktifkan.'
                    : 'Wallet dinonaktifkan.'
            );
    }

    private function validateOwners($owners, $familyId, $saldoAwal)
    {
        $userIds = array_map('intval', array_keys($owners));

        if (!empty($userIds))
        {
            $validUserIds = User::where('family_id', (string) $familyId)
                ->whereIn('id', $userIds)
                ->pluck('id')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->toArray();

            $invalidUserIds = array_diff($userIds, $validUserIds);

            if (!empty($invalidUserIds))
            {
                abort(422, 'Pemilik wallet tidak valid.');
            }
        }

        $totalOwnerAmount = collect($owners)->sum(function ($amount) {
            return (int) $amount;
        });

        if ((int) $saldoAwal !== $totalOwnerAmount)
        {
            abort(
                422,
                'Total saldo pemilik harus sama dengan saldo awal wallet.'
            );
        }

        if ((int) $saldoAwal > 0 && empty($owners))
        {
            abort(
                422,
                'Minimal satu pemilik harus dipilih untuk wallet yang memiliki saldo.'
            );
        }
    }
}