<?php

namespace Kaho88\Seat\ZmbSrp\Http\Controllers;

use Kaho88\Seat\ZmbSrp\Models\ZmbSrpRequest;
use Kaho88\Seat\ZmbSrp\Validation\SaveZmbSrpNote;
use Seat\Web\Http\Controllers\Controller;

class ZmbSrpAdminController extends Controller
{
    public function index()
    {
        $requests = ZmbSrpRequest::where('status', '>', -2)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('zmb-srp::admin', compact('requests'));
    }

    public function status($killId, $action)
    {
        $request = ZmbSrpRequest::where('kill_id', $killId)->firstOrFail();

        if ($action === 'delete') {
            abort_unless(auth()->user()->can('zmb-srp.delete'), 403);
        }

        $request->status = $this->statusForAction($action);
        $request->approver = auth()->user()->name;
        $request->save();

        return response()->json([
            'kill_id' => $request->kill_id,
            'status' => $request->status,
            'label' => $request->status_label,
            'class' => $request->status_class,
            'approver' => $request->approver,
        ]);
    }

    public function saveNote(SaveZmbSrpNote $form)
    {
        $request = ZmbSrpRequest::where('kill_id', $form->input('kill_id'))->first();

        if (! $request) {
            return redirect()->back()->with('error', trans('zmb-srp::zmb-srp.not_found'));
        }

        $note = $request->note();

        if ($note) {
            $note->delete();
        }

        if ($form->filled('note')) {
            ZmbSrpRequest::addNote($request->kill_id, 'zmb-srp-note', $form->input('note'));
        }

        return redirect()->back()->with('success', trans('zmb-srp::zmb-srp.note_saved'));
    }

    private function statusForAction($action)
    {
        switch ($action) {
            case 'approve':
                return ZmbSrpRequest::STATUS_APPROVED;
            case 'reject':
                return ZmbSrpRequest::STATUS_REJECTED;
            case 'paid':
                return ZmbSrpRequest::STATUS_PAID;
            case 'delete':
                return ZmbSrpRequest::STATUS_DELETE;
            case 'pending':
            default:
                return ZmbSrpRequest::STATUS_PENDING;
        }
    }
}
