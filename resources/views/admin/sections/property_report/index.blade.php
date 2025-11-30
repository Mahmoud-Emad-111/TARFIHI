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
    ], 'active' => __("Reports Property")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Report') }}</th>
                            <th>{{ __('') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($property_reports  as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td> <a href="{{ setRoute('admin.property.edit',[$item->property->id]) }}"> <span class="text--praimary">{{ @$item->property->data->language->$app_local->title ?? @$item->property->data->language->$default->title }}</span></a></td>
                                <td>
                                    @php $userHref = !empty($item->user->username) ? Route('admin.users.details', $item->user->username) : 'javascript:void(0)'; @endphp
                                    <a href="{{ $userHref }}"> <span>{{ @$item->user->fullname }}</span></a>
                                </td>
                                <td>{{ Str::words(@$item->report_message, 10, '...') }}</td>
                                <td>
                                    <button class="btn btn--base reportShow"><i class="las la-eye"></i></button>
                                    @include('admin.components.link.delete-default',[
                                        'href'          => "javascript:void(0)",
                                        'class'         => "delete-modal-button",
                                        'permission'    => "admin.subcategory.delete",
                                    ])


                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($property_reports) }}
        </div>
    </div>

 {{-- report Popup modal --}}
<div class="modal fade" id="reportModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="rejectModalLabel">
                <h5 class="modal-title">{{ __("Report Message") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                    <div class="row mb-10-none">
                        <div class="col-xl-12 col-lg-12 form-group">
                            <h6 id="reportDetails"></h6>
                        </div>
                    </div>


            </div>


        </div>
    </div>
</div>


@endsection

@push('script')
    <script>

         $(".reportShow").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var target      = oldData.report_message;
            var modal = $('#reportModal');
            $("#reportDetails").text(target);
            modal.modal('show');

        });


         $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.property.report.delete') }}";
            var target      = oldData.id;
            var message     = `{{ __('Are you sure to remove') }}`;
            openDeleteModal(actionRoute,target,message);
        });
    </script>
@endpush

