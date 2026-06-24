<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('AR_shows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2)->default(0);
            $table->integer('capacity')->nullable();
            $table->date('show_date')->nullable();
            $table->string('status')->default('Show');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('AR_shows');
    }
};
