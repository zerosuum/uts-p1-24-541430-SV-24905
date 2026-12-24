<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskNote extends Model
{
    protected $primaryKey = 'task_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['body'];
}
