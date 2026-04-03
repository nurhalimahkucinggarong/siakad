<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class AbsensiGuru extends Model
{
    protected $table = 'absensi_guru';

    protected $fillable = [
        'guru_id',
        'tanggal',
        'status',
        'keterangan',
        'diisi_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ─── Relasi ───────────────────────────────────────────────────────────────

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function scopeBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
    }

    public function scopeGuru($query, $guruId)
    {
        return $query->where('guru_id', $guruId);
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    public static function statsTanggal(string $tanggal): array
    {
        $rows = self::whereDate('tanggal', $tanggal)->get();
        return [
            'total'  => $rows->count(),
            'Hadir'  => $rows->where('status', 'Hadir')->count(),
            'Sakit'  => $rows->where('status', 'Sakit')->count(),
            'Izin'   => $rows->where('status', 'Izin')->count(),
            'Alpha'  => $rows->where('status', 'Alpha')->count(),
        ];
    }

    public static function rekapBulanan(int $bulan, int $tahun): array
    {
        return self::with('guru')
            ->bulan($bulan, $tahun)
            ->get()
            ->groupBy('guru_id')
            ->map(function ($rows) {
                $guru = $rows->first()->guru;
                return [
                    'guru'   => $guru,
                    'Hadir'  => $rows->where('status', 'Hadir')->count(),
                    'Sakit'  => $rows->where('status', 'Sakit')->count(),
                    'Izin'   => $rows->where('status', 'Izin')->count(),
                    'Alpha'  => $rows->where('status', 'Alpha')->count(),
                    'total'  => $rows->count(),
                ];
            })
            ->values()
            ->toArray();
    }

    // Chart harian dalam satu bulan
    public static function chartHarian(int $bulan, int $tahun): array
    {
        $daysInMonth = Carbon::create($tahun, $bulan, 1)->daysInMonth;
        $labels = [];
        $hadir  = [];
        $tidakHadir = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $tgl = Carbon::create($tahun, $bulan, $d);
            // skip weekend
            if ($tgl->isWeekend()) continue;

            $rows = self::whereDate('tanggal', $tgl->toDateString())->get();
            $labels[]     = $d;
            $hadir[]      = $rows->where('status', 'Hadir')->count();
            $tidakHadir[] = $rows->whereIn('status', ['Sakit','Izin','Alpha'])->count();
        }

        return compact('labels', 'hadir', 'tidakHadir');
    }
}