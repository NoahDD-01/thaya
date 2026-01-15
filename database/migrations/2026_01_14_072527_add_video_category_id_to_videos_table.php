<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('videos', function (Blueprint $table) {
            // ရှိပြီးသား category (string) column ကို ဖျက်မယ်
            if (Schema::hasColumn('videos', 'category')) {
                $table->dropColumn('category');
            }
            // video_category_id column အသစ်ထည့်ပြီး ချိတ်ဆက်မယ်
            $table->foreignId('video_category_id')->constrained('video_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            //
        });
    }
};
