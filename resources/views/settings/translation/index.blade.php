@extends('layouts.admin')

@section('content')

<div class="settings-page">
    <div class="settings-header">
        <h1>All Translate Files</h1>
        <div class="settings-divider"></div>
    </div>

    <div class="settings-card p-0 overflow-hidden">
        <div class="d-flex align-items-center gap-2 p-3 border-bottom fw-semibold">
            <div class="rounded d-flex align-items-center justify-content-center text-white" style="width:30px;height:30px;background:#2d7ef7;">
                <i class="bi bi-translate"></i>
            </div>
            TRANSLATE FILES
        </div>

        <div class="settings-table-wrap">
            <table class="settings-table">
                <thead>
                    <tr>
                        <th style="width:80%">Language</th>
                        <th style="width:20%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>
                            English <span class="settings-badge-default ms-2">DEFAULT</span>
                        </td>
                        <td>
                            <button class="settings-btn-outline">Translate</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Bangla</td>
                        <td>
                            <button class="settings-btn-outline">Translate</button>
                        </td>
                    </tr>

                    <tr>
                        <td>Arabic</td>
                        <td>
                            <button class="settings-btn-outline">Translate</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
