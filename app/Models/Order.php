<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $fillable = ['user_id','customer_last_name','customer_first_name','customer_middle_name','status','total'];
    protected $casts = ['total' => 'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function getCustomerFullNameAttribute(): string { return trim("{$this->customer_last_name} {$this->customer_first_name} {$this->customer_middle_name}"); }
}