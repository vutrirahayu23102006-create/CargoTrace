@extends('layouts.app')

@section('title', 'Add Carrier')
@section('page-title', 'Add New Carrier')
@section('page-subtitle', 'Register a new shipping carrier partner')

@section('content')
    <div class="card" style="max-width: 680px;">
        <form method="POST" action="{{ route('carriers.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Carrier Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Code *</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="e.g. MAERSK" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Country *</label>
                    <input type="text" name="country" value="{{ old('country') }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email') }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Website</label>
                    <input type="url" name="website" value="{{ old('website') }}" placeholder="https://..." style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn-orange">Save Carrier</button>
                <a href="{{ route('carriers.index') }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
