@extends('layouts.admin')

@section('content')
{{-- Create Room page (UI only / design mode) --}}

<div class="cr-page">
    {{-- Page title --}}
    <h1 class="cr-title">Create Room</h1>
    <div class="cr-divider"></div>

    {{-- Top layout: left form + right side cards --}}
    <div class="cr-grid">
        {{-- Left: room details --}}
        <section class="cr-card">
            <div class="cr-card-head">ROOM DETAILS</div>
            <div class="cr-card-body">
                <div class="cr-form-grid-2">
                    <div class="cr-group">
                        <label class="cr-label">Rent/Night (In USD) *</label>
                        <input class="cr-input" type="number" placeholder="Enter Rent Amount">
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Number of rooms *</label>
                        <input class="cr-input" type="number" placeholder="Enter Room quantity">
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Room Length (Square Feet) *</label>
                        <input class="cr-input" type="text" placeholder="Enter Room Length">
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Number of baths *</label>
                        <input class="cr-input" type="number" placeholder="Enter Baths Number">
                    </div>
                </div>

                <div class="cr-form-grid-3">
                    <div class="cr-group">
                        <label class="cr-label">Max Guests *</label>
                        <input class="cr-input" type="number" placeholder="Enter Max Guests">
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Adult Guests *</label>
                        <input class="cr-input" type="number" placeholder="Enter Adult Guests">
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Child Guests *</label>
                        <input class="cr-input" type="number" placeholder="Enter Child Guests">
                    </div>
                </div>

                <div class="cr-form-grid-2">
                    <div class="cr-group">
                        <label class="cr-label">Category *</label>
                        <select class="cr-select">
                            <option selected>Select Category</option>
                            <option>Single</option>
                            <option>Double</option>
                        </select>
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Bed Type *</label>
                        <select class="cr-select">
                            <option selected>Select Bed Type</option>
                            <option>Single Bed</option>
                            <option>Double Bed</option>
                            <option>Triple Bed</option>
                            <option>Free Wi-Fi</option>
                        </select>
                    </div>
                </div>

                <div class="cr-bottom-space">
                    <p class="cr-label">Amenities</p>
                    <div class="cr-check-list">
                        @foreach (['King size bed','Breakfast','24/7 Room service','Bathtub','Wi Fi','Television','Coffee and tea','Telephone Service','Air Condition','Personal Locker','Minibar','Desk'] as $item)
                            <label class="cr-check"><input type="checkbox"> {{ $item }}</label>
                        @endforeach
                    </div>
                </div>

                <div class="cr-bottom-space">
                    <p class="cr-label">Extra Services</p>
                    <div class="cr-check-list">
                        @foreach (['Room Clean','Wellness & Spa','Massage'] as $item)
                            <label class="cr-check"><input type="checkbox"> {{ $item }}</label>
                        @endforeach
                    </div>
                </div>

                {{-- Toggle rows --}}
                <div class="cr-switch-row">
                    <span>Is Event Space:</span>
                    <label class="cr-switch"><input type="checkbox"><span class="cr-slider"></span></label>
                </div>
                <div class="cr-switch-row">
                    <span>Is Featured In Home Page:</span>
                    <label class="cr-switch"><input type="checkbox"><span class="cr-slider"></span></label>
                </div>
                <div class="cr-switch-row">
                    <span>Is Active:</span>
                    <label class="cr-switch"><input type="checkbox"><span class="cr-slider"></span></label>
                </div>
                <div class="cr-switch-row">
                    <span>Enable Dynamic Pricing:</span>
                    <label class="cr-switch"><input type="checkbox"><span class="cr-slider"></span></label>
                </div>
            </div>
        </section>

        {{-- Right: tax + images --}}
        <aside>
            <section class="cr-card mb-4">
                <div class="cr-card-head">VAT & TAXES</div>
                <div class="cr-card-body">
                    <div class="cr-group">
                        <label class="cr-label">Tax</label>
                        <div class="cr-form-grid-2">
                            <input class="cr-input" type="number" value="0">
                            <select class="cr-select"><option>Flat</option></select>
                        </div>
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Vat</label>
                        <div class="cr-form-grid-2">
                            <input class="cr-input" type="number" value="0">
                            <select class="cr-select"><option>Flat</option></select>
                        </div>
                    </div>
                </div>
            </section>

            <section class="cr-card">
                <div class="cr-card-head">ROOM IMAGES</div>
                <div class="cr-card-body">
                    <div class="cr-group">
                        <label class="cr-label">Upload featured image *</label>
                        <input id="featuredFileInput" class="cr-file-input" type="file">
                        <label for="featuredFileInput" id="featuredFileBox" class="cr-upload">click here to select a file</label>
                    </div>
                    <div class="cr-group">
                        <label class="cr-label">Upload Slider images (1070x622) *</label>
                        <input id="sliderFileInput" class="cr-file-input" type="file" multiple>
                        <label for="sliderFileInput" id="sliderFileBox" class="cr-upload">click here to select files</label>
                    </div>

                    {{-- Publish button (view-route only) --}}
                    <button id="publishBtn" type="button" class="cr-btn">Publish</button>
                </div>
            </section>
        </aside>
    </div>

    {{-- Bottom translation + description card --}}
    <section class="cr-card mt-4">
        <div class="cr-card-body">
            <div class="cr-tabs">
                <button class="cr-tab active" type="button" data-lang="English">English</button>
                <button class="cr-tab" type="button" data-lang="Bangla">Bangla</button>
                <button class="cr-tab" type="button" data-lang="Arabic">Arabic</button>
            </div>
            <p id="langNote" class="cr-lang-note">Current language: English</p>

            <div class="cr-form-grid-2">
                <div class="cr-group">
                    <label class="cr-label">Room Title *</label>
                    <input class="cr-input" type="text" placeholder="Enter Room Title">
                </div>
                <div class="cr-group">
                    <label class="cr-label">Featured Title *</label>
                    <input class="cr-input" type="text" placeholder="Enter Featured Title">
                </div>
            </div>

            <div class="cr-group">
                <label class="cr-label">Description</label>
                <div class="cr-editor-wrap">
                    <div class="cr-editor-toolbar">Paragraph   B   I   Link   List</div>
                    <textarea class="cr-editor"></textarea>
                </div>
            </div>

            <div class="cr-form-grid-2">
                <div class="cr-group">
                    <label class="cr-label">SEO Title</label>
                    <input class="cr-input" type="text" placeholder="Enter SEO Title">
                </div>
                <div class="cr-group">
                    <label class="cr-label">SEO Description</label>
                    <input class="cr-input" type="text" placeholder="Enter SEO Description">
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Keep this simple: tab highlight + selected language text.
    const langTabs = document.querySelectorAll('.cr-tab');
    const langNote = document.getElementById('langNote');
    langTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            langTabs.forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            langNote.textContent = 'Current language: ' + tab.dataset.lang;
        });
    });

    // Show selected file names in upload boxes.
    const featuredInput = document.getElementById('featuredFileInput');
    const sliderInput = document.getElementById('sliderFileInput');
    const featuredBox = document.getElementById('featuredFileBox');
    const sliderBox = document.getElementById('sliderFileBox');

    featuredInput.addEventListener('change', () => {
        featuredBox.textContent = featuredInput.files.length ? featuredInput.files[0].name : 'click here to select a file';
    });

    sliderInput.addEventListener('change', () => {
        sliderBox.textContent = sliderInput.files.length
            ? sliderInput.files.length + ' file(s) selected'
            : 'click here to select files';
    });

    // Publish action in design mode: route link only.
    document.getElementById('publishBtn').addEventListener('click', () => {
        window.location.href = "{{ route('room.all') }}";
    });
</script>
@endsection
