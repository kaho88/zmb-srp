<?php

namespace Kaho88\Seat\ZmbSrp\Http\Controllers;

use Kaho88\Seat\ZmbSrp\Validation\SaveZmbSrpSettings;
use Seat\Web\Http\Controllers\Controller;

class ZmbSrpSettingsController extends Controller
{
    public function index()
    {
        return view('zmb-srp::settings');
    }

    public function store(SaveZmbSrpSettings $request)
    {
        setting(['kaho88_zmb_srp_discord_webhook_url', $request->input('discord_webhook_url')], true);
        setting(['kaho88_zmb_srp_discord_mention', $request->input('discord_mention')], true);
        setting(['kaho88_zmb_srp_value_mode', $request->input('srp_value_mode')], true);
        setting(['kaho88_zmb_srp_percent', $request->input('srp_percent')], true);

        return redirect()->back()->with('success', 'ZMB SRP settings saved.');
    }
}
