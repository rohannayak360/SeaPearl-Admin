@extends('layouts.admin')

@section('content')
<style>
    .form-control,
    .form-select{
        height:36px;
        font-size:14px;
        padding:4px 10px;
    }
    .rule-list{
        margin: 8px 0 0;
        padding-left: 18px;
    }
    .rule-invalid{
        color:#dc3545;
    }
    .rule-valid{
        color:#198754;
    }
</style>
<div class="container-fluid">

    <h2 class="mb-4">Edit User</h2>

    <div class="card shadow-sm" style="max-width: 900px ;width:100;">
        <div class="card-header bg-light">
            <strong>USER DETAILS</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name" name="name" value="{{ old('name', $user->name) }}">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" name="email" value="{{ old('email', $user->email) }}">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password (optional) -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                      <input type="text" 
id="edit_password" 
class="form-control @error('password') is-invalid @enderror" 
name="password"
value="{{ old('password', $user->password) }}">

                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#edit_password" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <ul class="rule-list small d-none" id="edit-password-rules">
                        <li class="rule-invalid" data-rule="min">Minimum 8 characters</li>
                        <li class="rule-invalid" data-rule="lower">At least 1 lowercase letter</li>
                        <li class="rule-invalid" data-rule="upper">At least 1 uppercase letter</li>
                        <li class="rule-invalid" data-rule="number">At least 1 number</li>
                        <li class="rule-invalid" data-rule="special">At least 1 special character (@$!%*?&)</li>
                        <li class="rule-invalid" data-rule="nospace">No spaces</li>
                    </ul>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group">
                       <input type="text" 
id="edit_password_confirmation" 
class="form-control" 
name="password_confirmation"
value="{{ old('password', $user->password) }}">
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#edit_password_confirmation" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-none" id="edit-password-match-error">
                        Password and confirm password do not match.
                    </div>
                </div>

                <!-- About -->
                <div class="mb-3">
                    <label class="form-label">About *</label>
                    <textarea class="form-control @error('about') is-invalid @enderror" rows="4" placeholder="Write something about user" name="about">{{ old('about', $user->about) }}</textarea>
                    @error('about')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label class="form-label">Role *</label>
                    <div class="position-relative">
                        <select class="form-select pe-5 @error('role_id') is-invalid @enderror" name="role_id">
                            <option disabled value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <i class="bi bi-chevron-down position-absolute top-50 end-0 translate-middle-y me-3 text-muted pointer-events-none"></i>
                        @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const password = document.getElementById("edit_password");
    const confirm = document.getElementById("edit_password_confirmation");
    const error = document.getElementById("edit-password-match-error");
    const ruleList = document.getElementById("edit-password-rules");
    const toggles = document.querySelectorAll(".toggle-password");

    function checkMatch() {
        if (!password || !confirm) return true;
        const mismatch = confirm.value.length > 0 && password.value !== confirm.value;
        if (mismatch) {
            error.classList.remove("d-none");
            error.classList.add("d-block");
            confirm.classList.add("is-invalid");
            confirm.setCustomValidity("Passwords do not match");
        } else {
            error.classList.add("d-none");
            error.classList.remove("d-block");
            confirm.classList.remove("is-invalid");
            confirm.setCustomValidity("");
        }
        return !mismatch;
    }

    function checkPasswordRules() {
        if (!password || !ruleList) return true;
        const val = password.value;
        if (val.length === 0) {
            ruleList.classList.add("d-none");
        } else {
            ruleList.classList.remove("d-none");
        }
        const rules = {
            min: val.length >= 8,
            lower: /[a-z]/.test(val),
            upper: /[A-Z]/.test(val),
            number: /[0-9]/.test(val),
            special: /[^A-Za-z0-9]/.test(val),
            nospace: !/\s/.test(val),
        };

        ruleList.querySelectorAll("li").forEach(function (item) {
            const key = item.getAttribute("data-rule");
            const valid = !!rules[key];
            item.classList.toggle("rule-valid", valid);
            item.classList.toggle("rule-invalid", !valid);
        });
    }

    toggles.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const target = document.querySelector(btn.getAttribute("data-target"));
            if (!target) return;
            const isPassword = target.type === "password";
            target.type = isPassword ? "text" : "password";
            const icon = btn.querySelector("i");
            if (icon) {
                icon.classList.toggle("bi-eye");
                icon.classList.toggle("bi-eye-slash");
            }
        });
    });

    password.addEventListener("input", checkMatch);
    password.addEventListener("input", checkPasswordRules);
    confirm.addEventListener("input", checkMatch);
});
</script>

@endsection

