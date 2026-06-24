<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('AR_orders', function (Blueprint $table) {
            $table->string('reservation_name')->nullable()->after('package_id');
            $table->string('phone_number')->nullable()->after('reservation_name');
            $table->text('address')->nullable()->after('phone_number');
        });
    }

    public function down(): void
    {
        Schema::table('AR_orders', function (Blueprint $table) {
            $table->dropColumn(['reservation_name', 'phone_number', 'address']);
        });
    }
};
