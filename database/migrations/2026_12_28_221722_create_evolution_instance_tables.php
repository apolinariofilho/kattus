<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evolution_instances', function (Blueprint $table) {
            $table->id();
            $table->string('instance_name')->unique();
            $table->string('connection_status')->default('created');
            $table->longText('qr_code')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
        Schema::create('evolution_instance_users', function (Blueprint $table) {
            $table->unsignedBigInteger('instance_id');
            $table->unsignedBigInteger('user_id');
            $table->primary(['instance_id', 'user_id']);
        });
        Schema::create('evolution_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name')->index();
            $table->string('instance_name')->nullable()->index();
            $table->string('remote_id')->nullable()->index();
            $table->longText('payload');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolution_webhook_events');
        Schema::dropIfExists('evolution_instance_users');
        Schema::dropIfExists('evolution_instances');
    }
};
