<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('caption')->nullable();
            $table->boolean('is_illustration')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
        Schema::table('products', fn (Blueprint $t) => $t->string('video_title')->nullable()->after('video_url'));
        Schema::table('guides', fn (Blueprint $t) => $t->string('video_title')->nullable()->after('video_url'));
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('video_title'));
        Schema::table('guides', fn (Blueprint $t) => $t->dropColumn('video_title'));
    }
};
