@extends('layouts.app')

@section('title', 'Edit Carrier')
@section('page-title', 'Edit Carrier')
@section('page-subtitle', 'Update carrier information')

@section('content')
    <div class="card" style="max-width: 680px;">
        <form method="POST" action="{{ route('carriers.update', $carrier->id) }}">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Carrier Name *</label>
                    <input type="text" name="name" value="{{ old('name', $carrier->name) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Code *</label>
                    <input type="text" name="code" value="{{ old('code', $carrier->code) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Country *</label>
                    <input type="text" name="country" value="{{ old('country', $carrier->country) }}" required style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $carrier->contact_email) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $carrier->phone) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Website</label>
                    <input type="url" name="website" value="{{ old('website', $carrier->website) }}" style="width:100%; padding:10px 12px; border:1.5px solid #E2E8F0; border-radius:10px;">
                </div>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn-orange">Update Carrier</button>
                <a href="{{ route('carriers.index') }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
