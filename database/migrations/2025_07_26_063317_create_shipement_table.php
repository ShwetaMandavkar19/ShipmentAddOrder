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
        Schema::create('shipement', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name');
            $table->string('receiver_name');
            $table->string('delivery_address');
            $table->string('pickup_address');
            $table->float('weight');
            $table->enum('shipment_type',['Air','Road','Sea']);
            $table->float('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipement');
    }
};
