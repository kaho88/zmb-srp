@extends('web::layouts.grids.12')

@section('title', trans('zmb-srp::zmb-srp.settings'))
@section('page_header', trans('zmb-srp::zmb-srp.settings'))

@section('full')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ trans('zmb-srp::zmb-srp.settings') }}</h3>
    </div>
    <form method="post" action="{{ route('zmb-srp.settings.save') }}">
        <div class="card-body">
            <div class="form-group">
                <label for="srp_value_mode">{{ trans('zmb-srp::zmb-srp.srp_value_mode') }}</label>
                <select class="form-control" id="srp_value_mode" name="srp_value_mode">
                    @php($mode = setting('kaho88_zmb_srp_value_mode', true) ?: 'ship_fit')
                    <option value="ship_fit" @if($mode === 'ship_fit') selected @endif>{{ trans('zmb-srp::zmb-srp.srp_mode_ship_fit') }}</option>
                    <option value="ship" @if($mode === 'ship') selected @endif>{{ trans('zmb-srp::zmb-srp.srp_mode_ship') }}</option>
                    <option value="all" @if($mode === 'all') selected @endif>{{ trans('zmb-srp::zmb-srp.srp_mode_all') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label for="srp_percent">{{ trans('zmb-srp::zmb-srp.srp_percent') }}</label>
                @php($percent = setting('kaho88_zmb_srp_percent', true))
                <input type="number" class="form-control" id="srp_percent" name="srp_percent" min="0" max="100" step="0.01" value="{{ $percent === null || $percent === '' ? 90 : $percent }}">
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
            {{ csrf_field() }}
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary float-right">{{ trans('zmb-srp::zmb-srp.save') }}</button>
        </div>
    </form>
</div>
@stop
