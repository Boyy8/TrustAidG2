<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('matricNo')->nullable()->unique()->after('userPhoneNumber');
        $table->boolean('isActive')->default(false)->after('matricNo');
        $table->string('activationToken', 64)->nullable()->unique()->after('isActive');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['matricNo', 'isActive', 'activationToken']);
    });
}
};
