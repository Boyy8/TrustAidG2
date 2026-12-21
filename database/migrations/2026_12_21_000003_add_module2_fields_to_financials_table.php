<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('financials', function (Blueprint $table) {
            $table->decimal('familyIncome', 10, 2)->nullable()->change();
            $table->boolean('zakatStatus')->default(false)->after('financialAid');
            $table->boolean('scholarshipStatus')->default(false)->after('zakatStatus');
            $table->boolean('ptptnStatus')->default(false)->after('scholarshipStatus');
        });
    }

    public function down(): void
    {
        Schema::table('financials', function (Blueprint $table) {
            $table->dropColumn(['zakatStatus', 'scholarshipStatus', 'ptptnStatus']);
            $table->decimal('familyIncome', 10, 2)->nullable(false)->change();
        });
    }
};
