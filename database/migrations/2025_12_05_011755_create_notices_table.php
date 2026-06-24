<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('AR_notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('notice_date');
            $table->string('status')->default('Show');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('AR_notices');
    }
};
