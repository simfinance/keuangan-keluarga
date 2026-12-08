<?php

namespace App\Http\Controllers;

use App\SavingGoal;
use App\SavingGoalTransaction;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SavingGoalController extends Controller
{
    public function index()
    {
        $familyId = (int) auth()->user()->family_id;

        $goals = SavingGoal::with([
            'transactions.category',
            'transactions.wallet',
        ])
            ->where('family_id', $familyId)
            ->orderBy('status', 'desc')
            ->orderBy('target_date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($goal) {
                $realized = (int) $goal->transactions->sum('amount');
                $target = (int) $goal->amount;
                $progress = $target > 0 ? round(($realized / $target) * 100, 1) : 0;

                $goal->setAttribute('realized_total', $realized);
                $goal->setAttribute('remaining_total', max(0, $target - $realized));
                $goal->setAttribute('progress_percent', min(100, max(0, $progress)));
                $goal->setAttribute('progress_raw', $progress);
                $goal->setAttribute('is_reached', $target > 0 && $realized >= $target);

                return $goal;
            });

        $activeGoals = $goals->where('status', true);
        $summary = [
            'target_total' => (int) $activeGoals->sum('amount'),
            'realized_total' => (int) $activeGoals->sum('realized_total'),
            'active_count' => $activeGoals->count(),
            'reached_count' => $activeGoals->where('is_reached', true)->count(),
        ];
        $summary['progress'] = $summary['target_total'] > 0
            ? round(($summary['realized_total'] / $summary['target_total']) * 100, 1)
            : 0;

        $linkedTransactionIds = SavingGoalTransaction::pluck('transaction_id');

        $availableTransactions = Transaction::with(['category', 'wallet'])
            ->where('family_id', $familyId)
            ->whereIn('type', ['expense', 'pengeluaran', 'outcome'])
            ->where('is_hutang', 0)
            ->whereNotIn('id', $linkedTransactionIds)
            ->whereDoesntHave('debt')
            ->whereDoesntHave('debtPayment')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('saving-goals.index', compact(
            'goals',
            'summary',
            'availableTransactions'
        ));
    }

    public function create()
    {
        return view('saving-goals.form', ['isEdit' => false, 'goal' => null]);
    }

    public function store(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'target_date' => ['required', 'date'],
        ]);

        SavingGoal::create([
            'family_id' => $familyId,
            'nama' => trim($validated['nama']),
            'amount' => (int) $validated['amount'],
            'target_date' => $validated['target_date'],
            'status' => 1,
        ]);

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function edit($id)
    {
        $goal = $this->findFamilyGoal($id);

        return view('saving-goals.form', ['isEdit' => true, 'goal' => $goal]);
    }

    public function update(Request $request, $id)
    {
        $goal = $this->findFamilyGoal($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'target_date' => ['required', 'date'],
            'status' => ['required', 'in:0,1'],
        ]);

        $goal->update([
            'nama' => trim($validated['nama']),
            'amount' => (int) $validated['amount'],
            'target_date' => $validated['target_date'],
            'status' => (int) $validated['status'],
        ]);

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil diperbarui.');
    }

    public function attachTransaction(Request $request, $goalId)
    {
        $familyId = (int) auth()->user()->family_id;
        $goal = $this->findFamilyGoal($goalId);

        if (!(bool) $goal->status) {
            throw ValidationException::withMessages([
                'transaction_id' => 'Target ini sudah dinonaktifkan.',
            ]);
        }

        $validated = $request->validate([
            'transaction_id' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $goal, $familyId) {
            $transaction = Transaction::where('id', $validated['transaction_id'])
                ->where('family_id', $familyId)
                ->whereIn('type', ['expense', 'pengeluaran', 'outcome'])
                ->where('is_hutang', 0)
                ->whereDoesntHave('debt')
                ->whereDoesntHave('debtPayment')
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'Transaksi tidak valid atau bukan pengeluaran yang dapat dialokasikan.',
                ]);
            }

            $alreadyLinked = SavingGoalTransaction::where(
                'transaction_id',
                $transaction->id
            )->lockForUpdate()->exists();

            if ($alreadyLinked) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'Transaksi ini sudah terhubung ke target tabungan.',
                ]);
            }

            SavingGoalTransaction::create([
                'saving_goal_id' => $goal->id,
                'transaction_id' => $transaction->id,
            ]);
        });

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Transaksi berhasil dihubungkan sebagai realisasi tabungan. Saldo wallet tidak diubah oleh proses ini.');
    }

    public function detachTransaction($goalId, $transactionId)
    {
        $familyId = (int) auth()->user()->family_id;
        $goal = $this->findFamilyGoal($goalId);

        $link = SavingGoalTransaction::where('saving_goal_id', $goal->id)
            ->where('transaction_id', $transactionId)
            ->whereHas('transaction', function ($query) use ($familyId) {
                $query->where('family_id', $familyId);
            })
            ->firstOrFail();

        $link->delete();

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Tautan realisasi dilepas. Transaksi dan saldo wallet tidak diubah.');
    }

    public function destroy($id)
    {
        $goal = $this->findFamilyGoal($id);

        if ($goal->savingGoalTransactions()->exists()) {
            return redirect()
                ->route('saving-goals.index')
                ->withErrors([
                    'delete_goal' => 'Target masih memiliki riwayat realisasi. Lepaskan tautan transaksi terlebih dahulu sebelum menghapus target.',
                ]);
        }

        $goal->delete();

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil dihapus.');
    }

    private function findFamilyGoal($id)
    {
        return SavingGoal::where('family_id', (int) auth()->user()->family_id)
            ->findOrFail($id);
    }
}
