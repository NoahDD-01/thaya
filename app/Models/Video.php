<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    // category နေရာတွင် video_category_id သို့ ပြောင်းလဲသတ်မှတ်ပါ
    protected $fillable = [
        'title',
        'youtube_id',
        'video_category_id',
        'description',
        'author_name'
    ];

    /**
     * ဗီဒီယိုတစ်ခုသည် Category တစ်ခုနှင့်သာ သက်ဆိုင်သည့်အတွက်
     * Inverse Relationship (BelongsTo) ကို သတ်မှတ်ခြင်း။
     */
    public function category()
    {
        // VideoCategory model နှင့် video_category_id column မှတစ်ဆင့် ချိတ်ဆက်သည်
        return $this->belongsTo(VideoCategory::class, 'video_category_id');
    }
}
