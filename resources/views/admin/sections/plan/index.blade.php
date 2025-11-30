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
    ], 'active' => __("Plan")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>

                {{-- <button class="btn--base modal-btn"> Add Plan</button> --}}

                @include('admin.components.link.add-default',[
                    'text'          => __("Add Plan"),
                    'href'          => "#add-plan",
                    'class'         => "modal-btn",
                    'permission'    => "admin.setup-sections.section.item.store",
                ])
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Plan Type') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Expiration Date') }}</th>
                            <th>{{ __('Property Listing') }}</th>
                            <th>{{ __('Quantity') }}</th>
                            <th>{{ __('Featured Property') }}</th>
                            <th>{{ __('Tag') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plans  as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ (__(@$item->type->language?->$app_local->type ?? @$item->type->language?->$default->type )) }}</td>
                                <td>
                                    @if (@$item->price == 0)
                                        <span class="badge badge--secondary">{{ __('Free') }}</span>
                                    @else
                                        {{ get_amount(@$item->price,'',2) }}
                                    @endif
                                </td>

                                <td>
                                    @if (@$item->expiration_date == 0 )
                                        <span class="badge badge--secondary">{{ __('Lifetime') }}</span>
                                    @else
                                        {{ @$item->expiration_date }}

                                        @if (@$item->expiration_day=='d')
                                            <span>{{ __('Days') }}</span>
                                        @elseif(@$item->expiration_day =='m')
                                            <span>{{ __('Month') }}</span>
                                        @else
                                            <span>{{ __('Year') }}</span>
                                        @endif

                                    @endif
                                </td>

                                <td>
                                    @if (@$item->property_listing == 0)
                                        <span class="badge badge--secondary">{{ __('Free') }}</span>
                                    @else
                                        {{ @$item->property_listing }}
                                    @endif
                                </td>

                                <td>
                                    @if (@$item->listings == 0)
                                        <span class="badge badge--secondary">{{ __('Free') }}</span>
                                    @else
                                        {{ @$item->listings }}
                                    @endif
                                </td>

                                <td>
                                    @if (@$item->featured_property == 0)
                                        <span class="badge badge--secondary">{{ __('Free') }}</span>
                                    @else
                                        {{ @$item->featured_property }}
                                    @endif
                                </td>


                                <td>
                                    @if (@$item->tag == 1)
                                        <span class="badge badge--success">{{ __('Popular') }}</span>
                                    @else
                                        N/A
                                    @endif
                                </td>

                                @if ($item->slug != 'free-pack')

                                    <td>
                                        @include('admin.components.form.switcher',[
                                            'name'          => 'category_status',
                                            'value'         => $item->status,
                                            'options'       => [__('Enable') => 1,__('Disable') => 0],
                                            'onload'        => true,
                                            'data_target'   => $item->id,
                                            'permission'    => "admin.setup.sections.category.status.update",
                                        ])
                                    </td>
                                @else
                                    <td></td>

                                @endif


                                <td>
                                    @include('admin.components.link.edit-default',[
                                        'href'          => "javascript:void(0)",
                                        'class'         => "edit-modal-button",
                                        'permission'    => "admin.donation.type.update",
                                    ])
                                    @if ($item->slug != 'free-pack')

                                        @include('admin.components.link.delete-default',[
                                            'href'          => "javascript:void(0)",
                                            'class'         => "delete-modal-button",
                                            'permission'    => "admin.donation.type.delete",
                                        ])
                                    @endif
                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 9])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- {{ get_paginate($transactions) }} --}}
        </div>
    </div>

    {{-- Currency Edit Modal --}}
    @include('admin.components.modals.edit-plan')

    {{-- Currency Add Modal --}}
    @include('admin.components.modals.add-plan')

@endsection

@push('script')
    <script>
        $(document).ready(function(){
            // Switcher
            switcherAjax("{{ setRoute('admin.plan.status.update') }}");
        })

         $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.plan.delete') }}";
            var target      = oldData.id;
            var message     = `{{ __('Are you sure to remove') }}`;
            openDeleteModal(actionRoute,target,message);
        });
    </script>
@endpush
