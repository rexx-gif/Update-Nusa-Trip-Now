<?php

// ...modify_foreign_key_on_bookings_table.php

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
    Schema::table('bookings', function (Blueprint $table) {
        // 1. Hapus foreign key lama
        $table->dropForeign(['tour_id']);
    });

    Schema::table('bookings', function (Blueprint $table) {
        // 2. Ubah kolom menjadi nullable (jika perlu)
        $table->unsignedBigInteger('tour_id')->nullable()->change();

        // 3. Tambahkan foreign key baru
        $table->foreign('tour_id')
              ->references('id')
              ->on('tours')
              ->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Sesuaikan bagian down jika diperlukan
            $table->dropForeign(['tour_id']);
            $table->unsignedBigInteger('tour_id')->nullable(false)->change();
        });
    }
};
