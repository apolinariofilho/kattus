<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('evolution_conversation_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('instance_name');
            $table->string('remote_jid');
            $table->unsignedBigInteger('assigned_user_id');
            $table->timestamps();
            $table->unique(['instance_name', 'remote_jid'], 'evolution_conversation_unique');
        });
    }
    public function down(): void { Schema::dropIfExists('evolution_conversation_assignments'); }
};
