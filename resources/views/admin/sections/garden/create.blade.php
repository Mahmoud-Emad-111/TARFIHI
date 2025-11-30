@extends('admin.layouts.master')
@php
    $app_local = get_default_language_code();
    $default = language_const()::NOT_REMOVABLE;
@endphp

@push('css')
<style>
    .fileholder{
        min-height: 150px !important;
    }
    .fileholder-drag-drop-title{
        font-size: 12px;
    }

    .file_prepend {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        padding: 10px;
        max-width: 100%;
        border: 1px solid #ddd;
    }

    .file_prepend .form-group {
        flex: 0 0 auto;
        margin-right: 10px;
        min-width: 200px;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('content')
    <div class="custom-card">
        <div class="card-header"><h6 class="title">{{ $page_title }}</h6></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.garden.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="language-tab">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            @foreach($languages as $item)
                                <button class="nav-link @if(get_default_language_code()==$item->code) active @endif" data-bs-toggle="tab" data-bs-target="#tab-{{$item->code}}">{{ $item->name }}</button>
                            @endforeach
                        </div>
                    </nav>
                    <div class="tab-content">
                        @foreach($languages as $item)
                            <div class="tab-pane @if(get_default_language_code()==$item->code) show active @endif" id="tab-{{$item->code}}">
                                @include('admin.components.form.input',['label'=>__('Title'),'name'=>$item->code.'_title','value'=>old($item->code.'_title')])
                                @include('admin.components.form.input',['label'=>__('Address'),'name'=>$item->code.'_address','value'=>old($item->code.'_address')])
                                @include('admin.components.form.textarea',['label'=>__('Description'),'name'=>$item->code.'_description','value'=>old($item->code.'_description')])
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label>{{ __('Activities (select multiple)') }}</label>
                    <div>
                        @foreach($categories as $cat)
                            <label style="margin-right:10px"><input type="checkbox" name="activities[]" value="{{ $cat->id }}"> {{ $cat->data?->language?->en?->name ?? $cat->name }}</label>
                        @endforeach
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6 col-lg-6 form-group mt-3">
                        @include('admin.components.form.input',[
                            'label' => __('Country'),
                            'name'  => 'country',
                            'value' => old('country'),
                        ])
                    </div>
                    <div class="col-xl-6 col-lg-6 form-group mt-3">
                        @include('admin.components.form.input',[
                            'label' => __('State'),
                            'name'  => 'state',
                            'value' => old('state'),
                        ])
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12 form-group">
                        <label>
                            <input type="hidden" name="special" value="0">
                            <input type="checkbox" name="special" value="1" {{ old('special') ? 'checked' : '' }}> {{ __('Mark as Special') }}
                        </label>
                        <p class="text-muted"><small>{{ __('If checked, this garden will be listed under special gardens.') }}</small></p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <label>{{ __('Select Location on Map') }}</label>
                        <div id="garden-map" style="height: 400px; width: 100%; border:1px solid #ddd"></div>
                        <small class="text-muted">{{ __('Click on map to choose location. You can drag the marker to adjust.') }}</small>
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6 col-lg-6 form-group mt-3">
                        @include('admin.components.form.input',[
                            'label' => __('Ticket Price'),
                            'name'  => 'ticket_price',
                            'type'  => 'number',
                            'value' => old('ticket_price'),
                            'attribute' => 'step="0.01" min="0"'
                        ])
                    </div>
                </div>

                <div class="row">
                    <div class="my-2">
                        <h6 class="float-start"> {{ __("Slider Image") }} </h6>
                        <button class="btn--base float-end" id="file_add_button"> {{ __("Add Image") }} </button>
                    </div>
                </div>
                <div class="row file_prepend" id="file_prepend">
                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
                        <input type="file" class="file-holder image" name="images[]" accept="image/*">
                    </div>
                </div>

                <div class="form-group mt-3">
                    <button class="btn btn--base" type="submit">{{ __('Create Garden') }}</button>
                </div>
            </form>
        </div>
    </div>
@push('script')
<script>
    var file_append = `
        <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 form-group">
            <div class="input-group appent-input">
                <span class="input-group-append">
                    <button class="btn btn-dark btn-sm remove-input" style="height:30px" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </span>
                <input type="file" class="file-holder image" name="images[]" accept="image/*">

            </div>
        </div>`;

    function fileHolderPreview(selector) {
        var inputFields = document.querySelectorAll(selector);
        inputFields.forEach(function(inputField) {
            if (typeof fileHolderAfterLoad !== 'undefined' && fileHolderAfterLoad.previewReInit) {
                fileHolderAfterLoad.previewReInit(inputField);
            }
        });
    }

    $(document).ready(function() {
        $("#file_add_button").click(function(e) {
            e.preventDefault();
            $(".file_prepend").append(file_append);
            fileHolderPreview(".appent-input .image");
        });

        // Remove dynamically added input groups
        $(".file_prepend").on("click", ".remove-input", function(e) {
            e.preventDefault();
            $(this).closest('.form-group').remove();
        });
    });
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function(){
        // Default center (Cairo) if no coordinates provided
        var defaultLat = parseFloat($('#latitude').val()) || 30.0444;
        var defaultLng = parseFloat($('#longitude').val()) || 31.2357;

        var map = L.map('garden-map').setView([defaultLat, defaultLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker;
        if ($('#latitude').val() && $('#longitude').val()) {
            marker = L.marker([parseFloat($('#latitude').val()), parseFloat($('#longitude').val())], {draggable:true}).addTo(map);
            map.setView([parseFloat($('#latitude').val()), parseFloat($('#longitude').val())], 14);
        }

        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(7);
            var lng = e.latlng.lng.toFixed(7);
            if (!marker) {
                marker = L.marker([lat, lng], {draggable:true}).addTo(map);
                marker.on('dragend', function(ev){
                    var p = ev.target.getLatLng();
                    $('#latitude').val(p.lat.toFixed(7));
                    $('#longitude').val(p.lng.toFixed(7));
                });
            } else {
                marker.setLatLng([lat, lng]);
            }
            $('#latitude').val(lat);
            $('#longitude').val(lng);
        });

        if (marker) {
            marker.on('dragend', function(ev){
                var p = ev.target.getLatLng();
                $('#latitude').val(p.lat.toFixed(7));
                $('#longitude').val(p.lng.toFixed(7));
            });
        }
    })();
</script>
@endpush

@endsection
