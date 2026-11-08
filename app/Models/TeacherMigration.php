<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherMigration extends Model
{
    protected $table = 'teacher_migrations';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $guarded = ['id'];
}
