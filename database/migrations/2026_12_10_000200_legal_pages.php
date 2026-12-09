<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        \App\Support\LegalPages::sync();
        \Illuminate\Support\Facades\Cache::forget('settings');
    }

    public function down(): void {}
};
