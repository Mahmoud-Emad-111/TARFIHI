@extends('user.layouts.master')
@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __($page_title)])
@endsection

@section('content')


<div class="table-area mt-10">
    <div class="dashboard-header-wrapper">
        <h4 class="title">{{ $page_title }}</h4>
        <div class="dashboard-btn-wrapper">
            <div class="dashboard-btn">
                <a href="{{ route('user.floor-plan.store.page') }}" class="btn--base"><i class="las la-plus me-1"></i> {{ __('Add New') }} </a>
            </div>
        </div>
    </div>
    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="custom-table two">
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
                    <tr>
                        <td>{{ $key + $floor_plans->firstItem() }}</td>
                        <td><img height="50" width="50" src="{{ get_image(@$item->image,'property-image') }}" alt="property"></td>
                        <td>{{ $item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title }}</td>
                        <td>{{ @$item->bedrooms }}</td>
                        <td>{{ @$item->bathrooms }}</td>
                        <td>{{ @$item->sqft }}</td>

                        <td>

                            <a href="{{ route('user.floor-plan.edit',$item->id) }}" class="btn"><i class="las la-pencil-alt"></i> </a>
                            <button data-id="{{ $item->id }}" class="btn floor-plan-delete-btn"><i class="las la-trash-alt"></i> </button>

                        </td>

                    </tr>
                @empty
                    @include('admin.components.alerts.empty',['colspan' => 7])
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- {{ $properties->links() }} --}}

</div>

@endsection

@push('script')
    <script>

        $(".floor-plan-delete-btn").click(function(){
            var actionRoute =  "{{ route('user.floor-plan.delete') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this property";
            openAlertModal(actionRoute,target,message);
        });

    </script>
@endpush
