<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Analisis;

class RisikoStunting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'risiko_stunting';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'kode_risiko',
        'nama_risiko',
        'deskripsi',
        'solusi',
    ];

    /**
     * Get the faktor risiko records associated with the risiko stunting.
     */
    public function faktorRisiko()
    {
        return $this->belongsToMany(FaktorRisiko::class, 'faktor_risiko_stunting', 'risiko_stunting_id', 'faktor_risiko_id')
                    ->withPivot('bobot')
                    ->withTimestamps();
    }

    /**
     * Get the analisis records associated with the risiko stunting.
     */
    public function analisis()
    {
        return $this->hasMany(Analisis::class, 'risiko_stunting_id');
    }
}