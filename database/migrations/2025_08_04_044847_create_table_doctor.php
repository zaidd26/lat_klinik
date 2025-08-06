<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dokter', 50);
            $table->string('gelar_an', 20);
            $table->string('gelar_belakang', 20);
            $table->string('spesialis', 20);
            $table->enum('JK', ['L', 'P']);
            $table->string('alamat');
            $table->string('telepon', 15);
            $table->enum('agama', ['I', 'K', 'P', 'B', 'H', 'A']);
            $table->string('foto');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('doctors');
    }
};