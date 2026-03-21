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

    <h2 class="mb-4">Add User</h2>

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
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name" name="name" value="{{ old('name') }}">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" name="email" value="{{ old('email') }}">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="text-danger small mt-1 d-none" id="email-error">This email is already used. Please choose another.</div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password *</label>
                    <div class="input-group">
                        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" name="password">
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <ul class="rule-list small d-none" id="password-rules">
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
                    <label class="form-label">Confirm Password *</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" class="form-control" placeholder="Confirm password" name="password_confirmation">
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-none" id="password-match-error">
                        Password and confirm password do not match.
                    </div>
                </div>

                <!-- About -->
                <div class="mb-3">
                    <label class="form-label">About *</label>
                    <textarea class="form-control @error('about') is-invalid @enderror" rows="4" placeholder="Write something about user" name="about">{{ old('about') }}</textarea>
                    @error('about')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label class="form-label">Role *</label>
                    <div class="position-relative">
                        <select class="form-select pe-5 @error('role_id') is-invalid @enderror" name="role_id">
                            <option selected disabled value="">Select Role</option>
                            @forelse($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                            @empty
                                <option disabled>No roles found</option>
                            @endforelse
                        </select>
                        <i class="bi bi-chevron-down position-absolute top-50 end-0 translate-middle-y me-3 text-muted pointer-events-none"></i>
                        @error('role_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <button type="submit" id="submit-btn" class="btn btn-primary">Submit</button>
            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const password = document.getElementById("password");
    const confirm = document.getElementById("password_confirmation");
    const error = document.getElementById("password-match-error");
    const email = document.getElementById("email");
    const emailError = document.getElementById("email-error");
    const submitBtn = document.getElementById("submit-btn");
    const ruleList = document.getElementById("password-rules");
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
            nospace: !/\\s/.test(val),
        };

        let allValid = true;
        ruleList.querySelectorAll("li").forEach(function (item) {
            const key = item.getAttribute("data-rule");
            const valid = !!rules[key];
            item.classList.toggle("rule-valid", valid);
            item.classList.toggle("rule-invalid", !valid);
            if (!valid) {
                allValid = false;
            }
        });

        return allValid;
    }

    let emailTimer = null;
    function checkEmail() {
        if (!email) return Promise.resolve(true);
        const val = email.value.trim();
        email.classList.remove("is-invalid");
        emailError.classList.add("d-none");

        if (!val) {
            return Promise.resolve(false);
        }

        if (!email.checkValidity()) {
            return Promise.resolve(false);
        }

        return fetch(`{{ route('users.check_email') }}?email=${encodeURIComponent(val)}`)
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.exists) {
                    email.classList.add("is-invalid");
                    emailError.textContent = "This email is already used. Please choose another.";
                    emailError.classList.remove("d-none");
                    return false;
                }
                return true;
            })
            .catch(function () {
                return true;
            });
    }

    function updateSubmitState() {
        Promise.resolve(checkEmail()).then(function (emailOk) {
            const passOk = checkPasswordRules();
            const matchOk = checkMatch();
            submitBtn.disabled = !(passOk && matchOk && emailOk);
        });
    }

    password.addEventListener("input", checkMatch);
    password.addEventListener("input", checkPasswordRules);
    password.addEventListener("input", updateSubmitState);
    confirm.addEventListener("input", checkMatch);
    confirm.addEventListener("input", updateSubmitState);
    email.addEventListener("input", function () {
        if (emailTimer) clearTimeout(emailTimer);
        emailTimer = setTimeout(function () {
            checkEmail().then(updateSubmitState);
        }, 400);
    });

    document.querySelector("form").addEventListener("submit", function (e) {
        const passOk = checkPasswordRules();
        const matchOk = checkMatch();
        if (!passOk || !matchOk) {
            e.preventDefault();
            confirm.focus();
            updateSubmitState();
        }
    });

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

    updateSubmitState();
});
</script>

@endsection

