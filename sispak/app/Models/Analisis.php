<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analisis extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'analisis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'balita_id',
        'risiko_stunting_id',
        'cf_hasil',
    ];

    /**
     * Get the balita that owns the analisis.
     */
    public function balita()
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    /**
     * Get the risiko stunting that owns the analisis.
     */
    public function risikoStunting()
    {
        return $this->belongsTo(RisikoStunting::class, 'risiko_stunting_id');
    }

    /**
     * Get the detail analisis records associated with the analisis.
     */
    public function detailAnalisis()
    {
        return $this->hasMany(DetailAnalisis::class, 'analisis_id');
    }
}