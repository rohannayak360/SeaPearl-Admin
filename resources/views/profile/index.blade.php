@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">Update Profile</h2>

    <!-- ============================= -->
    <!-- PROFILE DETAILS CARD -->
    <!-- ============================= -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-semibold">
            PROFILE DETAILS
        </div>

        <div class="card-body">

            <!-- Profile Image Upload Box -->
            <div class="upload-box text-center" onclick="document.getElementById('profileImage').click();">
                <input type="file" id="profileImage" name="profile_image" hidden>
                <span>click here to select a file</span>
            </div>


            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" placeholder="User Name" value="Seapearl Admin">
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="User Email" value="admin@example.com">
            </div>

            <!-- Phone -->
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" class="form-control" placeholder="User Phone Number">
            </div>

            <!-- Country -->
            <div class="mb-3">
                <label class="form-label">Country</label>
                <input type="text" class="form-control" placeholder="Enter Country">
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" placeholder="User Address">
            </div>

            <div class="text-end">
                <button class="btn btn-success px-4">
                    Update Profile
                </button>
            </div>

        </div>
    </div>

    <!-- ============================= -->
    <!-- CHANGE PASSWORD CARD -->
    <!-- ============================= -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">
            CHANGE PASSWORD
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" class="form-control" placeholder="Current Password">
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" class="form-control" placeholder="New Password">
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" class="form-control" placeholder="Confirm Password">
            </div>

            <div class="text-end">
                <button class="btn btn-success px-4">
                    Update Password
                </button>
            </div>

        </div>
    </div>

</div>

@endsection
