<?php

use App\Models\Pembayaran;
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
        Schema::create('chek_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Pembayaran::class)->constrained();
            $table->string('nomor_kamar',10);
            $table->dateTime('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chek_ins');
    }
};
