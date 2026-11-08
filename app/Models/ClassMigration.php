<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMigration extends Model
{
    protected $table = 'class_migrations';

    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $guarded = ['id'];
}
