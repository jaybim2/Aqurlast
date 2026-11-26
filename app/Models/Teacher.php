<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'teachers';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'slug',
        'peran',
        'mapel',
        'foto',
        'pesan',
        'sort_order',
        'is_visible',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    /**
     * Two-letter initials derived from the teacher/staff name for avatar fallback.
     */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama)) ?: [];
        $letters = array_map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)), array_slice($parts, 0, 2));

        return implode('', $letters) ?: 'GT';
    }
}

