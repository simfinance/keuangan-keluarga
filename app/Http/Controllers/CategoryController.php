<?php

namespace App\Http\Controllers;

use App\Category;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $familyId = Auth::user()->family_id;

        $categories = Category::where('family_id', $familyId)
            ->orderBy('type')
            ->orderBy('nama')
            ->get();

        return view('category.index', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $familyId = Auth::user()->family_id;

        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama')
                    ->where(function ($query) use ($familyId, $request) {
                        return $query
                            ->where('family_id', $familyId)
                            ->where('type', $request->type);
                    })
            ],
            'type' => [
                'required',
                Rule::in([
                    'income',
                    'expense',
                    'ownership_transfer',
                    'wallet_transfer'
                ])
            ]
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Kategori dengan nama dan tipe tersebut sudah ada.',
            'type.required' => 'Tipe kategori wajib dipilih.',
            'type.in' => 'Tipe kategori tidak valid.'
        ]);

        Category::create([
            'family_id' => $familyId,
            'nama' => trim($request->nama),
            'type' => $request->type
        ]);

        return redirect()
            ->route('category.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $familyId = Auth::user()->family_id;

        $category = Category::where('family_id', $familyId)
            ->where('id', $id)
            ->firstOrFail();

        $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama')
                    ->ignore($category->id)
                    ->where(function ($query) use ($familyId, $request) {
                        return $query
                            ->where('family_id', $familyId)
                            ->where('type', $request->type);
                    })
            ],
            'type' => [
                'required',
                Rule::in([
                    'income',
                    'expense',
                    'ownership_transfer'
                ])
            ]
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Kategori dengan nama dan tipe tersebut sudah ada.',
            'type.required' => 'Tipe kategori wajib dipilih.',
            'type.in' => 'Tipe kategori tidak valid.'
        ]);

        $category->update([
            'nama' => trim($request->nama),
            'type' => $request->type
        ]);

        return redirect()
            ->route('category.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $familyId = Auth::user()->family_id;

        $category = Category::where('family_id', $familyId)
            ->where('id', $id)
            ->firstOrFail();

        $used = Transaction::where('family_id', $familyId)
            ->where('category_id', $category->id)
            ->exists();

        if ($used)
        {
            return redirect()
                ->route('category.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan oleh transaksi.');
        }

        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}