@extends('web::layouts.grids.8-4')

@section('title', trans('zmb-srp::zmb-srp.request'))
@section('page_header', trans('zmb-srp::zmb-srp.request'))

@section('left')
<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.request_new') }}</h3>
    </div>
    <form method="post" action="{{ route('zmb-srp.store') }}">
        <div class="card-body">
            <div class="form-group">
                <label for="zkill_url">{{ trans('zmb-srp::zmb-srp.zkill_url') }}</label>
                <input type="text" class="form-control" id="zkill_url" placeholder="https://zkillboard.com/kill/136562938/">
                <span class="help-block text-danger" id="zmb-srp-error" style="display: none;"></span>
            </div>
            <div class="form-group">
                <label for="request_note">{{ trans('zmb-srp::zmb-srp.request_note') }}</label>
                <textarea class="form-control" name="request_note" id="request_note" rows="3"></textarea>
            </div>
        </div>
        <div class="card-footer">
            <div class="btn-group float-right" role="group">
                <button type="button" class="btn btn-default" id="zmb-srp-verify">{{ trans('zmb-srp::zmb-srp.verify') }}</button>
                <button type="submit" class="btn btn-primary" id="zmb-srp-submit">{{ trans('zmb-srp::zmb-srp.submit') }}</button>
            </div>
            <input type="hidden" name="kill_id" id="kill_id">
            <input type="hidden" name="kill_hash" id="kill_hash">
            <input type="hidden" name="character_id" id="character_id">
            <input type="hidden" name="ship_type_id" id="ship_type_id">
            <input type="hidden" name="ship_type_name" id="ship_type_name">
            <input type="hidden" name="zkb_value" id="zkb_value">
            <input type="hidden" name="zkb_points" id="zkb_points">
            <input type="hidden" name="srp_value_mode" id="srp_value_mode">
            <input type="hidden" name="srp_percent" id="srp_percent">
            <input type="hidden" name="srp_base_value" id="srp_base_value">
            <input type="hidden" name="srp_amount" id="srp_amount">
            <input type="hidden" name="submitted_url" id="submitted_url">
            <input type="hidden" name="zkb_payload" id="zkb_payload">
            {{ csrf_field() }}
        </div>
    </form>
</div>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.my_requests') }}</h3>
    </div>
    <div class="card-body">
        <table id="zmb-srp-requests" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.kill_id') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.pilot') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.ship') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.value') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.srp_amount') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.status') }}</th>
                    <th>{{ trans('zmb-srp::zmb-srp.submitted') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requests as $srp)
                <tr>
                    <td>
                        <a href="https://zkillboard.com/kill/{{ $srp->kill_id }}/" target="_blank">{{ $srp->kill_id }}</a>
                        @if ($srp->note())
                        <button type="button" class="btn btn-xs btn-link zmb-srp-note-button" data-toggle="modal" data-target="#zmb-srp-note" data-kill-id="{{ $srp->kill_id }}">
                            <i class="fa fa-comment"></i>
                        </button>
                        @endif
                    </td>
                    <td>
                        @if ($srp->character_id)
                        <span class="id-to-name" data-id="{{ $srp->character_id }}">{{ $srp->character_id }}</span>
                        @else
                        Unknown
                        @endif
                    </td>
                    <td>{{ $srp->ship_type_name ?: $srp->ship_type_id ?: 'Unknown' }}</td>
                    <td class="text-right">{{ number_format($srp->zkb_value, 2) }} ISK</td>
                    <td class="text-right">{{ number_format($srp->display_srp_amount, 2) }} ISK</td>
                    <td><span class="badge badge-{{ $srp->status_class }}">{{ $srp->status_label }}</span></td>
                    <td><span title="{{ $srp->created_at }}">{{ human_diff($srp->created_at) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('zmb-srp::includes.note-modal')
@stop

@section('right')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.kill_details') }}</h3>
    </div>
    <div class="card-body">
        <table class="table table-condensed">
            <tbody>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.kill_id') }}</th>
                    <td id="detail-kill-id">-</td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.pilot') }}</th>
                    <td><span id="detail-character">-</span></td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.ship') }}</th>
                    <td id="detail-ship">-</td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.value') }}</th>
                    <td id="detail-value">-</td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.srp_amount') }}</th>
                    <td id="detail-srp-amount">-</td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.srp_mode') }}</th>
                    <td id="detail-srp-mode">-</td>
                </tr>
                <tr>
                    <th>{{ trans('zmb-srp::zmb-srp.points') }}</th>
                    <td id="detail-points">-</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@stop

@push('javascript')
@include('web::includes.javascript.id-to-name')
<script type="application/javascript">
    $(function () {
        $('#zmb-srp-requests').DataTable();
        $('#zmb-srp-submit').hide();

        $('#zmb-srp-verify').on('click', function () {
            $('#zmb-srp-error').hide().text('');
            $('#zmb-srp-submit').hide();

            $.ajax({
                url: "{{ route('zmb-srp.verify') }}",
                dataType: 'json',
                data: { url: $('#zkill_url').val() },
                timeout: 20000
            }).done(function (result) {
                $('#kill_id').val(result.kill_id);
                $('#kill_hash').val(result.kill_hash);
                $('#character_id').val(result.character_id);
                $('#ship_type_id').val(result.ship_type_id);
                $('#ship_type_name').val(result.ship_type_name);
                $('#zkb_value').val(result.zkb_value);
                $('#zkb_points').val(result.zkb_points);
                $('#srp_value_mode').val(result.srp_value_mode);
                $('#srp_percent').val(result.srp_percent);
                $('#srp_base_value').val(result.srp_base_value);
                $('#srp_amount').val(result.srp_amount);
                $('#submitted_url').val(result.submitted_url);
                $('#zkb_payload').val(result.zkb_payload);

                $('#detail-kill-id').html('<a href="https://zkillboard.com/kill/' + result.kill_id + '/" target="_blank">' + result.kill_id + '</a>');
                $('#detail-character').replaceWith('<span id="detail-character" class="id-to-name" data-id="' + (result.character_id || '') + '">' + (result.character_id || 'Unknown') + '</span>');
                $('#detail-ship').text(result.ship_type_name || result.ship_type_id || 'Unknown');
                $('#detail-value').text(parseFloat(result.zkb_value || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ISK');
                $('#detail-srp-amount').text(parseFloat(result.srp_amount || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ISK');
                $('#detail-srp-mode').text(result.srp_percent + '% / ' + result.srp_value_mode);
                $('#detail-points').text(result.zkb_points || 0);
                ids_to_names();

                $('#zmb-srp-submit').show();
            }).fail(function (xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to verify zKillboard kill.';
                $('#zmb-srp-error').text(message).show();
            });
        });

        $('#zmb-srp-note').on('show.bs.modal', function (event) {
            var link = "{{ route('zmb-srp.note', 0) }}".replace('/0', '/' + $(event.relatedTarget).data('kill-id'));
            var modal = $(this);
            modal.find('.zmb-srp-note-content').text('');

            $.getJSON(link).done(function (note) {
                modal.find('.zmb-srp-note-content').text(note.note || '');
            });
        });

        ids_to_names();
    });
</script>
@endpush
