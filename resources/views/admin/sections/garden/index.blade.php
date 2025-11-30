@extends('admin.layouts.master')
@php
    $app_local = get_default_language_code();
    $default = language_const()::NOT_REMOVABLE;
@endphp

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ $page_title }}</h5>
                <a href="{{ route('admin.garden.create') }}" class="btn--base">{{ __('Add Garden') }}</a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Ticket Price') }}</th>
                            <th>{{ __('Favorites') }}</th>
                            <th>{{ __('Views') }}</th>
                            <th>{{ __('Active') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gardens as $garden)
                            <tr data-item="{{ $garden->editData }}">
                                <td>@if($app_local=='ar'){{ $garden->title_ar ?? '' }}@else{{ $garden->title_en ?? '' }}@endif</td>
                                <td>
                                    @if($garden->user)
                                        {{ $garden->user->fullname ?? $garden->user->email ?? '—' }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ number_format($garden->ticket_price ?? 0, 2) }}</td>
                                <td>{{ $garden->favourites_count ?? 0 }}</td>
                                <td>{{ $garden->views ?? 0 }}</td>
                                <td>
                                    <button type="button" class="btn-status-toggle btn {{ $garden->active ? 'btn--success' : 'btn--danger' }}" data-id="{{ $garden->id }}" data-status="{{ $garden->active ? 1 : 0 }}">
                                        {{ $garden->active ? __('Active') : __('Inactive') }}
                                    </button>
                                </td>
                                <td>
                                    <a href="{{ route('admin.garden.edit',$garden->id) }}" class="btn btn--base">{{ __('Edit') }}</a>
                                    @include('admin.components.link.delete-default',[
                                        'href' => "javascript:void(0)",
                                        'class' => 'delete-modal-button',
                                        'permission' => 'admin.garden.delete'
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">{{ __('No gardens') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ get_paginate($gardens) }}
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function(){
            $(".delete-modal-button").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
                var actionRoute = "{{ setRoute('admin.garden.delete') }}";
                var target = oldData.id;
                var message = `{{ __('Are you sure to remove') }}`;
                openDeleteModal(actionRoute,target,message);
            });

            // Status toggle
            $(document).on('click', '.btn-status-toggle', function(e){
                e.preventDefault();
                var btn = $(this);
                var id = btn.data('id');
                var current = parseInt(btn.data('status'));
                var route = "{{ setRoute('admin.garden.status.update') }}";

                $.ajax({
                    url: route,
                    method: 'PUT',
                    data: {
                        data_target: id,
                        status: current
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res){
                        // toggle state
                        var newState = current === 1 ? 0 : 1;
                        btn.data('status', newState);
                        if (newState === 1) {
                            btn.removeClass('btn--danger').addClass('btn--success').text('{{ __('Active') }}');
                        } else {
                            btn.removeClass('btn--success').addClass('btn--danger').text('{{ __('Inactive') }}');
                        }
                    },
                    error: function(xhr){
                        var msg = '{{ __('Something went wrong') }}';
                        try { msg = xhr.responseJSON.message.error[0][0]; } catch(e) {}
                        alert(msg);
                    }
                });
            });
        });
    </script>
@endpush
