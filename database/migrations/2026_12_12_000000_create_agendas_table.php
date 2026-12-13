<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('agendas', function (Blueprint $t) {
            $t->id('id_agenda');
            $t->string('gambar');
            $t->string('nama_kegiatan', 150);
            $t->date('tanggal_kegiatan');
            $t->string('lokasi', 150);
            $t->string('penyelenggara', 100);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('agendas'); }
};
