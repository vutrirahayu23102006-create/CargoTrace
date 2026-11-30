@extends('layouts.app')

@section('title', 'Delay Rules Settings')
@section('page-title', 'Delay Rules Settings')
@section('page-subtitle', 'Configure deterministic ETA delay severity thresholds')

@section('content')
    <div class="card" style="max-width: 720px;">
        <div class="card-header">
            <h2>⚙️ Delay Severity Thresholds</h2>
        </div>
        <p style="font-size: 13.5px; color: #64748B; line-height: 1.6; margin-bottom: 20px;">
            When a shipment's <strong>Estimated Arrival Time</strong> exceeds its <strong>Expected Arrival Time</strong>, CargoTrace classifies delay severity using these configurable hour thresholds:
        </p>

        <form method="POST" action="{{ route('settings.delay-rules.update') }}">
            @csrf
            @method('PATCH')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="low_max_hours" style="display:block; font-size:13px; font-weight:700; margin-bottom:6px;">LOW Severity Max (Hours)</label>
                    <input type="number" step="0.1" id="low_max_hours" name="low_max_hours" value="{{ old('low_max_hours', $delayRule->low_max_hours) }}" required style="width:100%; padding:11px 13px; border:1.5px solid #E2E8F0; border-radius:10px; font-size:14px;">
                    <small style="color:#64748B; font-size:12px;">0 to this value = LOW</small>
                </div>

                <div>
                    <label for="medium_max_hours" style="display:block; font-size:13px; font-weight:700; margin-bottom:6px;">MEDIUM Severity Max (Hours)</label>
                    <input type="number" step="0.1" id="medium_max_hours" name="medium_max_hours" value="{{ old('medium_max_hours', $delayRule->medium_max_hours) }}" required style="width:100%; padding:11px 13px; border:1.5px solid #E2E8F0; border-radius:10px; font-size:14px;">
                    <small style="color:#64748B; font-size:12px;">Above MEDIUM max = HIGH</small>
                </div>
            </div>

            <button type="submit" class="btn-orange">Save Delay Rules</button>
        </form>
    </div>
@endsection
