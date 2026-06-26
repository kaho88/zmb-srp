@extends('web::layouts.grids.12')

@section('title', trans('zmb-srp::zmb-srp.settings'))
@section('page_header', trans('zmb-srp::zmb-srp.settings'))

@push('head')
<style>
    .zmb-settings-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(280px, 380px); gap: 18px; }
    .zmb-settings-aside { border-left: 3px solid #3c8dbc; padding-left: 14px; color: #6b7280; }
    .zmb-settings-aside h4 { margin-top: 0; color: #374151; }
    .zmb-settings-mode { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
    .zmb-settings-mode label { border: 1px solid #d2d6de; border-radius: 4px; padding: 10px; cursor: pointer; font-weight: 400; background: #fff; }
    .zmb-settings-mode input { margin-right: 6px; }
    @media (max-width: 991px) {
        .zmb-settings-grid { display: block; }
        .zmb-settings-aside { margin-top: 18px; }
        .zmb-settings-mode { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('full')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.settings') }}</h3>
    </div>
    <form method="post" action="{{ route('zmb-srp.settings.save') }}">
        <div class="card-body">
            <div class="zmb-settings-grid">
                <div>
                    <div class="form-group">
                        <label>{{ trans('zmb-srp::zmb-srp.srp_value_mode') }}</label>
                        @php($mode = setting('kaho88_zmb_srp_value_mode', true) ?: 'ship_fit')
                        <div class="zmb-settings-mode">
                            <label><input type="radio" name="srp_value_mode" value="ship_fit" @if($mode === 'ship_fit') checked @endif> {{ trans('zmb-srp::zmb-srp.srp_mode_ship_fit') }}</label>
                            <label><input type="radio" name="srp_value_mode" value="ship" @if($mode === 'ship') checked @endif> {{ trans('zmb-srp::zmb-srp.srp_mode_ship') }}</label>
                            <label><input type="radio" name="srp_value_mode" value="all" @if($mode === 'all') checked @endif> {{ trans('zmb-srp::zmb-srp.srp_mode_all') }}</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="srp_percent">{{ trans('zmb-srp::zmb-srp.srp_percent') }}</label>
                        @php($percent = setting('kaho88_zmb_srp_percent', true))
                        <div class="input-group">
                            <input type="number" class="form-control" id="srp_percent" name="srp_percent" min="0" max="100" step="0.01" value="{{ $percent === null || $percent === '' ? 90 : $percent }}">
                            <span class="input-group-addon">%</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="discord_webhook_url">{{ trans('zmb-srp::zmb-srp.discord_webhook_url') }}</label>
                        <input type="url" class="form-control" id="discord_webhook_url" name="discord_webhook_url" value="{{ setting('kaho88_zmb_srp_discord_webhook_url', true) }}">
                    </div>
                    <div class="form-group">
                        <label for="discord_mention">{{ trans('zmb-srp::zmb-srp.discord_mention') }}</label>
                        <input type="text" class="form-control" id="discord_mention" name="discord_mention" value="{{ setting('kaho88_zmb_srp_discord_mention', true) }}" placeholder="<@&1234567890>">
                        <span class="help-block">{{ trans('zmb-srp::zmb-srp.discord_mention_help') }}</span>
                    </div>
                </div>
                <div class="zmb-settings-aside">
                    <h4>Current policy</h4>
                    <p>New requests keep the calculated amount from the moment they are verified.</p>
                    <p>Changing these settings affects future submissions only.</p>
                </div>
            </div>
            {{ csrf_field() }}
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary float-right">{{ trans('zmb-srp::zmb-srp.save') }}</button>
        </div>
    </form>
</div>
@stop
