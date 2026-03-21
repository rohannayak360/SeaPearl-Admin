@extends('layouts.admin')

@section('content')
<style>
    :root{
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --muted: #6b7280;
        --accent: #0f8a63;
        --accent-dark: #0b5b5a;
    }
    .settings-shell{
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 24px;
    }
    .settings-card{
        border: 1px solid var(--card-border);
        border-radius: 16px;
        overflow: hidden;
        background: var(--card-bg);
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    }
    .settings-head{
        padding: 16px 24px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .settings-body{
        padding: 22px 24px;
    }
    .settings-label{
        font-weight: 600;
        color: #0f172a;
    }
    .settings-logo{
        width: 140px;
        height: 140px;
        border-radius: 16px;
        object-fit: cover;
        border: 1px dashed #d1d5db;
        background: #f8fafc;
        display: block;
    }
    .logo-wrap{
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .logo-note{
        font-size: 12px;
        color: var(--muted);
    }
    .hotel-form{
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .hotel-form .span-2{
        grid-column: span 2;
    }
    .modern-input{
        border-radius: 12px;
        padding: 10px 12px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
    }
    .modern-input:focus{
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(15,138,99,0.15);
    }
    .action-bar{
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 10px;
    }
    .btn-primary-solid{
        background: var(--accent);
        border: none;
        color: #fff;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
    }
    .btn-primary-solid:hover{
        background: var(--accent-dark);
    }
    .info-card{
        padding: 18px 20px;
        border-radius: 16px;
        background: linear-gradient(180deg, #0f172a, #111827);
        color: #e5e7eb;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .info-card h5{
        margin-bottom: 10px;
    }
    .info-item{
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        color: #cbd5f5;
    }
    .info-item i{
        color: #8ee0c8;
    }
    @media (max-width: 992px){
        .settings-shell{
            grid-template-columns: 1fr;
        }
        .hotel-form{
            grid-template-columns: 1fr;
        }
        .hotel-form .span-2{
            grid-column: span 1;
        }
    }
</style>

<div class="container-fluid"><br>
    <h2 class="mb-4">Hotel Settings</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="settings-shell">
        <div class="card settings-card">
            <div class="card-header bg-white settings-head">
                <strong>Hotel DETAILS</strong>
                <form action="{{ route('settings.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label class="form-label mb-0">Hotel</label>
                    <select name="role_id" class="form-select" style="max-width:240px;">
                        <option value="">Select Hotel</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected(($selectedRoleId ?? '') == $role->id)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-secondary" type="submit">Load</button>
                </form>
            </div>
            <div class="settings-body">
                <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $selectedRoleId ?? '' }}">

                    <div class="hotel-form">
                        <div class="span-2">
                            <label class="settings-label">Vendor Name *</label>
                            <input type="text" name="name" class="form-control modern-input @error('name') is-invalid @enderror"
                                   value="{{ old('name', $setting->name ?? '') }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="settings-label">Email *</label>
                            <input type="email" name="email" class="form-control modern-input @error('email') is-invalid @enderror"
                                   value="{{ old('email', $setting->email ?? '') }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="settings-label">Phone</label>
                            <input type="text" name="phone" class="form-control modern-input @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $setting->phone ?? '') }}">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="span-2">
                            <label class="settings-label">Address</label>
                            <input type="text" name="address" class="form-control modern-input @error('address') is-invalid @enderror"
                                   value="{{ old('address', $setting->address ?? '') }}">
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="span-2">
                            <label class="settings-label">Logo</label>
                            <input type="file" name="logo" id="logo-input" class="form-control modern-input @error('logo') is-invalid @enderror" accept="image/*">
                            @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="action-bar">
                        <button class="btn-primary-solid" type="submit">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="info-card">
            <div class="logo-wrap">
                @if(!empty($setting?->logo))
                    <img class="settings-logo" id="logo-preview" src="{{ asset('storage/' . $setting->logo) }}" alt="Vendor Logo">
                @else
                    <img class="settings-logo" id="logo-preview" src="https://via.placeholder.com/140x140?text=Logo" alt="Vendor Logo">
                @endif
                <div class="logo-note">Logo preview (updates instantly)</div>
            </div>
            <hr class="border-light">
            <h5>{{ $setting->name ?? 'Vendor Name' }}</h5>
            <div class="info-item"><i class="bi bi-envelope"></i> {{ $setting->email ?? 'email@example.com' }}</div>
            <div class="info-item"><i class="bi bi-telephone"></i> {{ $setting->phone ?? 'Phone not set' }}</div>
            <div class="info-item"><i class="bi bi-geo-alt"></i> {{ $setting->address ?? 'Address not set' }}</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoInput = document.getElementById('logo-input');
    const logoPreview = document.getElementById('logo-preview');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function () {
            const file = logoInput.files && logoInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                logoPreview.src = e.target.result;
                const headerAvatar = document.getElementById('admin-avatar');
                if (headerAvatar) {
                    headerAvatar.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endsection
