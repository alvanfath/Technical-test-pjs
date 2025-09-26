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
        Schema::create('tr_pesanan_jual', function (Blueprint $table) {
            $table->char('pjl_id', 12)->primary();
            $table->date('pjl_tanggal');
            $table->char('pjl_gud_id', 3);
            $table->char('pjl_cus_id', 5);
            $table->char('pjl_cus_is_member', 1);
            $table->text('pjl_catatan');
            $table->char('pjl_void', 1);
            $table->char('pjl_create_user', 6);
            $table->timestamp('pjl_created_at');
            $table->timestamp('PJL_update_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_pesanan_jual');
    }
};
