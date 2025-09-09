<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Cek apakah kolom sudah ada sebelum menambah
            if (!Schema::hasColumn('bookings', 'hotel_id')) {
                $table->foreignId('hotel_id')->nullable()->constrained('hotels')->onDelete('set null');
            } else {
                // Tambahkan foreign key jika belum ada
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('set null');
            }

            if (!Schema::hasColumn('bookings', 'with_hotel')) {
                $table->boolean('with_hotel')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'hotel_id')) {
                $table->dropForeign(['hotel_id']);
                $table->dropColumn('hotel_id');
            }
            if (Schema::hasColumn('bookings', 'with_hotel')) {
                $table->dropColumn('with_hotel');
            }
        });
    }
};

