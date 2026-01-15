<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
       Schema::table('videos', function (Blueprint $table) {
            // youtube_id ရဲ့ နောက်မှာ category column ကို ထည့်မယ်
            // default 'All' ပေးထားတဲ့အတွက် ရှိပြီးသား video တွေမှာ အလိုအလျောက် ဖြည့်ပေးသွားပါမယ်
            $table->string('category')->default('All')->after('youtube_id');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            // ပြန်ဖျက်ချင်ရင် category column ကို ဖျက်မယ်
            $table->dropColumn('category');
        });
    }
};
