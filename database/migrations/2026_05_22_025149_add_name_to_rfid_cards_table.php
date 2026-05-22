<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameToRfidCardsTable extends Migration
{
    public function up(): void
    {
        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->string('name')->nullable()->after('uid');
        });
    }

    public function down(): void
    {
        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
}