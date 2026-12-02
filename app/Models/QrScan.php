<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrScan extends Model
{
    protected $table = 'qr_scans';

    protected $fillable = ['label', 'points_to', 'scanned_at', 'trusted'];

    protected $casts = ['scanned_at' => 'datetime', 'trusted' => 'boolean'];
}
