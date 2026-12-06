<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('import_batches', function (Blueprint $table) {
            $table->json('kolom_json')->nullable();
        });

        Schema::table('kehadirans', function (Blueprint $table) {
            $table->json('data_json')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kehadirans', function (Blueprint $table) {
            $table->dropColumn('data_json');
        });

        Schema::table('import_batches', function (Blueprint $table) {
            $table->dropColumn('kolom_json');
        });
    }
};
