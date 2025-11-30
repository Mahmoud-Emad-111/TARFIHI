@php
    $default = language_const()::NOT_REMOVABLE;
    $app_local = get_default_language_code();
@endphp
@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("My Properties")])
@endsection

@section('content')


<div class="table-area mt-10">

    @if (isset($Plan_property) && $Plan_property != null && $Plan_property->property_listing == 0)
        <div class="row">
            <div class="col-lg-12 bg--warning p-3 text-white d-flex justify-content-center">
                <span> {{ __('Your property listing is limited! please renew your plan') }}</span>
            </div>
        </div>
    @endif

    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="custom-table two">
                <thead>
                    <tr>
                        <th>{{ __('SL.') }}</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($properties as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <div class="compare-property-wrapper">
                                    {{-- <div class="compare-property-thumb">
                                        <img src="{{ get_image(@$item->propertyImage[0]->image,'property-image') }}" alt="property">
                                    </div> --}}
                                    <div class="compare-property-content">
                                        <span class="sub-title">{{ @$item->data?->language?->$app_local?->address ?? $item->data?->language?->$default?->address }}</span>
                                        <h5 class="title">{{ Str::limit($item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title, 30, '...')  }}</h5>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->created_at->format('d F, Y') }}</td>
                            <td>
                                <span class="badge badge--warning"> {{ __("Draft") }} </span>

                            </td>
                            <td>
                                <a href="{{ route('user.property.draft.create',$item->id) }}" class="btn"><i class="las la-pencil-alt"></i></a>
                                <button href="{{ route('user.property.delete',$item->id) }}" data-id="{{ $item->id }}" class="btn service-delete-btn"><i class="las la-trash-alt"></i></button>
                            </td>
                        </tr>
                    @empty
                        @include('admin.components.alerts.empty',['colspan' => 5])
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{ $properties->links() }}

</div>

<div class="modal fade" id="contactMessageModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-3" id="contactMessageModalLabel">
                <h5 class="modal-title">{{ __("Reject Reason") }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="message"></p>
            </div>
        </div>
    </div>
</div>


@endsection

@push('script')
    <script>

        $(".service-delete-btn").click(function(){
            var actionRoute =  "{{ setRoute('user.property.draft.delete') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this item";

            openAlertModal(actionRoute,target,message);
        });

    </script>
@endpush
