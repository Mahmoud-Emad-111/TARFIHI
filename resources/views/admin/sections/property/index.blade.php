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
    ], 'active' => __("Property")])
@endsection

@section('content')

    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>
                <a href="{{ route('admin.property.create') }}" class="btn--base modal-btn"> {{ __('Add Property') }} </a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('View') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties  as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title }}</td>
                                <td>{{ @$item->type }}</td>
                                <td> {{ get_default_currency_symbol() }} {{ get_amount(@$item->price) }}</td>
                                <td><span class="{{ @$item->stringStatus->class }}"> {{ @$item->stringStatus->value }} </span></td>
                                <td>{{ @$item->view ?? 0 }}</td>
                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'admin_permission',
                                        'value'         => $item->admin_permission,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => $item->id,
                                        'permission'    => "admin.property.permission.update",
                                    ])
                                </td>

                                <td>
                                    @if ($item->status==2)
                                        <button data-id="{{ $item->id }}" class="btn btn--info approve-btn">{{ __("Approve") }}</button>
                                        <button data-id="{{ $item->id }}" class="btn btn--danger reject-btn">{{ __('Reject') }}</button>
                                    @endif

                                    <a href="{{ route('admin.property.edit',$item->id) }}" class="btn btn--base"><i class="las la-info-circle"></i> </a>

                                    @if(isset($item->admin_id) && $item->admin_id != 0)
                                        @include('admin.components.link.delete-default',[
                                            'href'          => "javascript:void(0)",
                                            'class'         => "delete-modal-button",
                                            'permission'    => "admin.category.delete",
                                        ])
                                    @endif

                                </td>

                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($properties) }}
        </div>
    </div>

    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="table-responsive">
                <table class="custom-table" >
                    <thead >
                        <tr>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (@$social_share ?? [] as $item)

                            <tr data-item="{{ $item->editData }}">
                                <td> {{ @$item->name }} </td>
                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'status',
                                        'value'         => @$item->status,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => @$item->id,
                                        'permission'    => "admin.property.permission.update",
                                    ])
                                </td>


                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
      </div>
    </div>



    {{-- approve popup model --}}
    <div class="modal fade" id="approvedModal" tabindex="-1" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header p-3" id="approvedModalLabel">
                    <h5 class="modal-title">{{ __("Approved Confirmation") }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="modal-form" action="{{ route('admin.property.approved') }}" method="POST">
                        @csrf
                        @method("PUT")
                        <div class="row mb-10-none">
                            <div class="col-xl-12 col-lg-12 form-group">
                                <input type="hidden" name="id" value="">
                               <p>{{ __("Are you sure to approved this request?") }}</p>
                            </div>
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal">{{ __("Cancel") }}</button>
                    <button type="submit" class="btn btn--base btn-loading ">{{ __("Approved") }}</button>
                </div>
            </form>
            </div>
        </div>
    </div>


    {{-- Reject Popup modal --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header p-3" id="rejectModalLabel">
                    <h5 class="modal-title">{{ __("Rejection Confirmation") }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="modal-form" action="{{ route('admin.property.rejected') }}" method="POST">
                        @csrf
                        @method("PUT")
                        <div class="row mb-10-none">
                            <div class="col-xl-12 col-lg-12 form-group">
                                <input type="hidden" name="id" value="">
                                @include('admin.components.form.textarea',[
                                    'label'         => __('Explain Rejection Reason').'*',
                                    'name'          => 'reject_reason',
                                    'value'         => old('reject_reason')
                                ])
                            </div>
                        </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--danger" data-bs-dismiss="modal">{{ __("Cancel") }}</button>
                    <button type="submit" class="btn btn--base">{{ __("Confirm") }}</button>
                </div>
            </form>
            </div>
        </div>
    </div>




@endsection

@push('script')
    <script>
        $(document).ready(function(){
            switcherAjax("{{ setRoute('admin.property.permission.update') }}");
        })
        $(document).ready(function(){
            switcherAjax("{{ setRoute('admin.property.social.permission') }}");
        })


        $(".approve-btn").click(function(){
            var modal = $('#approvedModal');
            var id = $(this).data('id');

            $("#approvedModal input[name='id']").val(id);
            modal.modal('show');
        });

        $(".reject-btn").click(function(){
            var modal = $('#rejectModal');
            var id = $(this).data('id');
            $("#rejectModal input[name='id']").val(id);
            modal.modal('show');
        });



        $(".delete-modal-button").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.property.delete') }}";
            var target      = oldData.id;
            var message     = `{{ __('Are you sure to remove') }}`;
            openDeleteModal(actionRoute,target,message);
        });
    </script>
@endpush
