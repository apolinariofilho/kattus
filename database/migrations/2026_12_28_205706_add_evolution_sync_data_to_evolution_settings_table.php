<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evolution_settings', function (Blueprint $table) {
            $table->longText('instances_json')->nullable();
            $table->timestamp('synced_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('evolution_settings', function (Blueprint $table) {
            $table->dropColumn(['instances_json', 'synced_at']);
        });
    }
};
