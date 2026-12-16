<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('penerbit', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->nullable()->unique();
            $table->string('telepon', 30)->nullable();
            $table->string('alamat')->nullable();
            $table->timestamps();
            $table->index('nama');
        });

        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('nomor_anggota')->unique();
            $table->string('nama');
            $table->string('email')->nullable()->unique();
            $table->string('telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_daftar')->useCurrent();
            $table->timestamps();
            $table->index('nama');
        });

        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('judul');
            $table->string('penulis');
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('penerbit_id')->constrained('penerbit')->restrictOnDelete();
            $table->unsignedSmallInteger('tahun_terbit')->nullable();
            $table->string('bahasa', 50)->default('Indonesia');
            $table->unsignedInteger('stok')->default(0);
            $table->string('sampul')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->index(['judul', 'penulis']);
        });

        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('tanggal_pinjam');
            $table->string('status')->default('dipinjam')->index();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index(['anggota_id', 'status']);
        });

        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->foreignId('buku_id')->constrained('buku')->restrictOnDelete();
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();
            $table->unsignedInteger('denda')->default(0);
            $table->timestamps();
            $table->index(['buku_id', 'tanggal_kembali']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('buku');
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('penerbit');
        Schema::dropIfExists('kategori');
    }
};
