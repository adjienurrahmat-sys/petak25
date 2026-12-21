<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nomor telepon/WhatsApp pemesan, dipakai untuk konfirmasi pembayaran.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $t) {
            $t->string('telepon', 20)->nullable()->after('nama');
        });
    }
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $t) {
            $t->dropColumn('telepon');
        });
    }
};
