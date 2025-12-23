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
        Schema::table('detail_bahan_baku', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_bahan_baku', 'jumlah_satuan')) {
                $table->decimal('jumlah_satuan', 15, 2)->after('id_bahan_baku');
            }
            if (!Schema::hasColumn('detail_bahan_baku', 'satuan')) {
                $table->string('satuan', 50)->after('jumlah_satuan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_bahan_baku', function (Blueprint $table) {
            $table->dropColumn(['jumlah_satuan', 'satuan']);
        });
    }
};
