<?php

namespace Webkul\Admin\Http\Controllers\Configuration;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;

class AppearanceController extends Controller
{
    private const DEFAULT_PRIMARY = '#0E90D9';

    private const DEFAULT_ACCENT = '#2563EB';
    private const DEFAULT_LIGHT_BACKGROUND = '#F3F4F6';
    private const DEFAULT_DARK_BACKGROUND = '#030712';

    public function index(): View
    {
        return view('admin::configuration.appearance', [
            'primaryColor' => core()->getConfigData('general.appearance.primary_color') ?: self::DEFAULT_PRIMARY,
            'accentColor'  => core()->getConfigData('general.appearance.accent_color') ?: self::DEFAULT_ACCENT,
            'systemName'   => core()->getConfigData('general.appearance.system_name') ?: 'Kattus',
            'lightBackground' => core()->getConfigData('general.appearance.light_background') ?: self::DEFAULT_LIGHT_BACKGROUND,
            'darkBackground' => core()->getConfigData('general.appearance.dark_background') ?: self::DEFAULT_DARK_BACKGROUND,
            'topbarLight' => core()->getConfigData('general.appearance.topbar_light') ?: '#FFFFFF',
            'topbarDark' => core()->getConfigData('general.appearance.topbar_dark') ?: '#111827',
            'sidebarLight' => core()->getConfigData('general.appearance.sidebar_light') ?: '#FFFFFF',
            'sidebarDark' => core()->getConfigData('general.appearance.sidebar_dark') ?: '#111827',
            'lightLogo'    => $this->assetUrl(core()->getConfigData('general.appearance.logo_light'))
                ?: vite()->asset('images/logo.svg'),
            'darkLogo'     => $this->assetUrl(core()->getConfigData('general.appearance.logo_dark'))
                ?: vite()->asset('images/dark-logo.svg'),
            'favicon'      => $this->assetUrl(core()->getConfigData('general.appearance.favicon')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->boolean('restore_defaults')) {
            $this->saveConfig('general.appearance.primary_color', self::DEFAULT_PRIMARY);
            $this->saveConfig('general.appearance.accent_color', self::DEFAULT_ACCENT);
            $this->saveConfig('general.appearance.light_background', self::DEFAULT_LIGHT_BACKGROUND);
            $this->saveConfig('general.appearance.dark_background', self::DEFAULT_DARK_BACKGROUND);
            Event::dispatch('core.configuration.save.after');

            return back()->with('success', 'Cores padrão restauradas. Os logos personalizados foram mantidos.');
        }

        $data = $request->validate([
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color'  => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'system_name' => ['required', 'string', 'max:60'],
            'light_background' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'dark_background' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'topbar_light' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'topbar_dark' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sidebar_light' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sidebar_dark' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logo_light'    => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:5120'],
            'logo_dark'     => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:5120'],
            'favicon'       => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg,ico', 'max:2048'],
        ]);

        $this->saveConfig('general.appearance.primary_color', strtoupper($data['primary_color']));
        $this->saveConfig('general.appearance.accent_color', strtoupper($data['accent_color']));
        $this->saveConfig('general.appearance.system_name', trim($data['system_name']));
        $this->saveConfig('general.appearance.light_background', strtoupper($data['light_background']));
        $this->saveConfig('general.appearance.dark_background', strtoupper($data['dark_background']));
        foreach (['topbar_light', 'topbar_dark', 'sidebar_light', 'sidebar_dark'] as $field) {
            $this->saveConfig('general.appearance.'.$field, strtoupper($data[$field]));
        }

        foreach (['logo_light', 'logo_dark', 'favicon'] as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);
            $extension = strtolower($file->getClientOriginalExtension());
            $path = Storage::disk('public')->putFileAs(
                'branding',
                $file,
                $field.'-'.Str::uuid().'.'.$extension
            );

            if (! $path) {
                return back()->withErrors([$field => 'Não foi possível salvar este arquivo.'])->withInput();
            }

            $this->saveConfig('general.appearance.'.$field, $path);
        }

        Event::dispatch('core.configuration.save.after');

        return back()->with('success', 'Personalização do sistema salva.');
    }

    private function saveConfig(string $code, string $value): void
    {
        $existing = DB::table('core_config')->where('code', $code)->first();

        if ($existing) {
            DB::table('core_config')->where('code', $code)->update([
                'value'      => $value,
                'updated_at' => now(),
            ]);

            return;
        }

        DB::table('core_config')->insert([
            'code'       => $code,
            'value'      => $value,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function assetUrl(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}
