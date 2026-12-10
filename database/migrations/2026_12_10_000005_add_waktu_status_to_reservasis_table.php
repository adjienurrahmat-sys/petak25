<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mencatat jam sebenarnya tiap tahap pesanan (diterima / diproses / siap / selesai),
// diisi otomatis saat staf mengubah status.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $t) {
            $t->json('waktu_status')->nullable()->after('status');
        });
    }
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $t) {
            $t->dropColumn('waktu_status');
        });
    }
};
