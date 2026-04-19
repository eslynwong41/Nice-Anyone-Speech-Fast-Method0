<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'language',
        'description',
        'status',
        'admin_id',
    ];

    public function logs()
    {
        return $this->hasMany(AnnouncementLog::class);
    }
}
