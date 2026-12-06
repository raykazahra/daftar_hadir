<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kehadiran extends Model
{
    protected $fillable = [
        'user_id',
        'import_batch_id',
        'nomor',
        'nama',
        'instansi',
        'kecamatan',
        'hadir_izin',
        'tanggal',
        'data_json',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'data_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function importBatch(): BelongsTo
    {
        return $this->belongsTo(ImportBatch::class);
    }
}
