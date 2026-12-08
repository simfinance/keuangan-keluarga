<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Throwable;

class ResetDataController extends Controller
{
    /**
     * Tables that belong to the transaction/test-data reset.
     *
     * debt_payments is included as a dependent table so the reset does not
     * leave payment-history rows pointing to transactions/debts that were reset.
     */
    private $tables = [
        'debt_payments',
        'debt',
        'income_plan_items',
        'income_plans',
        'outcome_plan_items',
        'outcome_plans',
        'saving_goals',
        'saving_transactions',
        'transaction_allocations',
        'transactions',
        'wallet_owners',
        'wallets',
    ];

    public function index()
    {
        $this->ensureLocalEnvironment();

        $counts = [];

        foreach ($this->tables as $table)
        {
            $counts[$table] = Schema::hasTable($table)
                ? DB::table($table)->count()
                : null;
        }

        return view('reset-data.index', [
            'counts' => $counts,
            'tables' => $this->tables,
        ]);
    }

    public function reset(Request $request)
    {
        $this->ensureLocalEnvironment();

        $request->validate([
            'confirmation' => ['required', 'in:RESET SEMUA DATA'],
        ], [
            'confirmation.required' => 'Ketik RESET SEMUA DATA untuk mengonfirmasi.',
            'confirmation.in' => 'Teks konfirmasi tidak sesuai.',
        ]);

        // Validate the full list before truncating anything, to avoid a partial
        // reset caused by a missing table.
        $missingTables = [];

        foreach ($this->tables as $table)
        {
            if (!Schema::hasTable($table))
            {
                $missingTables[] = $table;
            }
        }

        if (!empty($missingTables))
        {
            throw ValidationException::withMessages([
                'confirmation' => 'Reset dibatalkan. Tabel berikut tidak ditemukan: ' .
                    implode(', ', $missingTables) . '. Tidak ada tabel yang dihapus.',
            ]);
        }

        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver !== 'mysql')
        {
            throw ValidationException::withMessages([
                'confirmation' => 'Fitur reset ini dibuat untuk MySQL/MariaDB (XAMPP).',
            ]);
        }

        $foreignKeyChecksDisabled = false;

        try
        {
            $connection->statement('SET FOREIGN_KEY_CHECKS=0');
            $foreignKeyChecksDisabled = true;

            foreach ($this->tables as $table)
            {
                $connection->table($table)->truncate();
            }
        }
        catch (Throwable $exception)
        {
            report($exception);

            return redirect()
                ->route('reset-data.index')
                ->withErrors([
                    'confirmation' =>
                        'Reset gagal saat proses berjalan. Karena TRUNCATE pada MySQL melakukan commit otomatis, sebagian tabel mungkin sudah kosong. Periksa database sebelum mencoba kembali.',
                ]);
        }
        finally
        {
            if ($foreignKeyChecksDisabled)
            {
                $connection->statement('SET FOREIGN_KEY_CHECKS=1');
            }
        }

        return redirect()
            ->route('reset-data.index')
            ->with('success', 'Reset selesai. Seluruh tabel transaksi dan data terkait yang terdaftar telah dikosongkan.');
    }

    private function ensureLocalEnvironment()
    {
        abort_unless(app()->environment('local'), 403, 'Fitur reset hanya tersedia pada environment local.');
    }
}
