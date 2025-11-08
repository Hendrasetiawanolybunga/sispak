<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailAnalisis extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'detail_analisis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'analisis_id',
        'faktor_risiko_id',
    ];

    /**
     * Get the analisis that owns the detail analisis.
     */
    public function analisis()
    {
        return $this->belongsTo(Analisis::class, 'analisis_id');
    }

    /**
     * Get the faktor risiko that owns the detail analisis.
     */
    public function faktorRisiko()
    {
        return $this->belongsTo(FaktorRisiko::class, 'faktor_risiko_id');
    }
}