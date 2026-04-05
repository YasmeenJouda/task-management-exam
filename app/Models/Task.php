<?php
namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
class Task extends Model {
    use SoftDeletes;
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'status'];
    public function category() { return $this->belongsTo(Category::class); }
    public function user() { return $this->belongsTo(\App\Models\User::class); }
}
