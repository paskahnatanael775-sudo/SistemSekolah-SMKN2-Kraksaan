<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleMigration extends Model
{
    protected $table = 'schedule_migrations';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $guarded = ['id'];
}
