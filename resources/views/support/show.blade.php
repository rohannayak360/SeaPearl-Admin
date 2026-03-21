@extends('layouts.admin')

@section('content')

<h4 class="fw-bold mb-3">
    #00000001 (Error 500 When Submitting Payment)
</h4>

<div class="mb-3">
    <strong>Mahadi Hasan</strong>
    <small class="text-muted ms-2">
        Sunday, 20th October 2024 @ 4:27 AM
    </small>

    <span class="badge bg-success ms-2">SOLVED</span>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        {{-- Reply Box --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Ticket Reply</label>

            <textarea class="form-control"
                      rows="6"
                      placeholder="Write your reply here..."></textarea>
        </div>

        {{-- Attachment --}}
        <div class="mb-3">
            <label class="form-label">Add Attachment (Optional)</label>
            <input type="file" class="form-control">
        </div>

        {{-- Update Status --}}
        <div class="mb-4">
            <label class="form-label">Update Status</label>
            <select class="form-select">
                <option>Solved</option>
                <option>Open</option>
                <option>Pending</option>
            </select>
        </div>

        <div class="text-end">
            <button class="btn btn-success px-4">
                Send Reply
            </button>
        </div>

        <hr class="my-4">

        {{-- Conversation Thread --}}

        <div class="mb-3 p-3 bg-light rounded">

            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="https://via.placeholder.com/40"
                     class="rounded-circle"
                     width="40">
                <div>
                    <strong>MD. Rakibul Islam</strong>
                    <div class="text-muted small">
                        Sunday, 20th October 2024 @ 11:17 AM
                    </div>
                </div>
            </div>

            <p class="mb-2 text-success">
                The problem is solved Mr. Mahadi Hasan..!
            </p>

            <small class="text-muted">
                📎 Attachment 1
            </small>

        </div>


        <div class="mb-3 p-3 bg-light rounded">

            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="https://via.placeholder.com/40"
                     class="rounded-circle"
                     width="40">
                <div>
                    <strong>Mahadi Hasan</strong>
                    <div class="text-muted small">
                        Sunday, 20th October 2024 @ 4:31 AM
                    </div>
                </div>
            </div>

            <p class="mb-2">
                Please give me the solution bro !!
            </p>

            <small class="text-muted">
                📎 Attachment 1
            </small>

        </div>

    </div>
</div>

@endsection
