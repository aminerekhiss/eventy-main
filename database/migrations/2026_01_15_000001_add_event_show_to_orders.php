<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::table('AR_orders', function (Blueprint $table) {
            
            $table->foreignId('package_id')->nullable()->change();

            
            if (!Schema::hasColumn('AR_orders', 'event_id')) {
                $table->foreignId('event_id')->nullable()->after('package_id')->constrained('AR_events');
            }
            if (!Schema::hasColumn('AR_orders', 'show_id')) {
                $table->foreignId('show_id')->nullable()->after('event_id')->constrained('AR_shows');
            }
        });
    }

    
    public function down(): void
    {
        Schema::table('AR_orders', function (Blueprint $table) {
            if (Schema::hasColumn('AR_orders', 'show_id')) {
                $table->dropConstrainedForeignId('show_id');
            }
            if (Schema::hasColumn('AR_orders', 'event_id')) {
                $table->dropConstrainedForeignId('event_id');
            }
            // make package_id non-nullable again is left to manual adjustment if needed
        });
    }
};
