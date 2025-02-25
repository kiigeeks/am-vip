<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'code',
        'description',
        'photo',
        'type',
        'status',
        'is_active',
        'category_id',
        'office_id',
        'created_at',
        'updated_at'
    ];

    public function product_category(){
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
    }

    public function product_galleries(){
        return $this->hasMany(ProductGallery::class);
    }

    public function office(){
        return $this->belongsTo(Office::class);
    }

    public function detail_transactions(){
        return $this->hasMany(DetailTransaction::class);
    }

    public function spesification(){
        return $this->hasOne(Specification::class);
    }
}
