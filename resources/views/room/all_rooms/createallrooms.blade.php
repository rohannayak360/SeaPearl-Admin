@extends('layouts.admin')

@section('content')

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Create Room</h2>
    </div>
    
    <!-- ROOM DETAILS Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h5 class="fw-semibold">ROOM DETAILS</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Rent/Night (In INR) *</label>
                        <input type="text" class="form-control" placeholder="Enter Rent Amount">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Room Length (Square Feet) *</label>
                        <input type="text" class="form-control" placeholder="Enter Room Length">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Max Guests *</label>
                        <input type="text" class="form-control" placeholder="Enter Max Guests">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Category *</label>
                        <select class="form-select">
                            <option>Select Category</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Amenities</label>
                        <div class="border p-3 rounded">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked>
                                <label class="form-check-label">King size bed</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Adult Guests *</label>
                        <input type="text" class="form-control" placeholder="Enter Adult Guests">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Bed Type *</label>
                        <select class="form-select">
                            <option>Select Bed Type</option>
                        </select>
                    </div>
                    
                    <!-- VAT & TAXES -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">VAT & TAXES</label>
                        <div class="border p-3 rounded">
                            <div class="d-flex gap-2 mb-2">
                                <select class="form-select form-select-sm w-auto">
                                    <option>Tax</option>
                                </select>
                                <select class="form-select form-select-sm w-auto">
                                    <option>Flat</option>
                                </select>
                            </div>
                            <div class="d-flex gap-2 mb-2">
                                <select class="form-select form-select-sm w-auto">
                                    <option>Flat</option>
                                </select>
                                <select class="form-select form-select-sm w-auto">
                                    <option>Flat</option>
                                </select>
                            </div>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm w-auto">
                                    <option>Flat</option>
                                </select>
                                <select class="form-select form-select-sm w-auto">
                                    <option>Flat</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Featured Image Upload -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">Upload featured image *</label>
                        <div class="border rounded p-4 text-center bg-light">
                            <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                            <p class="mb-0">click here to select a file</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ROOM IMAGES -->
            <div class="mt-3">
                <label class="form-label fw-medium">ROOM IMAGES</label>
                <div class="border rounded p-4 text-center bg-light">
                    <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                    <p class="mb-0">click here to select a file</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Second Card - Amenities & Extra Services -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <!-- Amenities List -->
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Amenities</h6>
                    @php
                        $amenities = ['King size bed', 'Breakfast', '24/7 Room service', 'Bathtub', 'Wi Fi', 'Television', 'Coffee and tea', 'Telephone Service', 'Air Condition', 'Personal Locker', 'Minibar', 'Desk'];
                    @endphp
                    @foreach($amenities as $amenity)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">{{ $amenity }}</label>
                    </div>
                    @endforeach
                </div>
                
                <!-- Extra Services -->
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Extra Services</h6>
                    @php
                        $services = ['Room Clean', 'Wellness & Spa', 'Massage'];
                    @endphp
                    @foreach($services as $service)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox">
                        <label class="form-check-label">{{ $service }}</label>
                    </div>
                    @endforeach
                </div>
                
                <!-- Checkboxes and Publish -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox">
                            <label class="form-check-label">Is Event Space: [ ]</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox">
                            <label class="form-check-label">Is Featured In Home Page: [ ]</label>
                        </div>
                    </div>
                    
                        <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#publishModal">
                            Publish
                        </button>
                    
                    <div class="mt-4">
                        <label class="form-label fw-medium">Upload Slider images (1070x622) *</label>
                        <div class="border rounded p-3 text-center bg-light">
                            <i class="bi bi-cloud-upload"></i>
                            <p class="mb-0 small">click here to select files</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Third Card - Additional Fields -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <!-- Left side -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Is Active:</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Enable Dynamic Pricing:</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch">
                        </div>
                    </div>
                </div>
                
                <!-- Right side -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Room Title *</label>
                        <input type="text" class="form-control" placeholder="Enter Room Title">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Featured Title *</label>
                        <input type="text" class="form-control" placeholder="Enter Featured Title">
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            <div class="mb-3">
                <label class="form-label fw-medium">Description</label>
                <div class="border rounded">
                    <div class="bg-light p-2 border-bottom">
                        <span class="fw-semibold">Paragraph</span>
                        <span class="mx-2">B</span>
                    </div>
                    <textarea class="form-control border-0" rows="4"></textarea>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fourth Card - SEO -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-medium">SEO Title</label>
                        <input type="text" class="form-control" placeholder="Enter SEO Title">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">SEO Description</label>
                        <input type="text" class="form-control" placeholder="Enter SEO Description">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <!-- Bottom navigation links -->
                    <div class="d-flex gap-4 mb-3">
                        <a href="#" class="text-decoration-none text-dark">Pricing</a>
                        <a href="#" class="text-decoration-none text-dark">Bookings</a>
                        <a href="#" class="text-decoration-none text-dark">Blogs</a>
                        <a href="#" class="text-decoration-none text-dark">Comments</a>
                    </div>
                    
                    <!-- Copyright -->
                    <div class="text-muted small">
                        Laralink © All rights reserved.<br>
                        Version 2.0
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- PUBLISH CONFIRM MODAL -->
    <div class="modal fade" id="publishModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title">Confirm Publish</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                    <p class="mt-3 mb-0 fw-semibold">
                        Room published successfully!
                    </p>
                    <small class="text-muted">
                        (Demo Mode — No data saved)
                    </small>
                </div>

                <div class="modal-footer justify-content-center">
                    <button class="btn btn-success" data-bs-dismiss="modal">
                        OK
                    </button>
                </div>

            </div>
        </div>
    </div>


@endsection
