<?php

namespace App\Models;
use App\Models\Section;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable=['id','product_name','description','section_id'];

    public function section(){
        return $this->belongsTo(Section::class);
    }
}
