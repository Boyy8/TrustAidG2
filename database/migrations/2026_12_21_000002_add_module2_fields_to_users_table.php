<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('fullName')->nullable()->after('userName');
            $table->decimal('cgpa', 3, 2)->nullable()->after('matricNo');
            $table->text('address')->nullable()->after('cgpa');
            $table->string('bankName')->nullable()->after('address');
            $table->text('bankAccountNumber')->nullable()->after('bankName');
            $table->boolean('mustChangePassword')->default(false)->after('bankAccountNumber');
            $table->timestamp('profileCompletedAt')->nullable()->after('mustChangePassword');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'fullName',
                'cgpa',
                'address',
                'bankName',
                'bankAccountNumber',
                'mustChangePassword',
                'profileCompletedAt',
            ]);
        });
    }
};
