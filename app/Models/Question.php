<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = ['assessment_id', 'no', 'teks', 'opsi', 'jawaban', 'dimensi', 'aktif'];

    protected $casts = ['opsi' => 'array', 'aktif' => 'boolean'];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /** Opsi sebagai array pasangan [kode, teks] */
    public function opsiList(): array
    {
        return is_array($this->opsi) ? $this->opsi : [];
    }
}
