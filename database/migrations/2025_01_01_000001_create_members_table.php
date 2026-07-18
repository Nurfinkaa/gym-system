<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('kode_member', 20)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->unique()->nullable();
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->date('tanggal_daftar');
            $table->date('tanggal_expired')->nullable();
            $table->enum('jenis_membership', ['harian', 'bulanan', 'tahunan'])->default('bulanan');
            $table->enum('status', ['aktif', 'nonaktif', 'expired'])->default('aktif');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'tanggal_expired']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
