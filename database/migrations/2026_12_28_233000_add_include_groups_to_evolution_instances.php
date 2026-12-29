<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('evolution_instances', 'include_groups')) {
            Schema::table('evolution_instances', function (Blueprint $table) {
                $table->boolean('include_groups')->default(false);
            });
        }

        if (Schema::hasTable('evolution_messages')) {
            DB::table('evolution_messages')->where('remote_jid', 'like', '%@g.us')->delete();
        }
        if (Schema::hasTable('evolution_webhook_events')) {
            $events = DB::table('evolution_webhook_events')->where('event_name', 'like', '%MESSAGES_UPSERT%')->get(['id', 'payload']);
            foreach ($events as $event) {
                $payload = json_decode($event->payload ?? '', true) ?: [];
                $data = $payload['data'] ?? [];
                $items = isset($data[0]) ? $data : [$data];
                $isGroupEvent = collect($items)->contains(function ($item) {
                    $key = is_array($item) ? ($item['key'] ?? []) : [];
                    return str_ends_with((string) ($key['remoteJid'] ?? ''), '@g.us') || str_ends_with((string) ($key['remoteJidAlt'] ?? ''), '@g.us');
                });
                if ($isGroupEvent) DB::table('evolution_webhook_events')->where('id', $event->id)->delete();
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('evolution_instances', 'include_groups')) {
            Schema::table('evolution_instances', function (Blueprint $table) {
                $table->dropColumn('include_groups');
            });
        }
    }
};
