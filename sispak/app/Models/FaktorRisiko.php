<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaktorRisiko extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'faktor_risiko';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'kode_faktor',
        'nama_faktor',
    ];

    /**
     * Get the risiko stunting records associated with the faktor risiko.
     */
    public function risikoStunting()
    {
        return $this->belongsToMany(RisikoStunting::class, 'faktor_risiko_stunting', 'faktor_risiko_id', 'risiko_stunting_id')
                    ->withPivot('bobot')
                    ->withTimestamps();
    }

    /**
     * Get the detail analisis records associated with the faktor risiko.
     */
    public function detailAnalisis()
    {
        return $this->hasMany(DetailAnalisis::class, 'faktor_risiko_id');
    }
}