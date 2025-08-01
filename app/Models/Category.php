<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable = [
        'name',
        'type',
        'user_id',
    ];

    /**
     * Mendapatkan user yang memiliki kategori ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan semua transaksi dalam kategori ini.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
