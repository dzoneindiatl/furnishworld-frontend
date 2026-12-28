<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReview extends Model
{
    use HasFactory;
    public $table = 'user_review';
    protected $fillable = [
        'product_id',
        'user_id',
        'name',
        'email',
        'title',
        'review',
        'rating',
        'image',
        'is_active',
        'is_deleted',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
