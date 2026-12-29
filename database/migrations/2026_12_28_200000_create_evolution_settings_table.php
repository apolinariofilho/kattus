<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('evolution_settings')) return;
        Schema::create('evolution_settings', function (Blueprint $table) {
            $table->id();
            $table->text('server_url')->nullable();
            $table->text('api_key_encrypted')->nullable();
            $table->string('connection_status')->default('disconnected');
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('evolution_settings'); }
};
