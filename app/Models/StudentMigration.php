<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentMigration extends Model
{
    protected $table = 'student_migrations';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $guarded = ['id'];
}
