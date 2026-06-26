@extends('web::layouts.grids.8-4')

@section('title', trans('zmb-srp::zmb-srp.request'))
@section('page_header', trans('zmb-srp::zmb-srp.request'))

@push('head')
<style>
    .zmb-srp-panel { border-top: 3px solid #00a65a; }
    .zmb-srp-form-row { display: flex; gap: 10px; align-items: flex-end; }
    .zmb-srp-form-row .form-group { flex: 1; margin-bottom: 0; }
    .zmb-srp-preview { display: none; margin-top: 18px; border: 1px solid #d2d6de; border-radius: 4px; background: #f9fafc; }
    .zmb-srp-preview-head { display: flex; gap: 14px; align-items: center; padding: 14px; border-bottom: 1px solid #e5e7eb; }
    .zmb-srp-ship-icon { width: 64px; height: 64px; border-radius: 4px; background: #fff; border: 1px solid #d2d6de; object-fit: contain; }
    .zmb-srp-preview-title { margin: 0; font-size: 18px; line-height: 1.25; }
    .zmb-srp-preview-subtitle { color: #6b7280; margin-top: 4px; }
    .zmb-srp-stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .zmb-srp-stat { padding: 12px 14px; border-right: 1px solid #e5e7eb; }
    .zmb-srp-stat:last-child { border-right: 0; }
    .zmb-srp-stat-label { display: block; color: #6b7280; font-size: 12px; text-transform: uppercase; }
    .zmb-srp-stat-value { display: block; margin-top: 3px; font-weight: 600; }
    .zmb-srp-kill-link { font-weight: 600; }
    .zmb-srp-empty { color: #6b7280; padding: 16px; text-align: center; }
    .zmb-srp-status { white-space: nowrap; }
    @media (max-width: 991px) {
        .zmb-srp-form-row { display: block; }
        .zmb-srp-form-row .form-group { margin-bottom: 15px; }
        .zmb-srp-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .zmb-srp-stat { border-bottom: 1px solid #e5e7eb; }
    }
</style>
@endpush

@section('left')
<div class="card card-success zmb-srp-panel">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.request_new') }}</h3>
    </div>
    <form method="post" action="{{ route('zmb-srp.store') }}">
        <div class="card-body">
            <div class="zmb-srp-form-row">
                <div class="form-group">
                    <label for="zkill_url">{{ trans('zmb-srp::zmb-srp.zkill_url') }}</label>
                    <input type="text" class="form-control input-lg" id="zkill_url" placeholder="https://zkillboard.com/kill/135640044/">
                    <span class="help-block text-danger" id="zmb-srp-error" style="display: none;"></span>
                </div>
                <button type="button" class="btn btn-default btn-lg" id="zmb-srp-verify">
                    <i class="fas fa-search"></i> {{ trans('zmb-srp::zmb-srp.verify') }}
                </button>
            </div>

            <div class="zmb-srp-preview" id="zmb-srp-preview">
                <div class="zmb-srp-preview-head">
                    <img class="zmb-srp-ship-icon" id="detail-ship-icon" src="" alt="">
                    <div>
                        <h4 class="zmb-srp-preview-title">
                            <span id="detail-character">-</span>
                            <small>lost</small>
                            <span id="detail-ship">-</span>
                        </h4>
                        <div class="zmb-srp-preview-subtitle">
                            <span id="detail-kill-id">-</span>
                            <span class="text-muted"> | </span>
                            <span id="detail-points">0</span> points
                        </div>
                    </div>
                </div>
                <div class="zmb-srp-stat-grid">
                    <div class="zmb-srp-stat">
                        <span class="zmb-srp-stat-label">{{ trans('zmb-srp::zmb-srp.value') }}</span>
                        <span class="zmb-srp-stat-value" id="detail-value">-</span>
                    </div>
                    <div class="zmb-srp-stat">
                        <span class="zmb-srp-stat-label">{{ trans('zmb-srp::zmb-srp.srp_amount') }}</span>
                        <span class="zmb-srp-stat-value" id="detail-srp-amount">-</span>
                    </div>
                    <div class="zmb-srp-stat">
                        <span class="zmb-srp-stat-label">{{ trans('zmb-srp::zmb-srp.srp_mode') }}</span>
                        <span class="zmb-srp-stat-value" id="detail-srp-mode">-</span>
                    </div>
                    <div class="zmb-srp-stat">
                        <span class="zmb-srp-stat-label">{{ trans('zmb-srp::zmb-srp.ship') }}</span>
                        <span class="zmb-srp-stat-value" id="detail-ship-id">-</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="request_note">{{ trans('zmb-srp::zmb-srp.request_note') }}</label>
                <textarea class="form-control" name="request_note" id="request_note" rows="3"></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary float-right" id="zmb-srp-submit">
                <i class="fas fa-paper-plane"></i> {{ trans('zmb-srp::zmb-srp.submit') }}
            </button>
            <input type="hidden" name="kill_id" id="kill_id">
            <input type="hidden" name="kill_hash" id="kill_hash">
            <input type="hidden" name="character_id" id="character_id">
            <input type="hidden" name="character_name" id="character_name">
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
                        <a class="zmb-srp-kill-link" href="https://zkillboard.com/kill/{{ $srp->kill_id }}/" target="_blank">{{ $srp->kill_id }}</a>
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
                    <td class="zmb-srp-status"><span class="badge badge-{{ $srp->status_class }}">{{ $srp->status_label }}</span></td>
                    <td><span title="{{ $srp->created_at }}">{{ human_diff($srp->created_at) }}</span></td>
                </tr>
                @endforeach
                @if ($requests->isEmpty())
                <tr>
                    <td colspan="7" class="zmb-srp-empty">No SRP requests submitted yet.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@include('zmb-srp::includes.note-modal')
@stop

@section('right')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> {{ trans('zmb-srp::zmb-srp.kill_details') }}</h3>
    </div>
    <div class="card-body">
        <p class="text-muted">
            Paste a zKillboard kill URL, verify it, then submit the calculated SRP request.
        </p>
        <dl>
            <dt>Accepted format</dt>
            <dd><code>https://zkillboard.com/kill/135640044/</code></dd>
            <dt>Calculation</dt>
            <dd>Uses the configured SRP value base and percent at verification time.</dd>
            <dt>Data source</dt>
            <dd>zKillboard value data plus ESI killmail details when needed.</dd>
        </dl>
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
            var verifyButton = $(this);
            $('#zmb-srp-error').hide().text('');
            $('#zmb-srp-submit').hide();
            $('#zmb-srp-preview').hide();
            verifyButton.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ trans('zmb-srp::zmb-srp.verify') }}');

            $.ajax({
                url: "{{ route('zmb-srp.verify') }}",
                dataType: 'json',
                data: { url: $('#zkill_url').val() },
                timeout: 20000
            }).done(function (result) {
                $('#kill_id').val(result.kill_id);
                $('#kill_hash').val(result.kill_hash);
                $('#character_id').val(result.character_id);
                $('#character_name').val(result.character_name);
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
                $('#detail-ship-id').text(result.ship_type_id || 'Unknown');
                $('#detail-value').text(parseFloat(result.zkb_value || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ISK');
                $('#detail-srp-amount').text(parseFloat(result.srp_amount || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ISK');
                $('#detail-srp-mode').text(result.srp_percent + '% / ' + result.srp_value_mode);
                $('#detail-points').text(result.zkb_points || 0);
                $('#detail-ship-icon').attr('src', result.ship_type_id ? 'https://image.eveonline.com/Type/' + result.ship_type_id + '_64.png' : '');
                ids_to_names();

                $('#zmb-srp-preview').show();
                $('#zmb-srp-submit').show();
            }).fail(function (xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to verify zKillboard kill.';
                $('#zmb-srp-error').text(message).show();
            }).always(function () {
                verifyButton.prop('disabled', false).html('<i class="fas fa-search"></i> {{ trans('zmb-srp::zmb-srp.verify') }}');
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
