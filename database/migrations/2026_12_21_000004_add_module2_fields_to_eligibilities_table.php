<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eligibilities', function (Blueprint $table) {
            $table->foreignId('criteriaId')
                ->nullable()
                ->after('financialId')
                ->constrained('selection_criteria', 'criteriaId')
                ->onDelete('set null');
            $table->string('semester')->nullable()->after('criteriaId');
            $table->string('screeningResult')->nullable()->after('semester');
            $table->text('screeningRemarks')->nullable()->after('screeningResult');

            $table->unsignedBigInteger('financialId')->nullable()->change();
            $table->unsignedBigInteger('verifiedBy')->nullable()->change();
            $table->date('verificationDate')->nullable()->change();
            $table->string('justification')->nullable()->change();
            $table->string('notificationStatus')->default('not_sent')->change();
            $table->date('notificationDate')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('eligibilities', function (Blueprint $table) {
            $table->dropForeign(['criteriaId']);
            $table->dropColumn(['criteriaId', 'semester', 'screeningResult', 'screeningRemarks']);
        });
    }
};
