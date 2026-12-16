<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penerbit extends Model
{
    use HasFactory;

    protected $table = 'penerbit';

    protected $fillable = ['nama', 'email', 'telepon', 'alamat'];

    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'penerbit_id');
    }
}
