<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

/** Membaca berkas Excel/CSV apa adanya sebagai array baris. */
class BarisMentah implements ToArray
{
    public function array(array $array): void
    {
    }
}
