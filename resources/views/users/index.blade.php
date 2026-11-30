@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')
@section('page-subtitle', 'Manage CargoTrace users, roles, and access permissions')

@section('content')
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                   style="padding:10px 14px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;min-width:220px;background:#FFF;">
            <select name="role" style="padding:10px 14px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;background:#FFF;">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
            </select>
            <button type="submit" class="btn-orange">Search</button>
            <a href="{{ route('users.index') }}" class="btn-outline">Reset</a>
        </form>
    </div>

    {{-- Create New User --}}
    <div class="card">
        <div class="card-header">
            <h2>➕ Add New User</h2>
        </div>
        <form method="POST" action="{{ route('users.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
            @csrf
            <div>
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;">Name *</label>
                <input type="text" name="name" required placeholder="Full Name"
                       style="width:100%;padding:9px 12px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;background:#FFF;">
            </div>
            <div>
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;">Email *</label>
                <input type="email" name="email" required placeholder="user@cargotrace.test"
                       style="width:100%;padding:9px 12px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;background:#FFF;">
            </div>
            <div>
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;">Role *</label>
                <select name="role" required style="width:100%;padding:9px 12px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;background:#FFF;">
                    <option value="customer">Customer</option>
                    <option value="operator">Operator</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:5px;">Password *</label>
                <input type="password" name="password" minlength="8" required placeholder="Min 8 characters"
                       style="width:100%;padding:9px 12px;border:1.5px solid #F5DFD3;border-radius:10px;font-size:13px;background:#FFF;">
            </div>
            <div>
                <button type="submit" class="btn-orange" style="width:100%;justify-content:center;">Create User</button>
            </div>
        </form>
    </div>

    {{-- Users List --}}
    <div class="card" style="overflow-x:auto;">
        <div class="card-header">
            <h2>👥 Users Directory</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <strong>{{ $u->name }}</strong>
                            @if($u->id === auth()->id())
                                <span style="font-size:11px;color:#EA580C;font-weight:700;">(You)</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('users.update', $u->id) }}" style="display:flex;gap:6px;align-items:center;">
                                @csrf
                                @method('PUT')
                                <select name="role" style="padding:5px 8px;border:1px solid #F5DFD3;border-radius:8px;font-size:12px;background:#FFF;">
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                <button type="submit" class="btn-outline" style="padding:5px 10px;font-size:11.5px;">Update</button>
                            </form>
                        </td>
                        <td>{{ $u->created_at?->format('d M Y') }}</td>
                        <td>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" onsubmit="return confirm('Delete user {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#FEE2E2;color:#B91C1C;border:none;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;">Delete</button>
                                </form>
                            @else
                                <span style="font-size:12px;color:#9A6B56;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:#94A3B8;">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">{{ $users->links() }}</div>
    </div>
@endsection
