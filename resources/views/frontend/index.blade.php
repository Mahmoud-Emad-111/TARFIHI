@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp
@extends('frontend.layouts.master')

@push("css")

@endpush

@section('content')



@include('frontend.partials.banner')
@include('frontend.partials.best-property')
@include('frontend.partials.featured-property')



 @foreach ($page_section->sections ?? [] as $item)
    @if ($item->section->key == 'gallery-section')
        @include('frontend.partials.gallery')

    @elseif ($item->section->key == 'help-center-section')
        @include('frontend.partials.call-center')

    @elseif ($item->section->key == 'agent-section')
        @include('frontend.partials.team')

    @elseif ($item->section->key == 'testimonials-section')
        @include('frontend.partials.testimonial')

    @elseif ($item->section->key == 'announcement-section')
        @include('frontend.partials.blog')

    @elseif ($item->section->key == 'services-section')
        @include('frontend.partials.service')

    @elseif ($item->section->key == 'brand-section')
        @include('frontend.partials.brand')

    @endif
@endforeach











@include('frontend.partials.recent-view-property')


@endsection


@push("script")

<script>
     var auth_status = {{ $auth_status ?? 0 ? '1' : '0' }};
        auth_status = parseInt(auth_status);

    $(".slider-range").slider({
        range: true,
        min: 12.00,
        max: 15000.00,
        values: [12.00, 15000.00],
        slide: function (event, ui) {
            $(".amount").val("$" + ui.values[0] + " - $" + ui.values[1]);
            $('input[name=min_price]').val(ui.values[0]);
            $('input[name=max_price]').val(ui.values[1]);
        },
        change: function () {
            var brand = [];
            var min = $('input[name="min_price"]').val();
            var max = $('input[name="max_price"]').val();
            $('.brand-filter input:checked').each(function () {
                brand.push(parseInt($(this).attr('value')));
            });

            var category_id = $(document).find('.filter-category li a.active').data('id');
        }
    });

    $(".amount").val("$" + $(".slider-range").slider("values", 0) + " - $" + $(".slider-range").slider("values", 1));




    $('.rent').click(function () {
        $('#search_type').val('FOR RENT');
    });

    $('.sale').click(function () {
        $('#search_type').val('FOR SALE');
    });


    $(document).ready(function () {
        $('.clearButton').click(function () {
            // Clear all input and textarea fields in the form
            $('#filterForm').find('input, textarea').val('');

            $('#filterForm').find('input[type="text"], input[type="email"], input[type="password"], textarea').val('');
            $('#filterForm').find('select').prop('selectedIndex', 0); // Reset select to the first option
            $('#filterForm').find('input[type="checkbox"]').prop('checked', false); // Uncheck all checkboxes

        });
    });

</script>

@endpush
