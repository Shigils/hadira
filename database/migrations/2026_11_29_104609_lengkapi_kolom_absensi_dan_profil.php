<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penggunas', function (Blueprint $table): void {
            $table->unique('email');
            $table->string('departemen', 80)->nullable()->after('telepon');
            $table->string('posisi', 80)->nullable()->after('departemen');
            $table->date('tanggal_lahir')->nullable()->after('posisi');
            $table->string('jenis_kelamin', 20)->nullable()->after('tanggal_lahir');
            $table->string('alamat')->nullable()->after('jenis_kelamin');
            $table->rememberToken()->after('aktif');
        });

        Schema::table('penjadwalan_penggunas', function (Blueprint $table): void {
            $table->string('catatan')->nullable()->after('tanggal');
            $table->unique(['pengguna_id', 'tanggal']);
        });

        Schema::table('kehadirans', function (Blueprint $table): void {
            $table->string('catatan')->nullable()->change();
            $table->timestamp('waktu_keluar')->nullable()->change();
            $table->string('lokasi_masuk')->nullable()->change();
            $table->string('lokasi_keluar')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kehadirans', function (Blueprint $table): void {
            $table->string('catatan')->nullable(false)->change();
            $table->timestamp('waktu_keluar')->nullable(false)->change();
            $table->string('lokasi_masuk')->nullable(false)->change();
            $table->string('lokasi_keluar')->nullable(false)->change();
        });

        Schema::table('penjadwalan_penggunas', function (Blueprint $table): void {
            $table->dropUnique(['pengguna_id', 'tanggal']);
            $table->dropColumn('catatan');
        });

        Schema::table('penggunas', function (Blueprint $table): void {
            $table->dropUnique(['email']);
            $table->dropColumn([
                'departemen',
                'posisi',
                'tanggal_lahir',
                'jenis_kelamin',
                'alamat',
                'remember_token',
            ]);
        });
    }
};
