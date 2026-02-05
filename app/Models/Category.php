<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //Una categoria té moltes tasques
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    //Per poder fer un insert massiu
    protected $fillable = ['name'];
}
