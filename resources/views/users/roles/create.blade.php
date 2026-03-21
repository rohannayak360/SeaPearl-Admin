@extends('layouts.admin')

@section('content')
<style>
    .form-control,
    .form-select{
        height:36px;
        font-size:14px;
        padding:4px 10px;
    }
</style>

<div class="container-fluid">

    <h3 class="mb-4">Create role</h3>

    <div class="card shadow-sm" style="max-width:900px; width:100;">
        <div class="card-header">
            <strong>ROLE DETAILS</strong>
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

            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

            <!-- Role Title -->
            <div class="mb-3">
                <label class="form-label">Role Title *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Enter role name" name="name" value="{{ old('name') }}">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="form-label">Description *</label>
                <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Enter description" name="description" value="{{ old('description') }}">
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr>
            <h5 class="mb-3">Permissions</h5>

            <div class="row">

                {{-- MANAGE BLOGS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_blogs" name="permissions[]" value="rooms"> Rooms
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_blogs">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE BLOG CATEGORIES --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_blog_categories" name="permissions[]" value="pricing"> Pricing
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_blog_categories">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE BLOG TAGS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_blog_tags" name="permissions[]" value="bookings"> Bookings
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_blog_tags">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE COMMENTS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_comments" name="permissions[]" value="restaurant"> Restaurant
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_comments">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE TICKETS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_tickets" name="permissions[]" value="blogs"> Blogs
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_tickets">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE NEWSLETTER --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_newsletter" name="permissions[]" value="comments"> Comments
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_newsletter">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="comments.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="comments.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="comments.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="comments.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE CONTACTS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_contacts" name="permissions[]" value="newsletter"> Newslatter
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_contacts">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM AMENITY --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_amenity" name="permissions[]" value="tickets"> Support Ticket
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_amenity">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM BED TYPES --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_bed_types" name="permissions[]" value="pages"> Pages
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_bed_types">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pages.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pages.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pages.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="pages.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM COUPONS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_coupons" name="permissions[]" value="media"> Media
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_coupons">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="media.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="media.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="media.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="media.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM CATEGORIES --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_categories" name="permissions[]" value="contacts"> Contacts
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_categories">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM EXTRA SERVICES --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_extra_services" name="permissions[]" value="users"> Users
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_extra_services">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="users.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="users.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="users.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="users.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOMS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_rooms" name="permissions[]" value="appearance"> Appearance
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_rooms">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.delete"> Delete
                    </div>
                </div>

                {{-- MANAGE ROOM BOOKINGS --}}
                <div class="col-12 mb-3">
                    <label class="fw-bold">
                        <input type="checkbox" class="perm-parent" data-group="manage_room_bookings" name="permissions[]" value="settings"> Settings
                    </label>
                    <div class="ms-4 mt-2 perm-children" data-group="manage_room_bookings">
                        <input type="checkbox" class="ms-3" name="permissions[]" value="settings.show"> Show
                        <input type="checkbox" class="ms-3" name="permissions[]" value="settings.create"> Create
                        <input type="checkbox" class="ms-3" name="permissions[]" value="settings.edit"> Edit
                        <input type="checkbox" class="ms-3" name="permissions[]" value="settings.delete"> Delete
                    </div>
                </div>

          
            </div>
            <div class="mt-4">
                <button class="btn btn-success px-4" type="submit">
                    Submit
                </button>
            </div>

        </form>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const parents = document.querySelectorAll(".perm-parent");
    parents.forEach(function (parent) {
        const group = parent.getAttribute("data-group");
        if (!group) return;
        const childrenWrap = document.querySelector(".perm-children[data-group='" + group + "']");
        if (!childrenWrap) return;
        const children = childrenWrap.querySelectorAll("input[type='checkbox']");

        parent.addEventListener("change", function () {
            children.forEach(function (child) {
                child.checked = parent.checked;
            });
        });
    });
});
</script>

@endsection



