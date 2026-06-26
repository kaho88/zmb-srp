<div class="modal fade" id="zmb-srp-note-edit" tabindex="-1" role="dialog" aria-labelledby="zmb-srp-note-edit-label">
    <div class="modal-dialog" role="document">
        <form method="post" action="{{ route('zmb-srp.admin.note') }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="zmb-srp-note-edit-label">{{ trans('zmb-srp::zmb-srp.note') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <textarea class="form-control" name="note" rows="5"></textarea>
                    <input type="hidden" name="kill_id" value="">
                    {{ csrf_field() }}
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">{{ trans('zmb-srp::zmb-srp.submit') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
