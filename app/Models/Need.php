<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Need extends Model
{
    //
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'is_completed',
        'due_date',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date',
    ];

    /**
     * Scope sebuah query untuk hanya menyertakan kebutuhan yang sudah selesai.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted(Builder $query): Builder
    {
        // Menambahkan klausa where('is_completed', true) ke query
        return $query->where('is_completed', true);
    }

    /**
     * Scope sebuah query untuk hanya menyertakan kebutuhan yang masih tertunda.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending(Builder $query): Builder
    {
        // Menambahkan klausa where('is_completed', false) ke query
        return $query->where('is_completed', false);
    }

    // Definisikan relasi ke User di sini jika perlu
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor untuk mendapatkan status kebutuhan (Selesai/Tertunda).
     * Dipanggil dengan: $need->status
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_completed ? 'Selesai' : 'Tertunda',
        );
    }
    
    /**
     * Mutator untuk mengubah format nama kebutuhan menjadi Title Case sebelum disimpan.
     * Bekerja otomatis saat menyimpan.
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::title($value),
        );
    }
}