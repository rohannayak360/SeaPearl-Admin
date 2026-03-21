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

    <h2 class="mb-4">Edit role</h2>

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

            @php
                $perms = collect($role->permissions ?? []);
                $has = function ($value) use ($perms) {
                    return $perms->contains($value);
                };
                $groupChecked = function ($prefix) use ($perms) {
                    return $perms->contains($prefix . '.show')
                        && $perms->contains($prefix . '.create')
                        && $perms->contains($prefix . '.edit')
                        && $perms->contains($prefix . '.delete');
                };
            @endphp

            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Role Title -->
                <div class="mb-3">
                    <label class="form-label">Role Title *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Enter role name" name="name" value="{{ old('name', $role->name) }}">
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="form-label">Description *</label>
                    <input type="text" class="form-control @error('description') is-invalid @enderror" placeholder="Enter description" name="description" value="{{ old('description', $role->description) }}">
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <h5 class="mb-3">Permissions</h5>

                <div class="row">

                    {{-- ROOMS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_blogs" name="permissions[]" value="rooms" @checked($groupChecked('rooms'))> Rooms
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_blogs">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.show" @checked($has('rooms.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.create" @checked($has('rooms.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.edit" @checked($has('rooms.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="rooms.delete" @checked($has('rooms.delete'))> Delete
                        </div>
                    </div>

                    {{-- PRICING --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_blog_categories" name="permissions[]" value="pricing" @checked($groupChecked('pricing'))> Pricing
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_blog_categories">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.show" @checked($has('pricing.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.create" @checked($has('pricing.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.edit" @checked($has('pricing.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pricing.delete" @checked($has('pricing.delete'))> Delete
                        </div>
                    </div>

                    {{-- BOOKINGS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_blog_tags" name="permissions[]" value="bookings" @checked($groupChecked('bookings'))> Bookings
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_blog_tags">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.show" @checked($has('bookings.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.create" @checked($has('bookings.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.edit" @checked($has('bookings.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="bookings.delete" @checked($has('bookings.delete'))> Delete
                        </div>
                    </div>

                    {{-- RESTAURANT --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_comments" name="permissions[]" value="restaurant" @checked($groupChecked('restaurant'))> Restaurant
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_comments">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.show" @checked($has('restaurant.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.create" @checked($has('restaurant.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.edit" @checked($has('restaurant.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="restaurant.delete" @checked($has('restaurant.delete'))> Delete
                        </div>
                    </div>

                    {{-- BLOGS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_tickets" name="permissions[]" value="blogs" @checked($groupChecked('blogs'))> Blogs
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_tickets">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.show" @checked($has('blogs.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.create" @checked($has('blogs.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.edit" @checked($has('blogs.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="blogs.delete" @checked($has('blogs.delete'))> Delete
                        </div>
                    </div>

                    {{-- COMMENTS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_newsletter" name="permissions[]" value="comments" @checked($groupChecked('comments'))> Comments
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_newsletter">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="comments.show" @checked($has('comments.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="comments.create" @checked($has('comments.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="comments.edit" @checked($has('comments.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="comments.delete" @checked($has('comments.delete'))> Delete
                        </div>
                    </div>

                    {{-- NEWSLETTER --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_contacts" name="permissions[]" value="newsletter" @checked($groupChecked('newsletter'))> Newslatter
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_contacts">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.show" @checked($has('newsletter.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.create" @checked($has('newsletter.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.edit" @checked($has('newsletter.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="newsletter.delete" @checked($has('newsletter.delete'))> Delete
                        </div>
                    </div>

                    {{-- SUPPORT TICKET --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_amenity" name="permissions[]" value="tickets" @checked($groupChecked('tickets'))> Support Ticket
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_amenity">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.show" @checked($has('tickets.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.create" @checked($has('tickets.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.edit" @checked($has('tickets.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="tickets.delete" @checked($has('tickets.delete'))> Delete
                        </div>
                    </div>

                    {{-- PAGES --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_bed_types" name="permissions[]" value="pages" @checked($groupChecked('pages'))> Pages
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_bed_types">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pages.show" @checked($has('pages.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pages.create" @checked($has('pages.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pages.edit" @checked($has('pages.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="pages.delete" @checked($has('pages.delete'))> Delete
                        </div>
                    </div>

                    {{-- MEDIA --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_coupons" name="permissions[]" value="media" @checked($groupChecked('media'))> Media
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_coupons">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="media.show" @checked($has('media.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="media.create" @checked($has('media.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="media.edit" @checked($has('media.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="media.delete" @checked($has('media.delete'))> Delete
                        </div>
                    </div>

                    {{-- CONTACTS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_categories" name="permissions[]" value="contacts" @checked($groupChecked('contacts'))> Contacts
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_categories">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.show" @checked($has('contacts.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.create" @checked($has('contacts.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.edit" @checked($has('contacts.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="contacts.delete" @checked($has('contacts.delete'))> Delete
                        </div>
                    </div>

                    {{-- USERS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_extra_services" name="permissions[]" value="users" @checked($groupChecked('users'))> Users
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_extra_services">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="users.show" @checked($has('users.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="users.create" @checked($has('users.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="users.edit" @checked($has('users.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="users.delete" @checked($has('users.delete'))> Delete
                        </div>
                    </div>

                    {{-- APPEARANCE --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_rooms" name="permissions[]" value="appearance" @checked($groupChecked('appearance'))> Appearance
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_rooms">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.show" @checked($has('appearance.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.create" @checked($has('appearance.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.edit" @checked($has('appearance.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="appearance.delete" @checked($has('appearance.delete'))> Delete
                        </div>
                    </div>

                    {{-- SETTINGS --}}
                    <div class="col-12 mb-3">
                        <label class="fw-bold">
                            <input type="checkbox" class="perm-parent" data-group="manage_room_bookings" name="permissions[]" value="settings" @checked($groupChecked('settings'))> Settings
                        </label>
                        <div class="ms-4 mt-2 perm-children" data-group="manage_room_bookings">
                            <input type="checkbox" class="ms-3" name="permissions[]" value="settings.show" @checked($has('settings.show'))> Show
                            <input type="checkbox" class="ms-3" name="permissions[]" value="settings.create" @checked($has('settings.create'))> Create
                            <input type="checkbox" class="ms-3" name="permissions[]" value="settings.edit" @checked($has('settings.edit'))> Edit
                            <input type="checkbox" class="ms-3" name="permissions[]" value="settings.delete" @checked($has('settings.delete'))> Delete
                        </div>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-success" type="submit">Update</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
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

        const syncParent = function () {
            const allChecked = Array.from(children).every(function (child) {
                return child.checked;
            });
            parent.checked = allChecked;
        };

        children.forEach(function (child) {
            child.addEventListener("change", syncParent);
        });

        syncParent();
    });
});
</script>

@endsection
