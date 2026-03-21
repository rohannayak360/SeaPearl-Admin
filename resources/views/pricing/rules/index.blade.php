@extends('layouts.admin')

@section('content')
<style>
.pr-wrap{
        padding: 0 8px 12px;
    }

    .pr-title{
        margin: 0 0 10px;
    }

    .pr-divider{
        border-top: 1px solid #dee2e6;
        margin-bottom: 20px;
    }

    .pr-card{
        background: #fff;
        border: 1px solid #d8dde3;
        border-radius: 12px;
        overflow: hidden;
    }

    .pr-head{
        padding: 14px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #dfe3e8;
        color: #1f2937;
    }

    .pr-head i{
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0d6efd;
    }

    .pr-tools{
        padding: 18px 24px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #dfe3e8;
    }

    .pr-search{
        width: 262px;
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 0 14px;
        font-size: 16px;
        color: #4b5563;
        outline: none;
    }

    .pr-btn{
        height: 44px;
        padding: 0 18px;
        border-radius: 10px;
        background: #22c55e;
        color: #fff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        line-height: 1;
    }

    .pr-btn:hover{
        color: #fff;
        background: #1fb757;
    }

    .pr-table{
        margin-bottom: 0;
        border-collapse: separate !important;
        border-spacing: 0;
    }

    .pr-table thead th{
        background: #f3f4f6;
        color: #374151;
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        font-size: 16px;
        font-weight: 700;
        padding: 14px 24px;
    }

    .pr-table thead th:last-child{
        border-right: none;
    }

    .pr-empty{
        height: 168px;
        text-align: center;
        vertical-align: middle;
        font-size: 32px;
        color: #374151;
        border: none !important;
    }
</style>

<div class="pr-wrap">
    {{-- Page heading --}}
    <h1 class="pr-title">Pricing Rules</h1>
    <div class="pr-divider"></div>

    <section class="pr-card">
        {{-- Card heading --}}
        <div class="pr-head">
            <i class="bi bi-pencil"></i>
            <span>PRICING RULES</span>
        </div>

        {{-- Tools row --}}
        <div class="pr-tools">
            <input class="pr-search" type="text" placeholder="Search...">
            <a href="{{ route('pricing.rules.create') }}" class="pr-btn">
                <i class="bi bi-plus-lg"></i> Create New
            </a>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table pr-table mb-0">
                <thead>
                    <tr>
                        <th>Priority</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Adjustment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="pr-empty">No pricing rules found!</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection


