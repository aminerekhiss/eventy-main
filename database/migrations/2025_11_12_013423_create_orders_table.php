<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('AR_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('AR_users');
            $table->foreignId('package_id')->constrained('AR_packages');
            $table->integer('no_of_people');
            $table->string('items');
            $table->date('booking_date');
            $table->integer('total_price');
            $table->string('status');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('AR_orders');
    }
};
