<x-admin::layouts>
    @push('styles')
        <style>
            .wf-editor { overflow: hidden; }
            .wf-flow-map { display: flex; align-items: stretch; gap: 10px; padding: 22px; overflow-x: auto; border-bottom: 1px solid #e5e7eb; background: #f8fafc; }
            .dark .wf-flow-map { border-color: #263244; background: #0f172a; }
            .wf-flow-node { flex: 1 1 0; min-width: 180px; max-width: 290px; padding: 15px 16px; border: 1px solid #dbe2ea; border-radius: 12px; background: #fff; color: #1f2937; text-align: left; box-shadow: 0 2px 6px #0f172a0a; transition: border-color .15s, transform .15s, box-shadow .15s; }
            .dark .wf-flow-node { border-color: #334155; background: #182131; color: #e5e7eb; }
            .wf-flow-node:hover { border-color: #0ea5e9; transform: translateY(-2px); box-shadow: 0 8px 20px #0284c71a; }
            .wf-flow-node-top { display: flex; align-items: center; gap: 9px; margin-bottom: 9px; }
            .wf-flow-node-icon { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 9px; background: #e0f2fe; color: #0284c7; }
            .dark .wf-flow-node-icon { background: #12334a; color: #7dd3fc; }
            .wf-flow-node-icon svg { width: 17px; height: 17px; }
            .wf-flow-node-step { color: #64748b; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
            .wf-flow-node strong { display: block; font-size: 14px; }
            .wf-flow-node small { display: block; margin-top: 4px; overflow: hidden; color: #64748b; font-size: 12px; text-overflow: ellipsis; white-space: nowrap; }
            .dark .wf-flow-node small { color: #94a3b8; }
            .wf-flow-connector { position: relative; flex: 0 0 26px; align-self: center; height: 2px; background: #cbd5e1; }
            .wf-flow-connector::after { position: absolute; top: -4px; right: 0; width: 8px; height: 8px; border-top: 2px solid #94a3b8; border-right: 2px solid #94a3b8; content: ''; transform: rotate(45deg); }
            .wf-editor-content { position: relative; gap: 22px !important; padding: 24px !important; }
            .wf-editor-content > div { scroll-margin-top: 24px; }
            .wf-basic-details { max-width: 820px; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; }
            .dark .wf-basic-details { border-color: #303a49; background: #141a24; }
            .wf-flow-step { position: relative; max-width: 900px; margin-left: 22px; padding: 21px 22px; border: 1px solid #dbe2ea; border-left: 3px solid #0ea5e9; border-radius: 12px; background: #fff; }
            .dark .wf-flow-step { border-color: #334155; border-left-color: #38bdf8; background: #141a24; }
            .wf-flow-step::before { position: absolute; top: 20px; left: -43px; display: grid; width: 38px; height: 38px; place-items: center; border: 3px solid #fff; border-radius: 50%; background: #0284c7; color: #fff; font-size: 13px; font-weight: 700; box-shadow: 0 0 0 1px #bae6fd; }
            .dark .wf-flow-step::before { border-color: #0f172a; background: #0284c7; }
            #event::before { content: '1'; }
            #conditions::before { content: '2'; }
            #actions::before { content: '3'; }
            #event::after, #conditions::after { position: absolute; bottom: -24px; left: -26px; height: 24px; border-left: 2px dashed #7dd3fc; content: ''; }
            .wf-flow-step .w-1\/2 { width: 100% !important; max-width: 760px; }
            .wf-flow-step table { width: 100% !important; }
            .wf-step-caption { margin-bottom: 9px; color: #0284c7; font-size: 11px; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; }
            @media (max-width: 760px) { .wf-flow-map { padding: 14px; } .wf-flow-node { min-width: 170px; } .wf-editor-content { padding: 16px !important; } .wf-flow-step { margin-left: 18px; padding: 16px; } }
            .wf-builder{border:1px solid #263244;border-radius:10px;overflow:hidden;background:#0b1220;color:#e5e7eb}.wf-builder-top{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 18px;border-bottom:1px solid #263244;background:#111827}.wf-builder-top strong{font-size:15px}.wf-builder-top span{font-size:12px;color:#94a3b8}.wf-builder-body{display:grid;grid-template-columns:210px minmax(0,1fr);min-height:600px}.wf-palette{padding:18px;border-right:1px solid #263244;background:#111827}.wf-palette h3{margin:0 0 14px;font-size:12px;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em}.wf-drag{display:flex;align-items:center;gap:10px;width:100%;margin:0 0 10px;padding:12px;border:1px solid #334155;border-radius:8px;background:#182131;color:#f8fafc;text-align:left;cursor:grab}.wf-drag:hover{border-color:#38bdf8;background:#1b2b3e}.wf-drag b{display:grid;width:28px;height:28px;place-items:center;border-radius:7px;background:#0c4a6e;color:#bae6fd}.wf-canvas{position:relative;min-height:600px;overflow:auto;padding:38px;background-color:#0b1220;background-image:radial-gradient(#334155 1px,transparent 1px);background-size:22px 22px}.wf-canvas-empty{position:absolute;inset:0;display:grid;place-content:center;text-align:center;color:#94a3b8;pointer-events:none}.wf-canvas-empty b{margin-bottom:6px;color:#e2e8f0;font-size:16px}.wf-canvas-empty span{font-size:13px}.wf-canvas.has-nodes .wf-canvas-empty{display:none}.wf-builder .wf-flow-node{position:relative;z-index:1;display:flex;align-items:center;gap:14px;width:min(100%,440px);min-height:78px;margin:0 auto 54px;padding:16px;border:1px solid #334155;border-radius:12px;background:#151f2e;box-shadow:0 12px 28px #02061766}.wf-builder .wf-flow-node::after{position:absolute;left:50%;bottom:-45px;height:34px;border-left:2px solid #38bdf8;content:''}.wf-builder .wf-flow-node::before{position:absolute;left:calc(50% - 4px);bottom:-47px;width:8px;height:8px;border-right:2px solid #38bdf8;border-bottom:2px solid #38bdf8;content:'';transform:rotate(45deg)}.wf-builder .wf-flow-node:last-child::after,.wf-builder .wf-flow-node:last-child::before{display:none}.wf-node-icon{display:grid;flex:0 0 38px;height:38px;place-items:center;border-radius:10px;background:#12334a;color:#7dd3fc;font-size:18px}.wf-node-copy{min-width:0;flex:1}.wf-node-copy small{display:block;color:#7dd3fc;font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}.wf-node-copy strong{display:block;margin-top:3px;font-size:14px}.wf-node-copy input,.wf-node-copy select{width:100%;margin-top:7px;padding:8px 10px;border:1px solid #334155;border-radius:6px;background:#0b1220;color:#f1f5f9;font-size:12px;color-scheme:dark}.wf-node-copy option,.wf-node-copy optgroup{background:#111827;color:#f1f5f9}.wf-node-remove{border:0;background:none;color:#94a3b8;cursor:pointer;font-size:18px}.wf-node-remove:hover{color:#fca5a5}@media(max-width:700px){.wf-builder-body{grid-template-columns:1fr}.wf-palette{display:flex;gap:8px;overflow:auto;border-right:0;border-bottom:1px solid #263244}.wf-palette h3{display:none}.wf-drag{min-width:130px;margin:0}.wf-canvas{padding:24px 14px}}
        </style>
    @endpush
    <x-slot:title>
        @lang('admin::app.settings.workflows.create.title')
    </x-slot>

    {!! view_render_event('admin.settings.workflow.form.before') !!}

    <x-admin::form :action="route('admin.settings.workflows.store')">
        <div class="flex flex-col gap-4">

            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <div class="flex cursor-pointer items-center">
                        {!! view_render_event('admin.settings.workflow.breadcrumbs.before') !!}

                        <x-admin::breadcrumbs name="settings.workflows.create" />

                        {!! view_render_event('admin.settings.webhooks.breadcrumbs.after') !!}
                    </div>

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.settings.workflows.create.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    <div class="flex items-center gap-x-2.5">
                        {!! view_render_event('admin.settings.workflow.save_button.before') !!}

                        <!-- Save button for person -->
                        <button
                            type="submit"
                            class="primary-button"
                        >
                            @lang('admin::app.settings.workflows.create.save-btn')
                        </button>

                        {!! view_render_event('admin.settings.workflow.save_button.after') !!}
                    </div>
                </div>
            </div>

            <!-- Workflow Vue Component -->
            <section class="wf-builder" aria-label="Construtor visual de workflow">
                <div class="wf-builder-top"><strong>Monte seu fluxo</strong><label style="display:flex;align-items:center;gap:8px;font-size:12px;color:#94a3b8">Nome do workflow <input name="name" required placeholder="Ex.: Nova oportunidade recebida" style="width:220px;padding:8px 10px;border:1px solid #334155;border-radius:7px;background:#0b1220;color:#e5e7eb"></label><button type="button" onclick="window.wfLoadExample()" style="padding:8px 11px;border:1px solid #334155;border-radius:7px;background:#182131;color:#e2e8f0;font-size:12px">Carregar exemplo</button><span>Arraste os blocos para o painel.</span></div>
                <div class="wf-builder-body">
                    <aside class="wf-palette"><h3>Blocos do fluxo</h3>
                        <button type="button" draggable="true" class="wf-drag" data-kind="trigger" onclick="window.wfAddNode('trigger')" ondragstart="event.dataTransfer.setData('text/plain','trigger')"><b>⚡</b> Gatilho <small>clique ou arraste</small></button>
                        <button type="button" draggable="true" class="wf-drag" data-kind="condition" onclick="window.wfAddNode('condition')" ondragstart="event.dataTransfer.setData('text/plain','condition')"><b>◇</b> Condição <small>clique ou arraste</small></button>
                        <button type="button" draggable="true" class="wf-drag" data-kind="action" onclick="window.wfAddNode('action')" ondragstart="event.dataTransfer.setData('text/plain','action')"><b>↗</b> Ação <small>clique ou arraste</small></button>
                    </aside>
                    <div class="wf-canvas" id="wf-canvas" aria-label="Painel do fluxo">
                        <div class="wf-canvas-empty"><b>Seu fluxo começa aqui</b><span>Arraste um bloco da esquerda para criar a primeira etapa.</span></div>
                    </div>
                </div>
            </section>

            <x-admin::attributes.edit.lookup />
        </div>
    </x-admin::form>

    {!! view_render_event('admin.settings.workflow.form.after') !!}

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-workflow-template"
        >
            <div class="wf-editor box-shadow flex flex-col gap-4 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 max-xl:flex-wrap">
                {!! view_render_event('admin.settings.workflows.create.form_controls.before') !!}

                <div class="wf-flow-map" aria-label="Fluxo do workflow">
                    <a href="#event" class="wf-flow-node">
                        <span class="wf-flow-node-top"><span class="wf-flow-node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 4 14h7l-1 8 10-13h-7z"/></svg></span><span class="wf-flow-node-step">01 · Gatilho</span></span>
                        <strong>Quando acontecer</strong>
                        <small>Selecione um evento</small>
                    </a>
                    <span class="wf-flow-connector" aria-hidden="true"></span>
                    <a href="#conditions" class="wf-flow-node">
                        <span class="wf-flow-node-top"><span class="wf-flow-node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16M7 12h10m-7 7h4"/><circle cx="7" cy="5" r="2"/><circle cx="17" cy="12" r="2"/><circle cx="10" cy="19" r="2"/></svg></span><span class="wf-flow-node-step">02 · Regra</span></span>
                        <strong>Se atender às condições</strong>
                        <small>Adicione regras se precisar</small>
                    </a>
                    <span class="wf-flow-connector" aria-hidden="true"></span>
                    <a href="#actions" class="wf-flow-node">
                        <span class="wf-flow-node-top"><span class="wf-flow-node-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M13 6l6 6-6 6"/></svg></span><span class="wf-flow-node-step">03 · Ação</span></span>
                        <strong>Então fazer</strong>
                        <small>Escolha o que o CRM vai fazer</small>
                    </a>
                </div>

                <div class="wf-editor-content flex flex-col gap-4 px-4 py-2">
                    {!! view_render_event('admin.settings.workflows.create.basic_details.before') !!}

                    <!-- Basic Details -->
                    <div 
                        class="wf-basic-details flex flex-col gap-4" 
                        id="basic-details"
                    >
                        <div class="flex flex-col gap-1">
                            <p class="text-base font-semibold dark:text-white">
                                @lang('admin::app.settings.workflows.create.basic-details')
                            </p>

                            <p class="text-gray-600 dark:text-white">
                                @lang('admin::app.settings.workflows.create.basic-details-info')
                            </p>
                        </div>

                        <div class="w-1/2">
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.workflows.create.name')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    name="name"
                                    id="name"
                                    :value="old('name')"
                                    rules="required"
                                    :label="trans('admin::app.settings.workflows.create.name')"
                                    :placeholder="trans('admin::app.settings.workflows.create.name')"
                                />
                                <x-admin::form.control-group.error control-name="name" />
                            </x-admin::form.control-group>

                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.settings.workflows.create.description')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="textarea"
                                    name="description"
                                    id="description"
                                    rows="5"
                                    :value="old('description')"
                                    :label="trans('admin::app.settings.workflows.create.description')"
                                    :placeholder="trans('admin::app.settings.workflows.create.description')"
                                />

                                <x-admin::form.control-group.error control-name="description" />
                            </x-admin::form.control-group>
                        </div>
                    </div>

                    {!! view_render_event('admin.settings.workflows.create.basic_details.after') !!}

                    {!! view_render_event('admin.settings.workflows.create.event.before') !!}

                    <!-- Event -->
                    <div 
                        class="wf-flow-step flex flex-col gap-4"
                        id="event"
                    >
                        <div class="flex flex-col gap-1">
                            <span class="wf-step-caption">01 · Quando acontecer</span>
                            <p class="text-base font-semibold dark:text-white">
                                @lang('admin::app.settings.workflows.create.event')
                            </p>

                            <p class="text-gray-600 dark:text-white">
                                @lang('admin::app.settings.workflows.create.event-info')
                            </p>
                        </div>

                        <!-- Hidden Entity Type -->
                        <input
                            type="hidden"
                            name="entity_type"
                            :value="entityType"
                        />

                        <div class="w-1/2">
                            <!-- Event -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('admin::app.settings.workflows.create.event')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    id="event"
                                    name="event"
                                    ::value="event"
                                    rules="required"
                                    :label="trans('admin::app.settings.workflows.create.event')"
                                    :placeholder="trans('admin::app.settings.workflows.create.event')"
                                    v-model="event"
                                >
                                    <optgroup
                                        v-for='entity in events'
                                        :label="entity.name"
                                    >
                                        <option
                                            v-for='event in entity.events'
                                            :value="event.event"
                                            :text="event.name"
                                        ></option>
                                    </optgroup>
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="event" />
                            </x-admin::form.control-group>
                        </div>
                    </div>

                    {!! view_render_event('admin.settings.workflows.create.event.after') !!}

                    {!! view_render_event('admin.settings.workflows.create.condition.before') !!}

                    <!-- Conditions -->
                    <div 
                        class="wf-flow-step flex flex-col gap-4"
                        id="conditions"
                    >
                        <div class="flex flex-col gap-1">
                            <span class="wf-step-caption">02 · Verificar se</span>
                            <p class="text-base font-semibold dark:text-white">
                                @lang('admin::app.settings.workflows.create.conditions')
                            </p>

                            <p class="text-gray-600 dark:text-white">
                                @lang('admin::app.settings.workflows.create.conditions-info')
                            </p>
                        </div>

                        <div class="w-1/2">
                            <!-- Condition Type -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.settings.workflows.create.condition-type')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    class="ltr:pr-10 rtl:pl-10"
                                    id="condition_type"
                                    name="condition_type"
                                    v-model="conditionType"
                                    rules="required"
                                    :label="trans('admin::app.settings.workflows.create.condition-type')"
                                    :placeholder="trans('admin::app.settings.workflows.create.condition-type')"
                                >
                                    <option value="and">
                                        @lang('admin::app.settings.workflows.create.all-condition-are-true')
                                    </option>

                                    <option value="or">
                                        @lang('admin::app.settings.workflows.create.any-condition-are-true')
                                    </option>
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="condition_type" />
                            </x-admin::form.control-group>

                            <!-- Workflow Condition Vue Component. -->
                            <template
                                v-for='(condition, index) in conditions' 
                                :key="index"
                            >
                                <v-workflow-condition-item
                                    :entityType="entityType"
                                    :condition="condition"
                                    :index="index"
                                    @onRemoveCondition="removeCondition($event)"
                                ></v-workflow-condition-item>
                            </template>

                            <button
                                type="button"
                                class="mt-4 flex max-w-max items-center gap-2 text-brandColor"
                                @click="addCondition"
                            >
                                <i class="icon-add text-xl"></i>

                                @lang('admin::app.settings.workflows.create.add-condition')
                            </button>
                        </div>
                    </div>

                    {!! view_render_event('admin.settings.workflows.create.condition.after') !!}

                    {!! view_render_event('admin.settings.workflows.create.action.before') !!}

                    <!-- Actions -->
                    <div 
                        class="wf-flow-step flex flex-col gap-4"
                        id="actions"
                    >
                        <div class="flex flex-col gap-1">
                            <span class="wf-step-caption">03 · Então fazer</span>
                            <p class="text-base font-semibold dark:text-white">
                                @lang('admin::app.settings.workflows.create.actions')
                            </p>

                            <p class="text-gray-600 dark:text-white">
                                @lang('admin::app.settings.workflows.create.actions-info')
                            </p>
                        </div>

                        <x-admin::table class="!w-1/2">
                            <!-- Table Head -->
                            <x-admin::table.thead>
                                <x-admin::table.thead.tr>
                                    <x-admin::table.th>
                                        @lang('admin::app.settings.workflows.create.type')
                                    </x-admin::table.th>
                        
                                    <x-admin::table.th>
                                        @lang('admin::app.settings.workflows.create.name')
                                    </x-admin::table.th>
                                </x-admin::table.thead.tr>
                            </x-admin::table.thead>

                            <!-- Table Body -->
                            <x-admin::table.tbody>
                                <template
                                    v-for='(action, index) in actions'
                                    :key="index"
                                >
                                    <v-workflow-action-item
                                        :entityType="entityType"
                                        :action="action"
                                        :index="index"
                                        @onRemoveAction="removeAction($event)"
                                    ></v-workflow-action-item>
                                </template>
                            </x-admin::table.tbody>
                        </x-admin::table>

                        <button
                            type="button"
                            class="mt-4 flex max-w-max items-center gap-2 text-brandColor"
                            @click="addAction"
                        >
                            <i class="icon-add text-xl"></i>

                            @lang('admin::app.settings.workflows.create.add-action')
                        </button>
                    </div>

                    {!! view_render_event('admin.settings.workflows.create.action.after') !!}
                </div>

                {!! view_render_event('admin.settings.workflows.create.form_controls.after') !!}
            </div>
        </script>

        <script
            type="text/x-template"
            id="v-workflow-condition-item-template"
        >
            <div class="mt-4 flex justify-between gap-4">
                <div class="flex flex-1 gap-4 max-sm:flex-1 max-sm:flex-wrap">
                    <!-- Select main condition. -->
                    <select
                        :name="['conditions[' + index + '][attribute]']"
                        :id="['conditions[' + index + '][attribute]']"
                        class="custom-select min:w-1/3 flex h-10 w-1/3 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                        v-model="condition.attribute"
                    >
                        <option
                            v-for="attribute in conditions[entityType]"
                            :value="attribute.id"
                            :text="attribute.name"
                        ></option>
                    </select>

                    <template v-if="matchedAttribute">
                        <select
                            :name="['conditions[' + index + '][operator]']"
                            :id="['conditions[' + index + '][operator]']"
                            class="custom-select min:w-1/3 inline-flex h-10 w-1/3 items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                            v-model="condition.operator"
                        >
                            <option
                                v-for='operator in conditionOperators[matchedAttribute.type]'
                                :value="operator.operator"
                                :text="operator.name"
                            ></option>
                        </select>
                    </template>

                    <template v-if="matchedAttribute">
                        <!-- Text, Price, Decimal, Integer, Email, Phone -->
                        <input
                            type="hidden"
                            :name="['conditions[' + index + '][attribute_type]']"
                            v-model="matchedAttribute.type"
                        >

                        <template
                            v-if="
                                matchedAttribute.type == 'text' 
                                || matchedAttribute.type == 'price'
                                || matchedAttribute.type == 'decimal'
                                || matchedAttribute.type == 'integer'
                                || matchedAttribute.type == 'email'
                                || matchedAttribute.type == 'phone'
                            "
                        >
                            <v-field
                                :name="`conditions[${index}][value]`"
                                v-slot="{ field, errorMessage }"
                                label="@lang('admin::app.settings.workflows.create.value')"
                                :id="`conditions[${index}][value]`"
                                :rules="
                                    matchedAttribute.type == 'price' ? 'regex:^[0-9]+(\\.[0-9]+)?$' : ''
                                    || matchedAttribute.type == 'decimal' ? 'regex:^[0-9]+(\\.[0-9]+)?$' : ''
                                    || matchedAttribute.type == 'integer' ? 'regex:^[0-9]+$' : ''
                                    || matchedAttribute.type == 'text' ? 'regex:^.*$' : ''
                                    || matchedAttribute.type == 'email' ? 'email' : ''
                                "
                                v-model="condition.value"
                            >
                                <input
                                    type="text"
                                    v-bind="field"
                                    :class="{ 'border border-red-500': errorMessage }"
                                    class="min:w-1/3 flex h-10 w-1/3 rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                />
                            </v-field>

                            <v-error-message
                                :name="`conditions[${index}][value]`"
                                class="mt-1 text-xs italic text-red-500"
                                as="p"
                            >
                            </v-error-message>
                        </template>

                        <!-- Date -->
                        <template v-if="matchedAttribute.type == 'date'">
                            <x-admin::flat-picker.date
                                class="!w-1/3"
                                ::allow-input="false"
                            >
                                <input
                                    type="date"
                                    class="min:w-1/3 flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                    :name="['conditions[' + index + '][value]']"
                                    v-model="condition.value"
                                />
                            </x-admin::flat-picker.date>
                        </template>

                        <!-- Datetime -->
                        <template v-if="matchedAttribute.type == 'datetime'">
                            <x-admin::flat-picker.date
                                class="!w-1/3"
                                ::allow-input="false"
                            >
                                <input
                                    type="datetime"
                                    class="min:w-1/3 flex w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                    :name="['conditions[' + index + '][value]']"
                                    v-model="condition.value"
                                />
                            </x-admin::flat-picker.date>
                        </template>

                        <!-- Boolean -->
                        <template v-if="matchedAttribute.type == 'boolean'">
                            <select
                                :name="['conditions[' + index + '][value]']"
                                class="custom-select inline-flex h-10 w-1/3 items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                                v-model="condition.value"
                            >
                                <option value="1">
                                    @lang('admin::app.settings.workflows.create.yes')
                                </option>

                                <option value="0">
                                    @lang('admin::app.settings.workflows.create.no')
                                </option>
                            </select>
                        </template>

                        <!-- Lookup Type -->
                        <template
                            v-if="
                                matchedAttribute.type == 'select'
                                || matchedAttribute.type == 'radio'
                                || matchedAttribute.type == 'lookup'
                            "
                        >
                            <template v-if="! matchedAttribute.lookup_type">
                                <select
                                    :name="['conditions[' + index + '][value]']"
                                    class="custom-select inline-flex h-10 w-1/3 items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                    v-model="condition.value"
                                >
                                    <option
                                        v-for='option in matchedAttribute.options'
                                        :value="option.id"
                                        :text="option.name"
                                    ></option>
                                </select>
                            </template>

                            <template v-else>
                                <div class="w-1/3">
                                    <v-lookup-component
                                        :attribute="{'code': 'conditions[' + index + '][value]', 'name': 'Email', 'lookup_type': matchedAttribute.lookup_type}"
                                        validations="required|email"
                                        :data="condition.value"
                                    ></v-lookup-component>
                                </div>
                            </template>
                        </template>

                        <!-- Multiselect and Checkbox -->
                        <template
                            v-if="matchedAttribute.type == 'multiselect'
                            || matchedAttribute.type == 'checkbox'"
                        >
                            <select
                                :name="['conditions[' + index + '][value][]']"
                                class="min:w-1/3 inline-flex h-20 w-1/3 items-center justify-between gap-x-1 rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                v-model="condition.value"
                                multiple
                            >
                                <option
                                    v-for='option in matchedAttribute.options'
                                    :value="option.id"
                                    :text="option.name"
                                ></option>
                            </select>
                        </template>
                                                    
                        <!-- Textarea -->
                        <template v-if="matchedAttribute.type == 'textarea'">
                            <textarea
                                :name="['conditions[' + index + '][value]']"
                                :id="['conditions[' + index + '][value]']"
                                v-model="condition.value"
                                class="min:w-1/3 w-1/3 rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                            ></textarea>
                        </template>
                    </template>
                </div>

                <!-- Remove Conditions -->
                <span
                    class="icon-delete max-h-9 max-w-9 cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-100 dark:hover:bg-gray-950 max-sm:place-self-center"
                    @click="removeCondition"
                ></span>
            </div>
        </script>

        <script
            type="text/x-template"
            id="v-workflow-action-item-template"
        >   
            <!-- Table Body -->
            <x-admin::table.thead.tr class="align-top">
                <x-admin::table.td>
                    <select
                        :name="['actions[' + index + '][id]']"
                        :id="['actions[' + index + '][id]']"
                        class="custom-select flex h-10 w-full rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                        v-model="action.id"
                    >
                        <option
                            v-for='action in actions[entityType]'
                            :value="action.id"
                            :text="action.name"
                        ></option>
                    </select>
                </x-admin::table.td>

                <x-admin::table.td>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex w-full justify-between gap-4">
                            <template v-if="matchedAction && matchedAction.attributes">
                                <!-- Mattched Attribute -->
                                <select
                                    :name="['actions[' + index + '][attribute]']"
                                    :id="['actions[' + index + '][attribute]']"
                                    class="custom-select inline-flex h-10 w-full items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                                    v-model="action.attribute"
                                >
                                    <option
                                        v-for='attribute in matchedAction.attributes'
                                        :value="attribute.id"
                                        :text="attribute.name"
                                    ></option>
                                </select>
    
                                <template v-if="matchedAttribute">
                                    <input
                                        type="hidden"
                                        :name="['actions[' + index + '][attribute_type]']"
                                        v-model="matchedAttribute.type"
                                    >
    
                                    <!-- Text, Price, Decimal and Integer -->
                                    <template
                                        v-if="
                                            matchedAttribute.type == 'text' 
                                            || matchedAttribute.type == 'price'
                                            || matchedAttribute.type == 'decimal'
                                            || matchedAttribute.type == 'integer'
                                        "
                                    >
                                        <v-field
                                            :name="`actions[${index}][value]`"
                                            v-slot="{ field, errorMessage }"
                                            :id="`actions[${index}][value]`"
                                            :rules="
                                                matchedAttribute.type == 'price' ? 'regex:^[0-9]+(\\.[0-9]+)?$' : ''
                                                || matchedAttribute.type == 'decimal' ? 'regex:^[0-9]+(\\.[0-9]+)?$' : ''
                                                || matchedAttribute.type == 'integer' ? 'regex:^[0-9]+$' : ''
                                                || matchedAttribute.type == 'text' ? 'regex:^.*$' : ''
                                            "
                                            v-model="action.value"
                                        >
                                            <input
                                                type="text"
                                                v-bind="field"
                                                :class="{ 'border border-red-500': errorMessage }"
                                                class="flex h-10 w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                            />
                                        </v-field>
    
                                        <v-error-message
                                            :name="`actions[${index}][value]`"
                                            class="mt-1 text-xs italic text-red-500"
                                            as="p"
                                        >
                                        </v-error-message>
                                    </template>
    
                                    <!-- Email and Phone -->
                                    <template
                                        v-if="
                                            matchedAttribute.type == 'email'
                                            || matchedAttribute.type == 'phone'
                                        "
                                    >
                                        <input
                                            type="hidden"
                                            :name="['actions[' + index + '][value][0][value]']"
                                            value="work"
                                        />
    
                                        <input
                                            type="email" 
                                            :name="`actions[${index}][value][0][value]`"
                                            :id="`actions[${index}][value][0][value]`"
                                            class="flex h-10 w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                            v-model="action.value[0].value"
                                        />
                                    </template>
    
                                    <!-- Textarea -->
                                    <template v-if="matchedAttribute.type == 'textarea'">
                                        <textarea
                                            :name="['actions[' + index + '][value]']"
                                            :id="['actions[' + index + '][value]']"
                                            v-model="action.value"
                                            class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                        ></textarea>
                                    </template>
    
                                    <!-- Date Picker -->
                                    <template v-if="matchedAttribute.type == 'date'">
                                        <x-admin::flat-picker.date
                                            class="!w-full"
                                            ::allow-input="false"
                                        >
                                            <input
                                                type="date"
                                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                                :name="['actions[' + index + '][value]']"
                                                v-model="action.value"
                                            />
                                        </x-admin::flat-picker.date>
                                    </template>
    
                                    <!-- Date Time Picker -->
                                    <template v-if="matchedAttribute.type == 'datetime'">
                                        <x-admin::flat-picker.date
                                            class="!w-full"
                                            ::allow-input="false"
                                        >
                                            <input
                                                type="datetime"
                                                class="flex min-h-[39px] w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                                :name="['actions[' + index + '][value]']"
                                                v-model="action.value"
                                            />
                                        </x-admin::flat-picker.date>
                                    </template>
    
                                    <!-- Boolean -->
                                    <template v-if="matchedAttribute.type == 'boolean'">
                                        <select
                                            :name="['actions[' + index + '][value]']"
                                            class="custom-select inline-flex h-10 w-full items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                                            v-model="action.value"
                                        >
                                            <option value="1">
                                                @lang('admin::app.settings.workflows.create.yes')
                                            </option>
    
                                            <option value="0">
                                                @lang('admin::app.settings.workflows.create.no')
                                            </option>
                                        </select>
                                    </template>
    
                                    <!-- Select, Radio and Lookup -->
                                    <template
                                        v-if="
                                            matchedAttribute.type == 'select'
                                            || matchedAttribute.type == 'radio'
                                            || matchedAttribute.type == 'lookup'
                                        "
                                    >
                                        <!-- Attribute Options -->
                                        <template v-if="! matchedAttribute.lookup_type">
                                            <select
                                                :name="['actions[' + index + '][value]']"
                                                class="custom-select inline-flex h-10 w-full items-center justify-between gap-x-1 rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400"
                                                v-model="action.value"
                                            >
                                                <option
                                                    v-for='option in matchedAttribute.options'
                                                    :value="option.id"
                                                    :text="option.name"
                                                ></option>
                                            </select>
                                        </template>
    
                                        <!-- Look vue component -->
                                        <template v-else>
                                            <div class="w-full">
                                                <v-lookup-component
                                                    :attribute="{'code': 'actions[' + index + '][value]', 'name': 'Email', 'lookup_type': matchedAttribute.lookup_type}"
                                                    validations="required|email"
                                                    :data="action.value"
                                                ></v-lookup-component>
                                            </div>
                                        </template>
                                    </template>
    
                                    <!-- Attribute Options -->
                                    <template v-if="this.matchedAttribute.type === 'multiselect' || this.matchedAttribute.type === 'checkbox'">
                                        <select
                                            :name="`actions[${index}][value][]`"
                                            class="inline-flex h-20 w-full items-center justify-between gap-x-1 rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                            v-model="action.value"
                                            multiple
                                        >
                                            <option
                                                v-for="option in matchedAttribute.options"
                                                :key="option.id"
                                                :value="option.id"
                                                :text="option.name"
                                            ></option>
                                        </select>
                                    </template>
                                </template>
                            </template>
    
                            <template v-if="matchedAction && matchedAction.options">
                                <select
                                    :name="`actions[${index}][value]`"
                                    class="custom-select flex h-10 w-full rounded-md border bg-white px-3 py-2.5 text-sm font-normal text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 max-sm:max-w-full max-sm:flex-auto"
                                    v-model="action.value"
                                >
                                    <option
                                        v-for='option in matchedAction.options'
                                        :value="option.id"
                                        :text="option.name"
                                    ></option>
                                </select>
                            </template>
    
                            <template
                                v-if="
                                    matchedAction 
                                    && ! matchedAction.attributes
                                    && ! matchedAction.options
                                    && ! matchedAction.request_methods
                                "
                            >
                                <v-field
                                    :name="`actions[${index}][value]`"
                                    :id="`actions[${index}][value]`"
                                    v-slot="{ field, errorMessage }"
                                    v-model="action.value"
                                >
                                    <input
                                        type="text"
                                        v-bind="field"
                                        :class="{ 'border border-red-500': errorMessage }"
                                        class="flex h-10 w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                    />
                                </v-field>
    
                                <v-error-message
                                    :name="`actions[${index}][value]`"
                                    class="mt-1 text-xs italic text-red-500"
                                    as="p"
                                >
                                </v-error-message>
                            </template>
                        </div>
    
                        <span
                            class="icon-delete max-h-9 max-w-9 cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-100 dark:hover:bg-gray-950 max-sm:place-self-center"
                            @click="removeAction"
                        ></span>
                    </div>
                </x-admin::table.td>
            </x-admin::table.thead.tr>
        </script>

        <script type="module">
            app.component('v-workflow', {
                template: '#v-workflow-template',

                data() {
                    return {
                        events: @json(app('\Webkul\Automation\Helpers\Entity')->getEvents()),

                        event: '',

                        conditionType: '1',

                        conditions: [],

                        actions: [],

                        activeTab: 'basic-details',

                        tabs: [
                            { id: 'basic-details', label: '@lang('admin::app.settings.workflows.create.basic-details')' },
                            { id: 'event', label: '@lang('admin::app.settings.workflows.create.event')' },
                            { id: 'conditions', label: '@lang('admin::app.settings.workflows.create.conditions')' },
                            { id: 'actions', label: '@lang('admin::app.settings.workflows.create.actions')' }
                        ],
                    };
                },

                computed: {
                    /**
                     * Get the entity type.
                     * 
                     * @return {String}
                     */
                     entityType: function () {
                        if (this.event == '') {
                            return '';
                        }

                        var entityType = '';

                        for (let id in this.events) {
                            this.events[id].events.forEach((eventTemp) => {
                                if (eventTemp.event == this.event) {
                                    entityType = id;
                                }
                            });
                        }

                        return entityType;
                    }
                },

                watch: {
                    /**
                     * Watch the entity Type.
                     * 
                     * @return {void}
                     */
                    entityType(newValue, oldValue) {
                        this.conditions = [];

                        this.actions = [];
                    }
                },

                methods: {
                    /**
                     * Add the condition.
                     * 
                     * @returns {void}
                     */
                    addCondition() {
                        this.conditions.push({
                            'attribute': '',
                            'operator': '==',
                            'value': '',
                        });
                    },

                    /**
                     * Remove the condition.
                     * 
                     * @param {Object} condition
                     * @returns {void}
                     */
                    removeCondition(condition) {
                        let index = this.conditions.indexOf(condition);

                        this.conditions.splice(index, 1);
                    },

                    /**
                     * Add the action.
                     * 
                     * @returns {void}
                     */
                    addAction() {
                        this.actions.push({
                            'id': '',
                            'attribute': '',
                            'value': '',
                        });
                    },

                    /**
                     * Remove the action.
                     * 
                     * @param {Object} action
                     * @returns {void}
                     */
                    removeAction(action) {
                        let index = this.actions.indexOf(action)

                        this.actions.splice(index, 1);
                    },

                    /**
                     * Scroll to the section.
                     * 
                     * @param {String} tabId
                     * 
                     * @returns {void}
                     */
                     scrollToSection(tabId) {
                        const section = document.getElementById(tabId);

                        if (section) {
                            section.scrollIntoView({ behavior: 'smooth' });
                        }
                    },
                },
            });
        </script>

        <script type="module">
            app.component('v-workflow-condition-item', {
                template: '#v-workflow-condition-item-template',

                props: ['index', 'entityType', 'condition'],

                emits: ['onRemoveCondition'],
                
                data() {
                    return {
                        conditions: @json(app('\Webkul\Automation\Helpers\Entity')->getConditions()),

                        conditionOperators: {
                            'price': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '>=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-greater-than')'
                                }, {
                                    'operator': '<=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-less-than')'
                                }, {
                                    'operator': '>',
                                    'name': '@lang('admin::app.settings.workflows.create.greater-than')'
                                }, {
                                    'operator': '<',
                                    'name': '@lang('admin::app.settings.workflows.create.less-than')'
                                }],
                            'decimal': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '>=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-greater-than')'
                                }, {
                                    'operator': '<=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-less-than')'
                                }, {
                                    'operator': '>',
                                    'name': '@lang('admin::app.settings.workflows.create.greater-than')'
                                }, {
                                    'operator': '<',
                                    'name': '@lang('admin::app.settings.workflows.create.less-than')'
                                }],
                            'integer': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '>=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-greater-than')'
                                }, {
                                    'operator': '<=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-less-than')'
                                }, {
                                    'operator': '>',
                                    'name': '@lang('admin::app.settings.workflows.create.greater-than')'
                                }, {
                                    'operator': '<',
                                    'name': '@lang('admin::app.settings.workflows.create.less-than')'
                                }],
                            'text': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '{}',
                                    'name': '@lang('admin::app.settings.workflows.create.contain')'
                                }, {
                                    'operator': '!{}',
                                    'name': '@lang('admin::app.settings.workflows.create.does-not-contain')'
                                }],
                            'boolean': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }],
                            'date': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '>=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-greater-than')'
                                }, {
                                    'operator': '<=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-less-than')'
                                }, {
                                    'operator': '>',
                                    'name': '@lang('admin::app.settings.workflows.create.greater-than')'
                                }, {
                                    'operator': '<',
                                    'name': '@lang('admin::app.settings.workflows.create.less-than')'
                                }],
                            'datetime': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }, {
                                    'operator': '>=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-greater-than')'
                                }, {
                                    'operator': '<=',
                                    'name': '@lang('admin::app.settings.workflows.create.equals-or-less-than')'
                                }, {
                                    'operator': '>',
                                    'name': '@lang('admin::app.settings.workflows.create.greater-than')'
                                }, {
                                    'operator': '<',
                                    'name': '@lang('admin::app.settings.workflows.create.less-than')'
                                }],
                            'select': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }],
                            'radio': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }],
                            'multiselect': [{
                                    'operator': '{}',
                                    'name': '@lang('admin::app.settings.workflows.create.contains')'
                                }, {
                                    'operator': '!{}',
                                    'name': '@lang('admin::app.settings.workflows.create.does-not-contain')'
                                }],
                            'checkbox': [{
                                    'operator': '{}',
                                    'name': '@lang('admin::app.settings.workflows.create.contains')'
                                }, {
                                    'operator': '!{}',
                                    'name': '@lang('admin::app.settings.workflows.create.does-not-contain')'
                                }],
                            'email': [{
                                    'operator': '{}',
                                    'name': '@lang('admin::app.settings.workflows.create.contains')'
                                }, {
                                    'operator': '!{}',
                                    'name': '@lang('admin::app.settings.workflows.create.does-not-contain')'
                                }],
                            'phone': [{
                                    'operator': '{}',
                                    'name': '@lang('admin::app.settings.workflows.create.contains')'
                                }, {
                                    'operator': '!{}',
                                    'name': '@lang('admin::app.settings.workflows.create.does-not-contain')'
                                }],
                            'lookup': [{
                                    'operator': '==',
                                    'name': '@lang('admin::app.settings.workflows.create.is-equal-to')'
                                }, {
                                    'operator': '!=',
                                    'name': '@lang('admin::app.settings.workflows.create.is-not-equal-to')'
                                }],
                        }
                    };
                },

                computed: {
                    /**
                     * Get the matched attribute.
                     * 
                     * @returns {Object}
                     */
                    matchedAttribute: function () {
                        if (this.condition.attribute == '') {
                            return;
                        }

                        var self = this;

                        let matchedAttribute = this.conditions[this.entityType].filter(function (attribute) {
                            return attribute.id == self.condition.attribute;
                        });

                        if (matchedAttribute[0]['type'] == 'multiselect' || matchedAttribute[0]['type'] == 'checkbox') {
                            this.condition.operator = '{}';

                            this.condition.value = [];
                        } else if (matchedAttribute[0]['type'] == 'email' || matchedAttribute[0]['type'] == 'phone') {
                            this.condition.operator = '{}';
                        }

                        return matchedAttribute[0];
                    }
                },

                methods: {
                    /**
                     * Remove the condition.
                     * 
                     * @returns {void}
                     */
                    removeCondition() {
                        this.$emit('onRemoveCondition', this.condition);
                    },
                }
            });
        </script>

        <script type="module">
            app.component('v-workflow-action-item', {
                template: '#v-workflow-action-item-template',

                props: ['index', 'entityType', 'action'],

                data() {
                    return {
                        actions: @json(app('\Webkul\Automation\Helpers\Entity')->getActions()),
                    };
                },

                computed: {
                    /**
                     * Get the matched action.
                     * 
                     * @returns {Object}
                     */
                    matchedAction () {
                        if (this.entityType == '') {
                            return;
                        }

                        return this.actions[this.entityType].find(action => action.id == this.action.id);
                    },

                    /**
                     * Get the matched attribute.
                     * 
                     * @return {void}
                     */
                    matchedAttribute() {
                        if (! this.matchedAction) {
                            return;
                        }

                        let matchedAttribute = this.matchedAction.attributes.find(attribute => attribute.id == this.action.attribute);

                        if (! matchedAttribute) {
                            return;
                        }

                        if (
                            matchedAttribute['type'] == 'multiselect'
                            || matchedAttribute['type'] == 'checkbox'
                        ) {
                            this.action.value = [];
                        } else if (
                            matchedAttribute['type'] == 'email'
                            || matchedAttribute['type'] == 'phone'
                        ) {
                            this.action.value = [{
                                'label': 'work',
                                'value': ''
                            }];
                        } else if (matchedAttribute['type'] == 'text') {
                            this.action.value = '';
                        }

                        console.log("matchedAttribute", matchedAttribute);
                        return matchedAttribute;
                    },
                },

                methods: {
                    /**
                     * Remove the action.
                     * 
                     * @returns {void}
                     */
                    removeAction() {
                        this.$emit('onRemoveAction', this.action);
                    },
                },
            });
        </script>
    @endPushOnce
    @push('scripts')
        <script>
            (function () {
                const canvas = document.getElementById('wf-canvas');
                if (!canvas) return;
                const labels = { trigger: ['Gatilho', 'Quando acontecer', '⚡'], condition: ['Condição', 'Se atender a regra', '◇'], action: ['Ação', 'Então fazer', '↗'] };
                const entityNames = { leads: 'Leads', activities: 'Atividades', persons: 'Pessoas', quotes: 'Orçamentos' };
                const eventNames = { Created: 'Criado', Updated: 'Atualizado', Deleted: 'Excluído' };
                const fieldNames = { title: 'Título', lead_value: 'Valor da oportunidade', lead_source_id: 'Origem', lead_type_id: 'Tipo', user_id: 'Responsável', expected_close_date: 'Data prevista de fechamento', lead_pipeline_id: 'Pipeline', lead_pipeline_stage_id: 'Etapa', name: 'Nome', email: 'E-mail', phone: 'Telefone', subject: 'Assunto', description: 'Descrição' };
                const events = @json(app('\Webkul\Automation\Helpers\Entity')->getEvents());
                const conditions = @json(app('\Webkul\Automation\Helpers\Entity')->getConditions());
                const actions = @json(app('\Webkul\Automation\Helpers\Entity')->getActions());
                function addNode(kind) {
                    if (!labels[kind]) return;
                    canvas.classList.add('has-nodes');
                    const [label, title, icon] = labels[kind];
                    const node = document.createElement('article');
                    node.className = 'wf-flow-node';
                    let selector = '';
                    if (kind === 'trigger') {
                        selector = '<select name="event" required aria-label="Selecione o evento"><option value="">Selecione o evento</option>' + Object.entries(events).map(([entity, group]) => '<optgroup label="'+(entityNames[entity]||group.name)+'">'+group.events.map(item => '<option value="'+item.event+'" data-entity="'+entity+'">'+(eventNames[item.name]||item.name)+'</option>').join('')+'</optgroup>').join('') + '</select><input type="hidden" name="entity_type" value="">';
                    } else if (kind === 'condition') {
                        selector = '<select name="conditions['+canvas.querySelectorAll('[data-wf-kind=condition]').length+'][attribute]" aria-label="Selecione o campo"><option value="">Selecione o campo</option></select><select name="conditions['+canvas.querySelectorAll('[data-wf-kind=condition]').length+'][operator]" aria-label="Operador"><option value="==">É igual a</option><option value="!=">É diferente de</option><option value=">=">Maior ou igual</option><option value="<=">Menor ou igual</option></select><input name="conditions['+canvas.querySelectorAll('[data-wf-kind=condition]').length+'][value]" placeholder="Valor">';
                    } else {
                        selector = '<select name="actions['+canvas.querySelectorAll('[data-wf-kind=action]').length+'][id]" aria-label="Selecione a ação"><option value="">Selecione a ação</option></select>';
                    }
                    node.dataset.wfKind = kind;
                    node.innerHTML = '<span class="wf-node-icon">'+icon+'</span><div class="wf-node-copy"><small>'+label+'</small><strong>'+title+'</strong>'+selector+'</div><button type="button" class="wf-node-remove" aria-label="Remover etapa">×</button>';
                    if (kind === 'trigger') node.querySelector('[name=event]').addEventListener('change', function () { const entity=this.selectedOptions[0]?.dataset.entity||''; node.querySelector('[name=entity_type]').value=entity; fillEntityOptions(entity); });
                    canvas.appendChild(node);
                    const trigger = canvas.querySelector('[data-wf-kind=trigger] select[name=event]');
                    if (trigger && trigger.value) fillEntityOptions(trigger.selectedOptions[0]?.dataset.entity || '');
                    node.querySelector('.wf-node-remove').addEventListener('click', function () { node.remove(); canvas.classList.toggle('has-nodes', !!canvas.querySelector('.wf-flow-node')); });
                    const firstField = node.querySelector('input,select'); if (firstField) firstField.focus();
                }
                window.wfAddNode = addNode;
                function fillEntityOptions(entity) {
                    canvas.querySelectorAll('[data-wf-kind=condition] select[name$="[attribute]"]').forEach(select => { select.innerHTML='<option value="">Selecione o campo</option>'+(conditions[entity]||[]).map(x=>'<option value="'+x.id+'">'+(fieldNames[x.id]||x.name)+'</option>').join(''); });
                    canvas.querySelectorAll('[data-wf-kind=action] select[name$="[id]"]').forEach(select => { select.innerHTML='<option value="">Selecione a ação</option>'+(actions[entity]||[]).map(x=>'<option value="'+x.id+'">'+x.name+'</option>').join(''); });
                }
                window.wfLoadExample = function () {
                    canvas.innerHTML=''; canvas.classList.remove('has-nodes');
                    addNode('trigger'); const trigger=canvas.querySelector('[name=event]'); trigger.value='lead.create.after'; trigger.dispatchEvent(new Event('change'));
                    addNode('condition'); const condition=canvas.querySelector('[data-wf-kind=condition]'); condition.querySelector('[name$="[attribute]"]').value='title'; condition.querySelector('[name$="[operator]"]').value='=='; condition.querySelector('[name$="[value]"]').value='Oportunidade fictícia';
                    addNode('action'); const action=canvas.querySelector('[data-wf-kind=action] select'); action.value='update_lead';
                    const name=document.querySelector('input[name=name]'); if(name&&!name.value)name.value='Exemplo: nova oportunidade';
                };
                document.addEventListener('click', function (event) {
                    const removeButton = event.target.closest('.wf-node-remove');
                    if (removeButton) { const node = removeButton.closest('.wf-flow-node'); const canvas = node.closest('.wf-canvas'); node.remove(); canvas.classList.toggle('has-nodes', !!canvas.querySelector('.wf-flow-node')); }
                });
                document.addEventListener('dragstart', function (event) { const block = event.target.closest('.wf-drag'); if (block) event.dataTransfer.setData('text/plain', block.dataset.kind); });
                document.addEventListener('dragover', function (event) { if (event.target.closest('.wf-canvas')) event.preventDefault(); });
                document.addEventListener('drop', function (event) { const canvas = event.target.closest('.wf-canvas'); if (canvas) { event.preventDefault(); addNode(event.dataTransfer.getData('text/plain')); } });
            })();
        </script>
    @endpush

    @pushOnce('styles')
        <style>
            html {
                scroll-behavior: smooth;
            }
        </style>
    @endPushOnce    
</x-admin::layouts>
