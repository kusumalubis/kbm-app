<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('penderesan', function (Blueprint $table) {
            $table->integer('pengulangan')->default(1)->after('ayat_akhir_dideres');
        });
    }

    public function down(): void
    {
        Schema::table('penderesan', function (Blueprint $table) {
            $table->dropColumn('pengulangan');
        });
    }
};
