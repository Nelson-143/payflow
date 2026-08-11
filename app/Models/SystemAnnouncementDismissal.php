<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;

class SystemAnnouncementDismissal extends Model
{
    public $timestamps = false;

    protected $fillable = ['system_announcement_id', 'user_id', 'dismissed_at'];

    protected $casts = ['dismissed_at' => 'datetime'];
}
