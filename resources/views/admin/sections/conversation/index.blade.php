@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp
@extends('admin.layouts.master')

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
    ], 'active' => __("Conversation")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>

            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Property') }}</th>
                            <th>{{ __('Byer') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($chatBox  as $key => $item)
                            @php
                            if ($item->property->user_id == auth()->user()->id || $item->property->admin_id == auth()->user()->id) {
                                $user = $item->creator;
                            }elseif($item->creator_id == auth()->user()->id) {
                                $user = $item->property->user ?? $item->property->admin;
                            }
                            @endphp

                            <tr>
                                <td>{{ @$item->property->data->language->$app_local->title }}</td>
                                <td><h5>{{ $user->firstname }} {{ $user->lastname }} </h5></td>
                                <td>{{ @$item->created_at->diffForHumans() }}</td>

                                <td>
                                    <a href="{{ route('admin.conversation.chat',encrypt($item->id)) }}" class="btn btn--base" > <i class="las la-comment"> </i></a>

                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 5])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- {{ get_paginate($transactions) }} --}}
        </div>
    </div>


@endsection

@push('script')
    <script>

    </script>
@endpush
