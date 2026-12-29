<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\Mail\EmailController;
use Webkul\Admin\Http\Controllers\Mail\TagController;

Route::prefix('mail')->group(function () {
    Route::get('whatsapp', [\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class, 'whatsappInbox'])->name('admin.mail.whatsapp');
    Route::get('whatsapp/sync', [\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class, 'syncWhatsappInbox'])->name('admin.mail.whatsapp.sync');
    Route::post('whatsapp/send', [\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class, 'sendWhatsappMessage'])->name('admin.mail.whatsapp.send');
    Route::get('whatsapp/media/{id}', [\Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController::class, 'whatsappMedia'])->name('admin.mail.whatsapp.media');
    Route::controller(EmailController::class)->group(function () {
        Route::post('create', 'store')->name('admin.mail.store');

        Route::put('edit/{id}', 'update')->name('admin.mail.update');

        Route::get('attachment-download/{id?}', 'download')->name('admin.mail.attachment_download');

        Route::get('{route?}', 'index')->name('admin.mail.index');

        Route::get('{route}/{id}', 'view')->name('admin.mail.view');

        Route::delete('{id}', 'destroy')->name('admin.mail.delete');

        Route::post('mass-update', 'massUpdate')->name('admin.mail.mass_update');

        Route::post('mass-destroy', 'massDestroy')->name('admin.mail.mass_delete');

        Route::post('inbound-parse', 'inboundParse')->name('admin.mail.inbound_parse')->withoutMiddleware('user');
    });

    Route::controller(TagController::class)->prefix('{id}/tags')->group(function () {
        Route::post('', 'attach')->name('admin.mail.tags.attach');

        Route::delete('', 'detach')->name('admin.mail.tags.detach');
    });
});
