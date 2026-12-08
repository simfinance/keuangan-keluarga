<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

/**
 * Penanda import untuk pembacaan workbook melalui Laravel Excel.
 *
 * Data tetap diproses dan divalidasi oleh TransactionImportController.
 */
class TransactionGridImport implements ToArray
{
    public function array(array $array)
    {
        // Data dibaca kembali sebagai hasil Excel::toArray().
    }
}
