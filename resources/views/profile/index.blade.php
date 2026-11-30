@extends('layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your account information and password')

@section('content')
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
        {{-- Profile Information --}}
        <div class="card">
            <div class="card-header">
                <h2>👤 Account Information</h2>
                <span class="badge" style="background:#FFEDD5;color:#C2410C;text-transform:capitalize;">{{ $user->role }}</span>
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 14px;">
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#2B1912;">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           style="width:100%;padding:10px 12px;border:1.5px solid #F5DFD3;border-radius:10px;background:#FFF;font-family:inherit;">
                </div>
                <div style="margin-bottom: 18px;">
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#2B1912;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           style="width:100%;padding:10px 12px;border:1.5px solid #F5DFD3;border-radius:10px;background:#FFF;font-family:inherit;">
                </div>
                <button type="submit" class="btn-orange">Save Changes</button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="card">
            <div class="card-header">
                <h2>🔒 Change Password</h2>
            </div>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 14px;">
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#2B1912;">Current Password</label>
                    <input type="password" name="current_password" required
                           style="width:100%;padding:10px 12px;border:1.5px solid #F5DFD3;border-radius:10px;background:#FFF;font-family:inherit;">
                </div>
                <div style="margin-bottom: 14px;">
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#2B1912;">New Password</label>
                    <input type="password" name="password" minlength="8" required
                           style="width:100%;padding:10px 12px;border:1.5px solid #F5DFD3;border-radius:10px;background:#FFF;font-family:inherit;">
                </div>
                <div style="margin-bottom: 18px;">
                    <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#2B1912;">Confirm New Password</label>
                    <input type="password" name="password_confirmation" minlength="8" required
                           style="width:100%;padding:10px 12px;border:1.5px solid #F5DFD3;border-radius:10px;background:#FFF;font-family:inherit;">
                </div>
                <button type="submit" class="btn-orange">Update Password</button>
            </form>
        </div>
    </div>
@endsection
