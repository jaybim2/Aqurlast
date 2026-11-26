<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'galleries';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'deskripsi',
        'cover',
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
            'sort_order' => 'integer',
        ];
    }

    /**
     * Photos belonging to this gallery.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class, 'gallery_id')->orderBy('sort_order');
    }
}

