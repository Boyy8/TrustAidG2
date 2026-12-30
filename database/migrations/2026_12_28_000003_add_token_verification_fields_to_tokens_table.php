<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tokens', function (Blueprint $table) {
            $table->string('approvalStatus')->default('approved');
            $table->foreignId('verifiedBy')
                ->nullable()
                ->constrained('users', 'userId')
                ->nullOnDelete();
            $table->dateTime('verificationDate')->nullable();
            $table->string('notificationStatus')->default('sent');
            $table->dateTime('notificationDate')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tokens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verifiedBy');
            $table->dropColumn([
                'approvalStatus',
                'verificationDate',
                'notificationStatus',
                'notificationDate',
            ]);
        });
    }
};
