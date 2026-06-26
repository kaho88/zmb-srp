<?php

namespace Kaho88\Seat\ZmbSrp\Validation;

use Illuminate\Foundation\Http\FormRequest;

class StoreZmbSrpRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'kill_id' => 'required|integer|unique:zmb_srp_requests,kill_id',
            'kill_hash' => 'nullable|string|max:255',
            'character_id' => 'nullable|integer',
            'character_name' => 'nullable|string|max:255',
            'ship_type_id' => 'nullable|integer',
            'ship_type_name' => 'nullable|string|max:255',
            'zkb_value' => 'required|numeric|min:0',
            'zkb_points' => 'required|integer|min:0',
            'srp_value_mode' => 'required|in:ship_fit,ship,all',
            'srp_percent' => 'required|numeric|min:0|max:100',
            'srp_base_value' => 'required|numeric|min:0',
            'srp_amount' => 'required|numeric|min:0',
            'submitted_url' => 'required|string|max:255',
            'zkb_payload' => 'nullable|string',
            'request_note' => 'nullable|string',
        ];
    }
}
