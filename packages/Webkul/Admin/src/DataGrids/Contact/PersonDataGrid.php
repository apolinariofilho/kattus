<?php

namespace Webkul\Admin\DataGrids\Contact;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\Contact\Repositories\OrganizationRepository;
use Webkul\DataGrid\DataGrid;

class PersonDataGrid extends DataGrid
{
    /**
     * Create a new class instance.
     *
     * @return void
     */
    public function __construct(protected OrganizationRepository $organizationRepository) {}

    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('persons')
            ->addSelect(
                'persons.id',
                'persons.name as person_name',
                'persons.emails',
                'persons.contact_numbers',
                'organizations.name as organization',
                'organizations.id as organization_id'
            )
            ->selectSub(function ($query) {
                $query->from('evolution_contact_links')
                    ->select('instance_name')
                    ->whereColumn('person_id', 'persons.id')
                    ->orderByDesc('id')
                    ->limit(1);
            }, 'whatsapp_instance')
            ->selectSub(function ($query) {
                $query->from('evolution_contact_links')
                    ->select('remote_jid')
                    ->whereColumn('person_id', 'persons.id')
                    ->orderByDesc('id')
                    ->limit(1);
            }, 'whatsapp_jid')
            ->leftJoin('organizations', 'persons.organization_id', '=', 'organizations.id');

        if ($userIds = bouncer()->getAuthorizedUserIds()) {
            $queryBuilder->where(function ($query) use ($userIds) {
                $query->whereIn('persons.user_id', $userIds)
                    ->orWhereExists(function ($linked) {
                        $linked->selectRaw('1')
                            ->from('evolution_contact_links as contact_link')
                            ->join('evolution_instances as channel', 'channel.instance_name', '=', 'contact_link.instance_name')
                            ->join('evolution_instance_users as channel_user', 'channel_user.instance_id', '=', 'channel.id')
                            ->whereColumn('contact_link.person_id', 'persons.id')
                            ->where('channel_user.user_id', auth()->id())
                            ->where('channel.is_active', true);
                    });
            });
        }

        $this->addFilter('id', 'persons.id');
        $this->addFilter('person_name', 'persons.name');
        $this->addFilter('organization', 'organizations.name');

        return $queryBuilder;
    }

    /**
     * Add columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index'      => 'id',
            'label'      => trans('admin::app.contacts.persons.index.datagrid.id'),
            'type'       => 'integer',
            'filterable' => true,
            'sortable'   => true,
            'searchable' => true,
        ]);

        $this->addColumn([
            'index'      => 'person_name',
            'label'      => trans('admin::app.contacts.persons.index.datagrid.name'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'searchable' => true,
            'closure'    => function ($row) {
                [$bgColorClass, $textColorClass] = $this->generateRandomColorClasses();

                $nameParts = preg_split('/\s+/u', trim((string) $row->person_name), -1, PREG_SPLIT_NO_EMPTY);

                $sortName = '';

                if (count($nameParts) >= 2) {
                    $sortName = mb_substr($nameParts[0], 0, 1).mb_substr($nameParts[1], 0, 1);
                } elseif (count($nameParts) === 1) {
                    $sortName = mb_substr($nameParts[0], 0, 2);
                }

                $picture = null;
                if ($row->whatsapp_instance && $row->whatsapp_jid) {
                    try {
                        $profile = app(\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class)
                            ->participantProfiles($row->whatsapp_instance, [['id' => $row->whatsapp_jid, 'phoneNumber' => $row->whatsapp_jid]]);
                        $picture = $profile[0]['picture_url'] ?? null;
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }

                $initials = e(mb_strtoupper($sortName));
                $avatar = "<span class='$bgColorClass $textColorClass flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm'>".$initials."</span>";
                if ($picture && filter_var($picture, FILTER_VALIDATE_URL)) {
                    $avatar = "<span class='relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full $bgColorClass $textColorClass text-sm'>".$initials
                        ."<img class='absolute inset-0 h-9 w-9 rounded-full object-cover' src='".e($picture)."' alt='' loading='lazy' onerror='this.remove()'></span>";
                }

                return "<div class='flex items-center gap-3'>
                            $avatar
                            <p class='text-sm text-black dark:bg-gray-900 dark:text-gray-300'>".e($row->person_name)."</p>
                        </div>";
            },
        ]);

        $this->addColumn([
            'index'      => 'emails',
            'label'      => trans('admin::app.contacts.persons.index.datagrid.emails'),
            'type'       => 'string',
            'sortable'   => false,
            'filterable' => true,
            'searchable' => true,
            'closure'    => function ($row) {
                return collect(json_decode($row->emails, true) ?? [])->pluck('value')->join(', ');
            },
        ]);

        $this->addColumn([
            'index'      => 'contact_numbers',
            'label'      => trans('admin::app.contacts.persons.index.datagrid.contact-numbers'),
            'type'       => 'string',
            'sortable'   => true,
            'filterable' => true,
            'searchable' => true,
            'closure'    => fn ($row) => collect(json_decode($row->contact_numbers, true) ?? [])->pluck('value')->join(', '),
        ]);

        $this->addColumn([
            'index'              => 'organization',
            'label'              => trans('admin::app.contacts.persons.index.datagrid.organization-name'),
            'type'               => 'string',
            'searchable'         => true,
            'filterable'         => true,
            'sortable'           => true,
            'filterable_type'    => 'searchable_dropdown',
            'filterable_options' => [
                'repository' => OrganizationRepository::class,
                'column'     => [
                    'label' => 'name',
                    'value' => 'name',
                ],
            ],
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('contacts.persons.view')) {
            $this->addAction([
                'icon'   => 'icon-eye',
                'title'  => trans('admin::app.contacts.persons.index.datagrid.view'),
                'method' => 'GET',
                'url'    => function ($row) {
                    return route('admin.contacts.persons.view', $row->id);
                },
            ]);
        }

        if (bouncer()->hasPermission('contacts.persons.edit')) {
            $this->addAction([
                'icon'   => 'icon-edit',
                'title'  => trans('admin::app.contacts.persons.index.datagrid.edit'),
                'method' => 'GET',
                'url'    => function ($row) {
                    return route('admin.contacts.persons.edit', $row->id);
                },
            ]);
        }

        if (bouncer()->hasPermission('contacts.persons.delete')) {
            $this->addAction([
                'icon'   => 'icon-delete',
                'title'  => trans('admin::app.contacts.persons.index.datagrid.delete'),
                'method' => 'DELETE',
                'url'    => function ($row) {
                    return route('admin.contacts.persons.delete', $row->id);
                },
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        if (bouncer()->hasPermission('contacts.persons.delete')) {
            $this->addMassAction([
                'icon'   => 'icon-delete',
                'title'  => trans('admin::app.contacts.persons.index.datagrid.delete'),
                'method' => 'POST',
                'url'    => route('admin.contacts.persons.mass_delete'),
            ]);
        }
    }

    /**
     * Generate random color classes.
     */
    public function generateRandomColorClasses(): array
    {
        return collect([
            ['bg-orange-100', 'text-orange-800'],
            ['bg-red-100', 'text-red-800'],
            ['bg-green-100', 'text-green-800'],
            ['bg-blue-100', 'text-blue-800'],
            ['bg-purple-100', 'text-purple-800'],
        ])->random();
    }
}
