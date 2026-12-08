<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class TransactionSpreadsheetReader
{
    public function read($path, $extension)
    {
        if ($extension === 'csv') {
            return $this->readCsv($path);
        }

        if ($extension !== 'xlsx' || !class_exists(ZipArchive::class)) {
            throw new RuntimeException('Gunakan file .xlsx atau .csv yang valid.');
        }

        return $this->readXlsx($path);
    }

    private function readCsv($path)
    {
        $handle = fopen($path, 'r');
        if (!$handle) {
            throw new RuntimeException('File tidak dapat dibaca.');
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            throw new RuntimeException('File kosong.');
        }
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);
        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($rows) === 0 && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            }
            $rows[] = array_map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            }, $row);
            if (count($rows) > 1001) {
                fclose($handle);
                throw new RuntimeException('Maksimal 1.000 baris transaksi per batch.');
            }
        }
        fclose($handle);

        return $this->normalizeRows($rows);
    }

    private function readXlsx($path)
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel tidak dapat dibuka.');
        }

        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = simplexml_load_string($sharedXml);
            if ($xml) {
                foreach ($xml->si as $item) {
                    $parts = [];
                    if (isset($item->t)) {
                        $parts[] = (string) $item->t;
                    }
                    foreach ($item->r as $run) {
                        $parts[] = (string) $run->t;
                    }
                    $shared[] = implode('', $parts);
                }
            }
        }

        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet === false || !($xml = simplexml_load_string($sheet))) {
            throw new RuntimeException('Sheet pertama Excel tidak dapat dibaca.');
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowXml) {
            $row = [];
            foreach ($rowXml->c as $cell) {
                $ref = (string) $cell['r'];
                preg_match('/^[A-Z]+/', $ref, $match);
                $index = $this->columnIndex(isset($match[0]) ? $match[0] : 'A');
                $value = isset($cell->v) ? (string) $cell->v : '';
                if ((string) $cell['t'] === 's') {
                    $value = isset($shared[(int) $value]) ? $shared[(int) $value] : '';
                } elseif ((string) $cell['t'] === 'inlineStr') {
                    $value = isset($cell->is->t) ? (string) $cell->is->t : '';
                }
                $row[$index] = trim($value);
            }
            if ($row) {
                $max = max(array_keys($row));
                $rows[] = array_replace(array_fill(0, $max + 1, ''), $row);
            }
            if (count($rows) > 1001) {
                throw new RuntimeException('Maksimal 1.000 baris transaksi per batch.');
            }
        }

        return $this->normalizeRows($rows);
    }

    private function normalizeRows(array $rows)
    {
        $rows = array_values(array_filter($rows, function ($row) {
            return count(array_filter($row, function ($value) { return trim((string) $value) !== ''; })) > 0;
        }));
        if (count($rows) < 2) {
            throw new RuntimeException('File harus memiliki judul kolom dan minimal satu baris transaksi.');
        }

        $headers = array_map(function ($value, $index) {
            $value = trim((string) $value);
            return $value !== '' ? $value : 'Kolom ' . ($index + 1);
        }, $rows[0], array_keys($rows[0]));
        $data = [];
        foreach (array_slice($rows, 1) as $row) {
            $data[] = array_values(array_pad($row, count($headers), ''));
        }

        return ['headers' => $headers, 'rows' => $data];
    }

    private function columnIndex($letters)
    {
        $number = 0;
        foreach (str_split($letters) as $letter) {
            $number = $number * 26 + ord($letter) - 64;
        }
        return $number - 1;
    }
}
