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
        Schema::table('tests', function (Blueprint $table) {
            $table->enum('template_type', ['standard', 'microbiology', 'narrative'])->default('standard')->after('category_id');
        });

        Schema::table('visit_tests', function (Blueprint $table) {
            $table->text('doctor_notes')->nullable()->after('status');
            $table->text('custom_diagnosis')->nullable()->after('doctor_notes');
            $table->json('microbiology_info')->nullable()->after('custom_diagnosis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn('template_type');
        });

        Schema::table('visit_tests', function (Blueprint $table) {
            $table->dropColumn(['doctor_notes', 'custom_diagnosis', 'microbiology_info']);
        });
    }
};
