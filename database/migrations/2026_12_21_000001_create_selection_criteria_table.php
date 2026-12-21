<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('selection_criteria', function (Blueprint $table) {
            $table->id('criteriaId');
            $table->string('semester');
            $table->decimal('maxFamilyIncome', 10, 2)->nullable();
            $table->decimal('minCgpa', 3, 2)->nullable();
            $table->string('zakatRule')->default('any');
            $table->string('scholarshipRule')->default('any');
            $table->string('ptptnRule')->default('any');
            $table->foreignId('createdBy')->constrained('users', 'userId')->onDelete('cascade');
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selection_criteria');
    }
};
