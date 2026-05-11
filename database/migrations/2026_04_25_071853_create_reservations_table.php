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
                Schema::create('reservations', function (Blueprint $table) {
                    $table->id();
                    $table->string('customer_name');
                    $table->string('phone')->nullable();
                    $table->date('reserved_date');
                    $table->time('reserved_time');
                    $table->string('notes')->nullable();
                    $table->enum('status', [
                        'pending',
                        'confirmed',
                        'done',
                        'cancelled'
                    ])->default('pending');
                    $table->timestamps();
                });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
