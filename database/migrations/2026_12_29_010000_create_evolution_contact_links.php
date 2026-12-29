<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evolution_contact_links', function (Blueprint $table) {
            $table->id();
            $table->string('instance_name', 80);
            $table->string('remote_jid', 160);
            $table->unsignedInteger('person_id');
            $table->timestamps();
            $table->unique(['instance_name', 'remote_jid'], 'evolution_contact_links_conversation_unique');
            $table->foreign('person_id')->references('id')->on('persons')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolution_contact_links');
    }
};
