<?php

namespace App\Http\Controllers;

class OtherController extends Controller
{
    public function index()
    {
        $menus = [
            [
                'key' => 'category',
                'title' => 'Kategori',
                'description' => 'Kelola kategori pemasukan, pengeluaran, dan perpindahan kepemilikan.',
                'route' => 'category.index',
                'icon' => 'category',
                'available' => true
            ],
            [
                'key' => 'debt',
                'title' => 'Hutang & Piutang',
                'description' => 'Kelola hutang, piutang, dan pembayarannya.',
                'route' => 'debt.index',
                'icon' => 'debt',
                'available' => true
            ],
            [
                'key' => 'income-plan',
                'title' => 'Rencana Pemasukan',
                'description' => 'Atur rencana pemasukan keluarga.',
                'route' => 'income-plan.index',
                'icon' => 'income',
                'available' => true
            ],
            [
                'key' => 'expense-plan',
                'title' => 'Rencana Pengeluaran',
                'description' => 'Atur rencana pengeluaran keluarga.',
                'route' => 'outcome-plan.index',
                'icon' => 'expense',
                'available' => true
            ],
            [
                'key' => 'saving',
                'title' => 'Target Tabungan',
                'description' => 'Buat target dan hubungkan transaksi pengeluaran sebagai realisasi tabungan.',
                'route' => 'saving-goals.index',
                'icon' => 'saving',
                'available' => true
            ],
            [
                'key' => 'logout',
                'title' => 'Logout',
                'description' => 'Keluar dari akun Anda dengan aman.',
                'route' => 'logout',
                'icon' => 'logout',
                'available' => true
            ],
        ];

        return view('other.index', [
            'menus' => $menus
        ]);
    }
}