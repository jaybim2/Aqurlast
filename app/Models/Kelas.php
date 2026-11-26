<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'classes';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'slug',
        'jurusan',
        'nomor',
        'tema',
        'theme_code',
        'primary_color',
        'secondary_color',
        'accent_color',
        'background_color',
        'text_color',
        'font_heading',
        'font_body',
        'card_style',
        'animation',
        'tagline',
        'foto_kelas',
        'pesan_wali_kelas',
        'wali_kelas',
        'is_visible',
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
            'nomor' => 'integer',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Students belonging to this class.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'kelas_id')->orderBy('sort_order');
    }
}

