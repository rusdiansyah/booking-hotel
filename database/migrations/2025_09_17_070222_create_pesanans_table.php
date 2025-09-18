<?php

use App\Models\Kamar;
use App\Models\User;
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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Kamar::class)->constrained();
            $table->foreignIdFor(User::class)->constrained();
            $table->date('Tanggal_mulai');
            $table->date('Tanggal_selesai');
            $table->enum('status',['Pesan','Pembayaran','CheckIn','CheckOut','Batal']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
