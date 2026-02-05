<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //Una tasca pertany a una categoria
    public function category(){
        return $this->belongsTo(Category::class);
    }
    
    //Per poder fer un insert massiu
    protected $fillable = ['name', 'category_id'];
}
