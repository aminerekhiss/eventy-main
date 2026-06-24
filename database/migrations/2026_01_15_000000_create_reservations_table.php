<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('AR_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('AR_users');
            $table->foreignId('event_id')->nullable()->constrained('AR_events');
            $table->foreignId('show_id')->nullable()->constrained('AR_shows');
            $table->integer('no_of_people')->default(1);
            $table->date('booking_date')->nullable();
            $table->integer('total_price')->default(0);
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('AR_reservations');
    }
};
