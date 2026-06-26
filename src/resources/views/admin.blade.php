@extends('web::layouts.grids.12')

@section('title', trans('zmb-srp::zmb-srp.admin'))
@section('page_header', trans('zmb-srp::zmb-srp.admin'))

@section('full')
<div class="card card-primary card-solid">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.admin') }}</h3>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link active" href="#zmb-srp-pending" data-toggle="tab">Pending</a></li>
            <li class="nav-item"><a class="nav-link" href="#zmb-srp-completed" data-toggle="tab">Completed</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="zmb-srp-pending">
                <table id="zmb-srp-table-pending" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>{{ trans('zmb-srp::zmb-srp.kill_id') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.pilot') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.submitted_by') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.ship') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.value') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.srp_amount') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.status') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.submitted') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.action') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.notes') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.changed_by') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $srp)
                        @if (in_array($srp->status, [0, 1, 99]))
                        <tr>
                            <td><a href="https://zkillboard.com/kill/{{ $srp->kill_id }}/" target="_blank">{{ $srp->kill_id }}</a></td>
                            <td>
                                @if ($srp->character_id)
                                <span class="id-to-name" data-id="{{ $srp->character_id }}">{{ $srp->character_id }}</span>
                                @else
                                Unknown
                                @endif
                            </td>
                            <td>{{ $srp->user ? $srp->user->name : 'User Missing' }}</td>
                            <td>{{ $srp->ship_type_name ?: $srp->ship_type_id ?: 'Unknown' }}</td>
                            <td class="text-right">{{ number_format($srp->zkb_value, 2) }} ISK</td>
                            <td class="text-right">
                                {{ number_format($srp->display_srp_amount, 2) }} ISK
                                <br><small>{{ $srp->srp_percent }}% / {{ $srp->srp_value_mode }}</small>
                            </td>
                            <td id="zmb-status-{{ $srp->kill_id }}"><span class="badge badge-{{ $srp->status_class }}">{{ $srp->status_label }}</span></td>
                            <td><span title="{{ $srp->created_at }}">{{ human_diff($srp->created_at) }}</span></td>
                            <td>
                                <button type="button" class="btn btn-xs btn-warning zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="pending">Pending</button>
                                <button type="button" class="btn btn-xs btn-danger zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="reject">Reject</button>
                                <button type="button" class="btn btn-xs btn-success zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="approve">Approve</button>
                                <button type="button" class="btn btn-xs btn-primary zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="paid">Paid Out</button>
                                @can('zmb-srp.delete')
                                <button type="button" class="btn btn-xs btn-info zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="delete">Delete</button>
                                @endcan
                            </td>
                            <td>
                                @if ($srp->note())
                                <button type="button" class="btn btn-xs btn-link zmb-srp-note-button" data-toggle="modal" data-target="#zmb-srp-note" data-kill-id="{{ $srp->kill_id }}"><i class="fa fa-comment"></i></button>
                                @endif
                                <button type="button" class="btn btn-xs btn-link zmb-srp-note-edit-button" data-toggle="modal" data-target="#zmb-srp-note-edit" data-kill-id="{{ $srp->kill_id }}"><i class="fas fa-pencil-alt"></i></button>
                            </td>
                            <td id="zmb-approver-{{ $srp->kill_id }}">{{ $srp->approver }}</td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane" id="zmb-srp-completed">
                <table id="zmb-srp-table-completed" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>{{ trans('zmb-srp::zmb-srp.kill_id') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.pilot') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.submitted_by') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.ship') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.value') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.srp_amount') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.status') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.submitted') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.notes') }}</th>
                            <th>{{ trans('zmb-srp::zmb-srp.changed_by') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $srp)
                        @if (in_array($srp->status, [-1, 2]))
                        <tr>
                            <td><a href="https://zkillboard.com/kill/{{ $srp->kill_id }}/" target="_blank">{{ $srp->kill_id }}</a></td>
                            <td>
                                @if ($srp->character_id)
                                <span class="id-to-name" data-id="{{ $srp->character_id }}">{{ $srp->character_id }}</span>
                                @else
                                Unknown
                                @endif
                            </td>
                            <td>{{ $srp->user ? $srp->user->name : 'User Missing' }}</td>
                            <td>{{ $srp->ship_type_name ?: $srp->ship_type_id ?: 'Unknown' }}</td>
                            <td class="text-right">{{ number_format($srp->zkb_value, 2) }} ISK</td>
                            <td class="text-right">
                                {{ number_format($srp->display_srp_amount, 2) }} ISK
                                <br><small>{{ $srp->srp_percent }}% / {{ $srp->srp_value_mode }}</small>
                            </td>
                            <td id="zmb-status-{{ $srp->kill_id }}">
                                <span class="badge badge-{{ $srp->status_class }}">{{ $srp->status_label }}</span>
                                @can('zmb-srp.delete')
                                <button type="button" class="btn btn-xs btn-info zmb-status-button" data-kill-id="{{ $srp->kill_id }}" data-action="delete">Delete?</button>
                                @endcan
                            </td>
                            <td><span title="{{ $srp->created_at }}">{{ human_diff($srp->created_at) }}</span></td>
                            <td>
                                @if ($srp->note())
                                <button type="button" class="btn btn-xs btn-link zmb-srp-note-button" data-toggle="modal" data-target="#zmb-srp-note" data-kill-id="{{ $srp->kill_id }}"><i class="fa fa-comment"></i></button>
                                @else
                                -
                                @endif
                            </td>
                            <td id="zmb-approver-{{ $srp->kill_id }}">{{ $srp->approver }}</td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('zmb-srp::includes.note-modal')
@include('zmb-srp::includes.note-edit-modal')
@stop

@push('javascript')
@include('web::includes.javascript.id-to-name')
<script type="application/javascript">
    $(function () {
        $('#zmb-srp-table-pending').DataTable();
        $('#zmb-srp-table-completed').DataTable();

        $('.zmb-status-button').on('click', function () {
            var button = $(this);
            var url = "{{ url('zmb-srp/admin') }}/" + button.data('kill-id') + "/" + button.data('action');

            $.ajax({
                url: url,
                dataType: 'json',
                timeout: 10000
            }).done(function (result) {
                $('#zmb-status-' + result.kill_id).html('<span class="badge badge-' + result.class + '">' + result.label + '</span>');
                $('#zmb-approver-' + result.kill_id).text(result.approver || '');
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

        $('#zmb-srp-note-edit').on('show.bs.modal', function (event) {
            var killId = $(event.relatedTarget).data('kill-id');
            var link = "{{ route('zmb-srp.note', 0) }}".replace('/0', '/' + killId);
            var modal = $(this);

            modal.find('input[name="kill_id"]').val(killId);
            modal.find('textarea[name="note"]').val('');

            $.getJSON(link).done(function (note) {
                modal.find('textarea[name="note"]').val(note.note || '');
            });
        });

        ids_to_names();
    });
</script>
@endpush
