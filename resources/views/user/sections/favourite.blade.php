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
    ], 'active' => __("My Favourites")])
@endsection

@section('content')

    <div class="table-area mt-10">
        <div class="dashboard-header-wrapper">
            <h4 class="title">{{ $page_title }}</h4>
        </div>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="custom-table two">
                    <tbody>

                        @forelse ($properties ?? [] as $item)
                            <tr>
                                <td>
                                    <div class="compare-property-wrapper">
                                        <div class="compare-property-thumb">
                                            <img src="{{ isset($item->propertyImage[0]) ? get_image($item->propertyImage[0]->image, 'property-image') : asset(files_asset_path_basename("default")) }}" alt="banner">
                                        </div>
                                        <div class="compare-property-content">
                                            <span class="sub-title">{{ @$item->data?->language?->$app_local?->address ?? $item->data?->language?->$default?->address }}</span>
                                            <h5 class="title"><a href="{{ route('property.details',$item->slug) }}">{{ Str::limit($item->data?->language?->$app_local?->title ?? $item->data?->language?->$default?->title, 30, '...')  }}</a></h5>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <button data-id="{{ $item->id }}" type="button" class="btn service-delete-btn"><i class="las la-trash-alt"></i></button>
                                </td>
                            </tr>
                            @empty
                                @include('admin.components.alerts.empty',['colspan' => 6])
                            @endforelse



                    </tbody>
                </table>
            </div>
        </div>
        {{ $properties->links() }}
    </div>




@endsection

@push('script')
    <script>

        $(".service-delete-btn").click(function(){
            var actionRoute =  "{{ setRoute('user.favorite.remove') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this item";

            openAlertModal(actionRoute,target,message);
        });

    </script>
@endpush
