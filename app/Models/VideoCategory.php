<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoCategory extends Model
{
    use HasFactory;

    // Database ထဲကို သိမ်းခွင့်ပြုမည့် column နာမည်
    protected $fillable = ['name'];

    /**
     * Category တစ်ခုအောက်မှာ ဗီဒီယိုအများကြီး ရှိနိုင်သည့်အတွက်
     * One-to-Many Relationship ကို သတ်မှတ်ခြင်း။
     */
    public function videos()
    {
        // Video model နှင့် video_category_id column မှတစ်ဆင့် ချိတ်ဆက်သည်
        return $this->hasMany(Video::class, 'video_category_id');
    }
}
