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
    ], 'active' => __("Floor Plan")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>

                {{-- <button class="btn--base modal-btn"> Add Plan</button> --}}

                @include('admin.components.link.add-default',[
                    'text'          => __("Add Floor Plan"),
                    'href'          => "#floor-plan-add",
                    'class'         => "modal-btn",
                    'permission'    => "admin.setup-sections.section.item.store",
                ])
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('SL') }}</th>
                            <th>{{ __('Image') }}</th>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Bedrooms') }}</th>
                            <th>{{ __('Bathrooms') }}</th>
                            <th>{{ __('Sqft') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($floor_plans  as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $floor_plans->firstItem() }}</td>
                                <td><img height="80" width="80" src="{{ get_image(@$item->image,'property-image') }}" alt="property"></td>
                                <td>{{ $item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title }}</td>
                                <td>{{ @$item->bedrooms }}</td>
                                <td>{{ @$item->bathrooms }}</td>
                                <td>{{ @$item->sqft }}</td>

                                <td>
                                    @include('admin.components.link.edit-default',[
                                        'href'          => "javascript:void(0)",
                                        'class'         => "edit-modal-button",
                                        'permission'    => "admin.category.update",
                                    ])

                                    @include('admin.components.link.delete-default',[
                                        'href'          => "javascript:void(0)",
                                        'class'         => "delete-modal-button",
                                        'permission'    => "admin.category.delete",
                                    ])
                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 7])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- {{ get_paginate($categories) }} --}}
        </div>
    </div>

    {{-- Currency Edit Modal --}}
    @include('admin.components.modals.edit-floor-plan')

    {{-- Currency Add Modal --}}
    @include('admin.components.modals.add-floor-plan')

@endsection

@push('script')
    <script>
        $(document).ready(function(){
            // Switcher
            switcherAjax("{{ setRoute('admin.category.status.update') }}");
        })

         $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.floor-plan.delete') }}";
            var target      = oldData.id;
            var message     = `Are you sure to delete item?`;
            openDeleteModal(actionRoute,target,message);
        });
    </script>
@endpush
