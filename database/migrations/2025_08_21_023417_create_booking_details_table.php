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
     Schema::create('booking_details', function (Blueprint $table) {
        $table->id('detail_id');
        $table->unsignedBigInteger('booking_id');
        $table->string('service_name');
        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        $table->timestamps();

        // relasi ke bookings.booking_id (bukan bookings.id)
        $table->foreign('booking_id')
              ->references('booking_id')
              ->on('bookings')
              ->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
