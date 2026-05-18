<?php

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
    Schema::create('lockers', function (Blueprint $table) {
        $table->id();
        $table->string('label'); // Contoh: Loker 01
        $table->string('status')->default('kosong'); // kosong / terisi
        $table->string('last_uid')->nullable(); // UID kartu terakhir yang scan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockers');
    }
};
