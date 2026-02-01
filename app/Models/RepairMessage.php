<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepairMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_id',
        'sender',
        'message',
        'image_path',
    ];

    /* =====================
     | Relationships
     ===================== */

    public function repair()
    {
        return $this->belongsTo(Repair::class);
    }
}
