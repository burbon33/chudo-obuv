<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = ['category_id','subcategory_id','manufacturer_id','name','image_path','composition','description','price'];
    protected $casts = ['price' => 'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }
    public function subcategory() { return $this->belongsTo(Subcategory::class); }
    public function manufacturer() { return $this->belongsTo(Manufacturer::class); }
    public function sizes() { return $this->hasMany(ProductSize::class); }

    public function getTotalQuantityAttribute(): int {
        return (int) $this->sizes->sum('quantity');
    }

    public function getImageUrlAttribute(): string {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }
        return asset('img/placeholder.png');
    }
}