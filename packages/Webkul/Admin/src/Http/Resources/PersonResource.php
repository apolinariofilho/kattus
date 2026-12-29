<?php

namespace Webkul\Admin\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PersonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $avatarUrl = null;
        if ($request->is('admin/leads/get*') && $this->resource && auth()->check()) {
            $link = \Illuminate\Support\Facades\DB::table('evolution_contact_links as contact')
                ->join('evolution_instances as instance', 'instance.instance_name', '=', 'contact.instance_name')
                ->join('evolution_instance_users as access', 'access.instance_id', '=', 'instance.id')
                ->where('contact.person_id', $this->id)
                ->where('access.user_id', auth()->id())
                ->where('instance.is_active', true)
                ->select('contact.instance_name', 'contact.remote_jid')
                ->first();

            if ($link) {
                try {
                    $profile = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)
                        ->participantProfiles($link->instance_name, [['id' => $link->remote_jid, 'phoneNumber' => $link->remote_jid]]);
                    $avatarUrl = $profile[0]['picture_url'] ?? null;
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'avatar_url'      => $avatarUrl,
            'emails'          => $this->emails,
            'contact_numbers' => $this->contact_numbers,
            'organization'    => new OrganizationResource($this->organization),
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}
