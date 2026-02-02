<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Task extends Model
{
    protected $keytype = 'string';
    public $incrementing = false;
    protected $primaryKey = 'task_id';

    protected $fillable=[
        'name',
        'description',
        'priority'
    ];

    protected static function boot(){
    parent::boot();

    static::creating(function ($model){
    $model->task_id = (string) Str::uuid();
    });
    }
}
