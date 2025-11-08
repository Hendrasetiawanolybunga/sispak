<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'balita';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_balita',
        'alamat',
        'nomor_telp',
    ];

    /**
     * Get the analisis records associated with the balita.
     */
    public function analisis()
    {
        return $this->hasMany(Analisis::class, 'balita_id');
    }
}