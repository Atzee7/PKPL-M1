<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checkup extends Model
{
    use HasFactory;

    protected $fillable = ['cow_id', 'status_pmk', 'gejala'];

    protected $casts = [
        'gejala' => 'array', // otomatis ubah JSON <-> array
    ];

    public function cow()
    {
        return $this->belongsTo(Cow::class);
    }
}
