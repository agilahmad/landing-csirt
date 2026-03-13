<?php

namespace App\Enums;

enum ReportingStat: string
{
    case BelumDilakukan = 'belum_dilakukan';
    case DalamProses    = 'dalam_proses';
    case UdahSelesai    = 'selesai';

    public function color(): string
    {
        return match($this) {
            self::BelumDilakukan => 'bg-soft-danger text-danger',
            self::DalamProses    => 'bg-soft-warning text-warning',
            self::UdahSelesai    => 'bg-soft-success text-success',
        };
    }

    public function label(): string
    {
        return match($this) {
            self::BelumDilakukan => 'Belum Dilakukan',
            self::DalamProses    => 'Dalam Proses',
            self::UdahSelesai    => 'Selesai',
        };
    }
}