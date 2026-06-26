<?php

namespace Kaho88\Seat\ZmbSrp\Validation;

use Illuminate\Foundation\Http\FormRequest;

class SaveZmbSrpSettings extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'discord_webhook_url' => 'nullable|url',
            'discord_mention' => 'nullable|string|max:255',
            'srp_value_mode' => 'required|in:ship_fit,ship,all',
            'srp_percent' => 'required|numeric|min:0|max:100',
        ];
    }
}
