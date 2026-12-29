<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evolution_settings', function (Blueprint $table) {
            $table->text('webhook_url')->nullable();
            $table->string('webhook_secret', 96)->nullable();
        });

        Schema::create('evolution_messages', function (Blueprint $table) {
            $table->id();
            $table->string('instance_name')->index();
            $table->string('message_id', 180);
            $table->string('remote_jid', 180)->index();
            $table->string('contact_name')->nullable();
            $table->longText('body')->nullable();
            $table->boolean('from_me')->default(false);
            $table->timestamp('sent_at')->index();
            $table->longText('payload')->nullable();
            $table->timestamps();
            $table->unique(['instance_name', 'message_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolution_messages');
        Schema::table('evolution_settings', function (Blueprint $table) {
            $table->dropColumn(['webhook_url', 'webhook_secret']);
        });
    }
};
