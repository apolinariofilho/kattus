<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evolution_message_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('instance_name', 80);
            $table->string('remote_jid', 160);
            $table->unsignedBigInteger('last_read_id')->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'instance_name', 'remote_jid'], 'evolution_message_reads_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolution_message_reads');
    }
};
