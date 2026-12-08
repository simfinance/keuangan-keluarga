<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OutcomePlanController extends Controller
{
    private function familyId()
    {
        return (int) auth()->user()->family_id;
    }

    private function categories()
    {
        return DB::table('categories')
            ->where('family_id', $this->familyId())
            ->where('type', 'expense')
            ->orderBy('nama')
            ->get();
    }

    private function wallets()
    {
        return DB::table('wallets')
            ->where('family_id', $this->familyId())
            ->where('status', 1)
            ->orderBy('nama')
            ->get();
    }

    
    private function findPlan($id)
    {
        $plan = DB::table('outcome_plans')
            ->where('id', $id)
            ->where('family_id', auth()->user()->family_id)
            ->first();

        if (!$plan) {
            abort(404, 'Rencana pengeluaran tidak ditemukan.');
        }

        return $plan;
    }


    private function prepareItems($items)
    {
        if (!is_array($items) || count($items) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Tambahkan minimal satu kategori anggaran.',
            ]);
        }

        $categories = $this->categories()->keyBy('id');
        $wallets = $this->wallets()->keyBy('id');
        $prepared = [];
        $usedCategories = [];

        foreach ($items as $index => $item) {
            $categoryId = (int) ($item['category_id'] ?? 0);
            $walletId = (int) ($item['wallet_id'] ?? 0);
            $amount = filter_var(
                $item['amount'] ?? null,
                FILTER_VALIDATE_INT
            );
            $alert = filter_var(
                $item['alert_percentage'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$categories->has($categoryId)) {
                throw ValidationException::withMessages([
                    'items' => 'Kategori pada baris ' . ($index + 1)
                        . ' tidak valid.',
                ]);
            }

            if (!$wallets->has($walletId)) {
                throw ValidationException::withMessages([
                    'items' => 'Wallet pada baris ' . ($index + 1)
                        . ' tidak valid atau tidak aktif.',
                ]);
            }

            if (isset($usedCategories[$categoryId])) {
                throw ValidationException::withMessages([
                    'items' => 'Setiap kategori hanya boleh dimasukkan sekali dalam satu rencana.',
                ]);
            }

            if ($amount === false || $amount < 1) {
                throw ValidationException::withMessages([
                    'items' => 'Nominal anggaran harus berupa bilangan bulat positif.',
                ]);
            }

            if ($alert === false || $alert < 1 || $alert > 100) {
                throw ValidationException::withMessages([
                    'items' => 'Persentase peringatan harus antara 1 sampai 100.',
                ]);
            }

            $usedCategories[$categoryId] = true;

            $prepared[] = [
                'category_id' => $categoryId,
                'family_id' => $this->familyId(),
                'amount' => $amount,
                'wallet_id' => $walletId,
                'alert_percentage' => $alert,
            ];
        }

        return $prepared;
    }

    private function validatedPeriod(Request $request)
    {
        $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        return Carbon::createFromFormat(
            '!Y-m',
            $request->input('periode')
        )->startOfMonth()->toDateString();
    }

    public function index()
    {
        $familyId = $this->familyId();

        $plans = DB::table('outcome_plans')
            ->where('family_id', $familyId)
            ->orderByDesc('periode')
            ->orderByDesc('id')
            ->get();

        $realizationByPeriod = [];

        foreach ($plans as $plan) {
            $start = Carbon::parse($plan->periode)
                ->startOfMonth()->toDateString();

            $end = Carbon::parse($plan->periode)
                ->endOfMonth()->toDateString();

            $items = DB::table('outcome_plan_items as i')
                ->join('categories as c', function ($join) use ($familyId) {
                    $join->on('c.id', '=', 'i.category_id')
                        ->where('c.family_id', '=', $familyId)
                        ->where('c.type', '=', 'expense');
                })
                ->where('i.id_header', $plan->id)
                ->where('i.family_id', $familyId)
                ->select(
                    'i.category_id',
                    'c.nama as category_name',
                    DB::raw('SUM(i.amount) as budget'),
                    DB::raw('MAX(i.alert_percentage) as alert_percentage')
                )
                ->groupBy('i.category_id', 'c.nama')
                ->get();

            $categoryIds = $items->pluck('category_id')->all();

            $realizations = empty($categoryIds)
                ? collect()
                : DB::table('transactions')
                    ->where('family_id', $familyId)
                    ->where('type', 'expense')
                    ->whereBetween('date', [$start, $end])
                    ->whereIn('category_id', $categoryIds)
                    ->select(
                        'category_id',
                        DB::raw('SUM(amount) as realized')
                    )
                    ->groupBy('category_id')
                    ->pluck('realized', 'category_id');

            $totalBudget = 0;
            $totalRealized = 0;
            $warningCount = 0;

            foreach ($items as $item) {
                $item->budget = (int) $item->budget;
                $item->realized = (int) ($realizations[$item->category_id] ?? 0);
                $item->remaining = $item->budget - $item->realized;
                $item->usage_percentage = $item->budget > 0
                    ? round($item->realized / $item->budget * 100, 1)
                    : 0;
                $item->is_warning = $item->budget > 0
                    && $item->usage_percentage >= (int) $item->alert_percentage;

                $totalBudget += $item->budget;
                $totalRealized += $item->realized;

                if ($item->is_warning) {
                    $warningCount++;
                }
            }

            $plan->items = $items;
            $plan->total_budget = $totalBudget;
            $plan->total_realized = $totalRealized;
            $plan->remaining = $totalBudget - $totalRealized;
            $plan->usage_percentage = $totalBudget > 0
                ? round($totalRealized / $totalBudget * 100, 1)
                : 0;
            $plan->warning_count = $warningCount;
        }

        return view('outcome-plan.index', compact('plans'));
    }

    public function create()
    {
        return view('outcome-plan.form', [
            'plan' => null,
            'items' => collect(),
            'categories' => $this->categories(),
            'wallets' => $this->wallets(),
            'periode' => now()->format('Y-m'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'periode' => ['required', 'date_format:Y-m'],
            'status' => ['required', 'in:0,1'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.category_id' => ['required', 'integer'],
            'items.*.amount' => ['required', 'integer', 'min:1'],
            'items.*.wallet_id' => ['required', 'integer'],
            'items.*.alert_percentage' => ['required', 'integer', 'between:1,100'],
        ]);

        $items = $this->prepareItems($request->input('items'));
        $period = $this->validatedPeriod($request);

        DB::transaction(function () use ($request, $items, $period) {
            $planId = DB::table('outcome_plans')->insertGetId([
                'family_id' => $this->familyId(),
                'nama' => $request->nama,
                'periode' => $period,
                'status' => (int) $request->status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {
                $item['id_header'] = $planId;
                $item['created_at'] = now();
                $item['updated_at'] = now();

                DB::table('outcome_plan_items')->insert($item);
            }
        });

        return redirect()->route('outcome-plan.index')
            ->with('success', 'Rencana pengeluaran berhasil dibuat.');
    }

    public function edit($id)
    {
        $plan = $this->findPlan($id);

        $items = DB::table('outcome_plan_items')
            ->where('id_header', $plan->id)
            ->where('family_id', $this->familyId())
            ->get();

        return view('outcome-plan.form', [
            'plan' => $plan,
            'items' => $items,
            'categories' => $this->categories(),
            'wallets' => $this->wallets(),
            'periode' => Carbon::parse($plan->periode)->format('Y-m'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $plan = $this->findPlan($id);

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'periode' => ['required', 'date_format:Y-m'],
            'status' => ['required', 'in:0,1'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.category_id' => ['required', 'integer'],
            'items.*.amount' => ['required', 'integer', 'min:1'],
            'items.*.wallet_id' => ['required', 'integer'],
            'items.*.alert_percentage' => ['required', 'integer', 'between:1,100'],
        ]);

        $items = $this->prepareItems($request->input('items'));
        $period = $this->validatedPeriod($request);

        DB::transaction(function () use ($request, $plan, $items, $period) {
            DB::table('outcome_plans')
                ->where('id', $plan->id)
                ->where('family_id', $this->familyId())
                ->update([
                    'nama' => $request->nama,
                    'periode' => $period,
                    'status' => (int) $request->status,
                    'updated_at' => now(),
                ]);

            DB::table('outcome_plan_items')
                ->where('id_header', $plan->id)
                ->where('family_id', $this->familyId())
                ->delete();

            foreach ($items as $item) {
                $item['id_header'] = $plan->id;
                $item['created_at'] = now();
                $item['updated_at'] = now();

                DB::table('outcome_plan_items')->insert($item);
            }
        });

        return redirect()->route('outcome-plan.index')
            ->with('success', 'Rencana pengeluaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $plan = $this->findPlan($id);

        DB::transaction(function () use ($plan) {
            DB::table('outcome_plan_items')
                ->where('id_header', $plan->id)
                ->where('family_id', $this->familyId())
                ->delete();

            DB::table('outcome_plans')
                ->where('id', $plan->id)
                ->where('family_id', $this->familyId())
                ->delete();
        });

        return redirect()->route('outcome-plan.index')
            ->with('success', 'Rencana pengeluaran berhasil dihapus.');
    }
}
