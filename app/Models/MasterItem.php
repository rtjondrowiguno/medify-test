<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function kategori(): BelongsToMany
    {
        return $this->belongsToMany(
            Kategori::class,
            'kategori_items',
            'id_item',
            'id_kategori'
        );
    }
}
