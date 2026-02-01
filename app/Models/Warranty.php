<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    use HasFactory;

    protected $table = 'warranties';

    protected $fillable = [
        'repair_id',
        'component_name',
        'warranty_expiry_date'
    ];

    public function repair()
    {
        return $this->belongsTo(Repair::class);
    }
}
