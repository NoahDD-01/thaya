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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // ဗီဒီယို ခေါင်းစဉ်
            $table->string('youtube_id');      // YouTube ID (ဥပမာ - dQw4w9WgXcQ)
            $table->text('description')->nullable(); // အကြောင်းအရာ
            $table->string('author_name')->default('Admin'); // တင်တဲ့သူအမည်
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
