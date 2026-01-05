<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // نام جدول اگه با اسم مدل فرق داره (اختیاری، بیشتر پروژه‌ها اینو دارن)
    protected $table = 'carts';

    // فیلدهای قابل پر کردن با mass assignment
    protected $fillable = [
        'user_id',      // اگر کاربر لاگین باشه
        'session_id',   // اگر کاربر مهمان باشه
        'product_id',
        'quantity',
        'price',        // قیمت محصول در لحظه اضافه شدن (برای جلوگیری از تغییر قیمت بعدی)
        'attributes',   // مثلاً رنگ، سایز، گارانتی و ... (به صورت JSON ذخیره می‌شه)
    ];

    // بعضی فیلدها رو به صورت آرایه/JSON خودکار تبدیل کنه
    protected $casts = [
        'attributes' => 'array',
    ];

    // رابطه با کاربر (برای کاربران لاگین‌شده)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // رابطه با محصول
// app/Models/Cart.php
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }


    // اسکوپ برای گرفتن سبد خرید کاربر فعلی (لاگین‌شده یا مهمان)
    public function scopeCurrentUser($query)
    {
        if (auth()->check()) {
            return $query->where('user_id', auth()->id());
        }

        return $query->where('session_id', session()->getId());
    }

    // محاسبه قیمت کل این آیتم
    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price;
    }
}
