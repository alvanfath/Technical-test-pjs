<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dt_pesanan_jual', function (Blueprint $table) {
            $table->char('dpjl_id', 12)->primary();
            $table->char('dpjl_pjl_id', 12);
            $table->char('dpjl_prd_id', 9);
            $table->double('dpjl_qty')->default(2);
            $table->decimal('dpjl_harga_sblm_disc', 28, 2)->default(0);
            $table->decimal('dpjl_disc', 28, 2)->default(2);
            $table->timestamp('dpjl_created_at');
            $table->timestamp('dPJL_update_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dt_pesanan_jual');
    }
};
