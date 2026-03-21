@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>All Languages</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card p-0 overflow-hidden">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <div class="d-flex align-items-center gap-2 fw-semibold">
                <div class="rounded d-flex align-items-center justify-content-center text-white" style="width:30px;height:30px;background:#27c24c;">
                    <i class="bi bi-globe2"></i>
                </div>
                LANGUAGES
            </div>

            <button type="button"
                    onclick="window.location='{{ route('settings.language.create') }}'"
                    class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i> Create New
            </button>
        </div>

        <div class="settings-table-wrap">
            <table class="settings-table">
                <thead>
                    <tr>
                        <th>Language</th>
                        <th>Language Code</th>
                        <th>Is Default</th>
                        <th>Direction</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>English</td>
                        <td>en</td>
                        <td><span class="settings-badge-default">DEFAULT</span></td>
                        <td>LTR (Left To Right)</td>
                        <td>
                            <div class="settings-action-group">
                                <a href="#" class="settings-action-btn edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="settings-action-btn delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>Bangla</td>
                        <td>bn</td>
                        <td><button class="settings-btn-outline">Make Default</button></td>
                        <td>LTR (Left To Right)</td>
                        <td>
                            <div class="settings-action-group">
                                <a href="#" class="settings-action-btn edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="settings-action-btn delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>Arabic</td>
                        <td>ar</td>
                        <td><button class="settings-btn-outline">Make Default</button></td>
                        <td>RTL (Right To Left)</td>
                        <td>
                            <div class="settings-action-group">
                                <a href="#" class="settings-action-btn edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="settings-action-btn delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
