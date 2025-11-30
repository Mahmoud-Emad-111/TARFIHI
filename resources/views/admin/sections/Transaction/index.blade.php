@extends('admin.layouts.master')
@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp


@push('css')

@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Property")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Trx Id') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Plan') }}</th>
                            <th>{{ __('Charge') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('status') }}</th>
                            {{-- <th></th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactionLogs  as $key => $item)
                            <tr>
                                <td>{{ @$item->trx_id }}</td>
                                <td>{{ @$item->user->fullname }}</td>
                                <td>{{ (__(@$item->plan->type->language?->$app_local->type ?? @$item->type->language?->$default->type )) }}</td>
                                <td>{{ get_amount(@$item->total_charge) }} {{ @$item->request_currency }} </td>
                                <td>{{ get_amount(@$item->total_payable) }} {{ @$item->request_currency }} </td>
                                <td><span class="{{ @$item->stringStatus->class }}"> {{ @$item->stringStatus->value }} </span></td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($transactionLogs) }}
        </div>
    </div>


@endsection

@push('script')
    <script>

    </script>
@endpush
