<?php

Route::group([
    'namespace' => 'Kaho88\Seat\ZmbSrp\Http\Controllers',
    'middleware' => ['web', 'auth'],
    'prefix' => 'zmb-srp',
], function () {
    Route::get('/', [
        'as' => 'zmb-srp.request',
        'uses' => 'ZmbSrpController@index',
        'middleware' => 'can:zmb-srp.request',
    ]);

    Route::get('/verify', [
        'as' => 'zmb-srp.verify',
        'uses' => 'ZmbSrpController@verify',
        'middleware' => 'can:zmb-srp.request',
    ]);

    Route::post('/request', [
        'as' => 'zmb-srp.store',
        'uses' => 'ZmbSrpController@store',
        'middleware' => 'can:zmb-srp.request',
    ]);

    Route::get('/note/{kill_id}', [
        'as' => 'zmb-srp.note',
        'uses' => 'ZmbSrpController@note',
    ]);

    Route::get('/admin', [
        'as' => 'zmb-srp.admin',
        'uses' => 'ZmbSrpAdminController@index',
        'middleware' => 'can:zmb-srp.settle',
    ]);

    Route::post('/admin/note', [
        'as' => 'zmb-srp.admin.note',
        'uses' => 'ZmbSrpAdminController@saveNote',
        'middleware' => 'can:zmb-srp.settle',
    ]);

    Route::get('/admin/{kill_id}/{action}', [
        'as' => 'zmb-srp.admin.status',
        'uses' => 'ZmbSrpAdminController@status',
        'middleware' => 'can:zmb-srp.settle',
    ])->where(['action' => 'approve|reject|paid|pending|delete']);

    Route::get('/settings', [
        'as' => 'zmb-srp.settings',
        'uses' => 'ZmbSrpSettingsController@index',
        'middleware' => 'can:zmb-srp.settings',
    ]);

    Route::post('/settings', [
        'as' => 'zmb-srp.settings.save',
        'uses' => 'ZmbSrpSettingsController@store',
        'middleware' => 'can:zmb-srp.settings',
    ]);
});
