<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('token_generation_settings', function (Blueprint $table) {
            $table->id('settingId');
            $table->decimal('defaultTokenValue', 10, 2);
            $table->string('academicSession', 50);
            $table->date('defaultExpiryDate');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_generation_settings');
    }
};
