<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'students';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kelas_id',
        'nama_lengkap',
        'slug',
        'foto',
        'instagram',
        'motto',
        'izin_tampil',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'izin_tampil' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * The class this student belongs to.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Two-letter initials derived from the student's full name for avatar fallback.
     */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama_lengkap)) ?: [];
        $letters = array_map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)), array_slice($parts, 0, 2));

        return implode('', $letters) ?: 'AQ';
    }
}

