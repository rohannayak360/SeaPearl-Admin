@extends('layouts.admin')

@section('content')
<style>
.po-wrap{
        padding: 0 8px 12px;
    }

    .po-divider{
        border-top: 1px solid #dee2e6;
        margin-bottom: 20px;
    }

    .po-card{
        background: #fff;
        border: 1px solid #cfd6dd;
        border-radius: 14px;
        overflow: hidden;
    }

    .po-head{
        border-bottom: 1px solid #dfe3e8;
        padding: 14px 24px;
    }

    .po-tools{
        border-bottom: 1px solid #dfe3e8;
        padding: 20px 24px;
    }

    .po-select{
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 46px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' stroke='%23222' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 12px 12px;
    }

    .po-table{
        border-collapse: separate !important;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .po-table thead th{
        background: #f3f4f6;
        border-right: 1px solid #dfe3e8;
        border-bottom: 1px solid #dfe3e8;
        padding: 14px 20px;
    }

    .po-table thead th:last-child{
        border-right: none;
    }
</style>

<div class="po-wrap">
    {{-- Page heading --}}
    <h1 class="po-title">Pricing Overrides</h1>
    <div class="po-divider"></div>

    <section class="po-card">
        {{-- Card heading --}}
        <div class="po-head">
            <i class="bi bi-calendar3"></i>
            <span>OVERRIDES LIST</span>
        </div>

        {{-- Filters row --}}
        <div class="po-tools">
            <div class="po-left">
                <select class="po-select">
                    <option selected>Filter by Room</option>
                    <option>Superior Room</option>
                    <option>Deluxe Room</option>
                </select>
                <input class="po-date" type="date">
                <button class="po-btn-filter" type="button"><i class="bi bi-search"></i> Filter</button>
            </div>

            <a href="{{ route('pricing.overrides.create') }}" class="po-btn-add">
                <i class="bi bi-plus-lg"></i> Add Override
            </a>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table po-table mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Room</th>
                        <th>Override Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="po-empty">No pricing overrides found!</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection


