<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $table = 'wallets';

    protected $fillable = [
        'family_id',
        'nama',
        'deskripsi',
        'saldo_awal',
        'status'
    ];

    protected $casts = [
        'family_id' => 'integer',
        'saldo_awal' => 'integer',
        'status' => 'boolean'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function destinationTransactions()
    {
        return $this->hasMany(
            Transaction::class,
            'destination_wallet_id'
        );
    }

    public function owners()
    {
        return $this->hasMany(WalletOwner::class);
    }

    public function getSaldoAttribute()
    {
        $pemasukan = $this->transactions()
            ->whereIn('type', ['income', 'pemasukan'])
            ->sum('amount');

        $pengeluaran = $this->transactions()
            ->whereIn('type', ['expense', 'pengeluaran', 'outcome'])
            ->sum('amount');

        $transferKeluar = $this->transactions()
            ->where('type', 'wallet_transfer')
            ->sum('amount');

        $transferMasuk = Transaction::where(
            'destination_wallet_id',
            $this->id
        )
            ->where('type', 'wallet_transfer')
            ->sum('amount');

        return (int) $this->saldo_awal
            + (int) $pemasukan
            - (int) $pengeluaran
            - (int) $transferKeluar
            + (int) $transferMasuk;
    }

    public function getPemasukanAttribute()
    {
        return $this->transactions()
            ->whereIn('type', ['income', 'pemasukan'])
            ->sum('amount');
    }

    public function getPengeluaranAttribute()
    {
        return $this->transactions()
            ->whereIn('type', ['expense', 'pengeluaran', 'outcome'])
            ->sum('amount');
    }
}