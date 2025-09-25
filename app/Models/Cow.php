<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cow extends Model
{
    use HasFactory;

    protected $fillable = ['kode_sapi', 'pemilik', 'status_pmk', 'foto'];

    // Relasi ke pemeriksaan kesehatan
    public function checkups()
    {
        return $this->hasMany(Checkup::class);
    }
    
    /**
     * Accessor untuk mendapatkan URL foto sapi
     */
    public function getFotoUrlAttribute()
{
    if ($this->foto) {
        return url('storage/cows/' . $this->foto);
    }
    return asset('images/default-cow.png');
}
    
    /**
     * Mutator untuk mengatur nama file foto
     */
    public function setFotoAttribute($value)
    {
        if ($value) {
            $this->attributes['foto'] = $value;
        }
    }
}