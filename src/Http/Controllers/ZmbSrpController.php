<?php

namespace Kaho88\Seat\ZmbSrp\Http\Controllers;

use Exception;
use Kaho88\Seat\ZmbSrp\Models\ZmbSrpRequest;
use Kaho88\Seat\ZmbSrp\Services\ZkillboardClient;
use Kaho88\Seat\ZmbSrp\Validation\StoreZmbSrpRequest;
use Illuminate\Http\Request;
use Seat\Web\Http\Controllers\Controller;

class ZmbSrpController extends Controller
{
    public function index()
    {
        $requests = ZmbSrpRequest::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();

        return view('zmb-srp::request', compact('requests'));
    }

    public function verify(Request $request, ZkillboardClient $zkillboard)
    {
        try {
            return response()->json($zkillboard->getKillmailFromUrl($request->input('url')));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function store(StoreZmbSrpRequest $request)
    {
        $srp = ZmbSrpRequest::create([
            'user_id' => auth()->user()->id,
            'kill_id' => $request->input('kill_id'),
            'kill_hash' => $request->input('kill_hash'),
            'character_id' => $request->input('character_id'),
            'character_name' => $request->input('character_name'),
            'ship_type_id' => $request->input('ship_type_id'),
            'ship_type_name' => $request->input('ship_type_name'),
            'zkb_value' => $request->input('zkb_value'),
            'zkb_points' => $request->input('zkb_points'),
            'srp_value_mode' => $request->input('srp_value_mode'),
            'srp_percent' => $request->input('srp_percent'),
            'srp_base_value' => $request->input('srp_base_value'),
            'srp_amount' => $request->input('srp_amount'),
            'status' => ZmbSrpRequest::STATUS_PENDING,
            'submitted_url' => $request->input('submitted_url'),
            'zkb_payload' => $request->input('zkb_payload'),
        ]);

        if ($request->filled('request_note')) {
            ZmbSrpRequest::addNote($srp->kill_id, 'zmb-srp-note', $request->input('request_note'));
        }

        return redirect()->back()->with('success', trans('zmb-srp::zmb-srp.submitted_ok'));
    }

    public function note($killId)
    {
        $srp = ZmbSrpRequest::where('kill_id', $killId)->first();

        if (! $srp) {
            return response()->json(['message' => trans('zmb-srp::zmb-srp.not_found')], 404);
        }

        $canSettle = auth()->user()->can('zmb-srp.settle');
        $canReadOwn = auth()->user()->can('zmb-srp.request') && (int) $srp->user_id === (int) auth()->user()->id;
        abort_unless($canSettle || $canReadOwn, 403);

        $note = $srp->note();

        if (! $note) {
            return response()->json(['note' => ''], 204);
        }

        return response()->json($note);
    }
}
