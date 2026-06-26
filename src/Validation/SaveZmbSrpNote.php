<?php

namespace Kaho88\Seat\ZmbSrp\Validation;

use Illuminate\Foundation\Http\FormRequest;

class SaveZmbSrpNote extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'kill_id' => 'required|integer|exists:zmb_srp_requests,kill_id',
            'note' => 'nullable|string',
        ];
    }
}
