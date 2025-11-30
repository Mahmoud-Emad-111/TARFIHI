@php
    $default = selectedLang();
    $default_lang = system_default_lang();
@endphp

@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Dashboard")])
@endsection

@section('content')
<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Dashboard
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


    <div class="dashboard-area">
        <div class="dashboard-item-area">
            <div class="dashboard-header-wrapper">
                <h4 class="title">{{ __('Dashboard') }}</h4>
            </div>
            <div class="row mb-20-none">
                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-20">
                    <div class="dashbord-item">
                        <div class="dashboard-icon">
                            <i class="las la-industry"></i>
                        </div>
                        <div class="dashboard-content">
                            <h2 class="title">{{ @$total_property->count() }}</h2>
                            <span class="sub-title">{{ __('Total Properties') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-20">
                    <div class="dashbord-item">
                        <div class="dashboard-icon">
                            <i class="las la-industry"></i>
                        </div>
                        <div class="dashboard-content">
                            <h2 class="title">{{ @$total_property->where('status',1)->count() }}</h2>
                            <span class="sub-title">{{ __('Active Properties') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-20">
                    <div class="dashbord-item">
                        <div class="dashboard-icon">
                            <i class="las la-mountain"></i>
                        </div>
                        <div class="dashboard-content">
                            <h2 class="title">{{ @$total_property->sum('view') }}</h2>
                            <span class="sub-title"> {{ __('Total views') }} </span>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-20">
                    <div class="dashbord-item">
                        <div class="dashboard-icon">
                            <i class="lab la-rocketchat"></i>
                        </div>
                        <div class="dashboard-content">
                            <h2 class="title">{{ @$property_review }}</h2>
                            <span class="sub-title">{{ __('Total Visitor Reviews') }}</span>
                        </div>
                    </div>
                </div> --}}
                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-20">
                    <div class="dashbord-item">
                        <div class="dashboard-icon">
                            <i class="las la-thumbs-up"></i>
                        </div>
                        <div class="dashboard-content">
                            <h2 class="title">{{ @$favoraite }}</h2>
                            <span class="sub-title">{{ __('Total Favorites') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="chart-area mt-30">
        <div class="row mb-20-none">
            <div class="col-xxl-7 col-xl-7 col-lg-7 mb-20">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{ __('Recent Statistics') }}</h4>
                </div>
                <div class="chart-wrapper">
                    <div class="chart-container">
                        <div id="chart1" data-chart_one_data="{{ json_encode($chartData['chart_one_data']) }}" data-month_day="{{ json_encode($chartData['month_day']) }}" class="chart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-5 col-xl-5 col-lg-5 mb-20">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{ __('Plan Renew') }}</h4>
                </div>
                <div class="chart-wrapper">
                    <div class="chart-container">
                        <div id="chart2"
                            data-chart_data="{{ json_encode($property_data) }}"
                            class="chart">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-area mt-30">
        <div class="dashboard-header-wrapper">
            <h4 class="title">{{ __('My Properties') }}</h4>
        </div>
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="custom-table two">
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Date Published') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('View') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties as $item)
                            <tr>
                                <td>
                                    <div class="compare-property-wrapper">
                                        <div class="compare-property-thumb">
                                            <img src="{{ get_image(@$item->propertyImage[0]->image,'property-image') }}" alt="property">
                                        </div>
                                        <div class="compare-property-content">
                                            <span class="sub-title">{{ @$item->data->language->$default->address ?? @$item->data->language->$default_lang->address }}</span>
                                            <h5 class="title">{{ @$item->data->language->$default->title ?? @$item->data->language->$default_lang->title }}</h5>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ @$item->created_at }}</td>
                                <td><span class="{{ @$item->stringStatus->class }}">{{ @$item->stringStatus->value }}</span>
                                    <span class="d-none reject_reason">{{ @$item->reject_reason }}</span>
                                    @if ($item->status==3)
                                        <button class="contactMessageBtn btn" class=""><i class="las la-info-circle"></i></button>
                                    @endif
                                </td>
                                <td class="text-center">{{ @$item->view??0 }}</td>
                                <td>
                                    <a href="{{ route('user.property.edit',$item->id) }}" class="btn"><i class="las la-pencil-alt"></i></a>
                                    <button type="button" data-id="{{ $item->id }}" class="btn service-delete-btn"><i class="las la-trash-alt"></i></button>
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 5])
                        @endforelse


                    </tbody>
                </table>
            </div>
        </div>
    </div>


<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Dashboard
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
@endsection


@push('script')
    <script>


        $(".service-delete-btn").click(function(){
            var actionRoute =  "{{ setRoute('user.property.delete') }}";
            var target = $(this).data('id');
            var message     = "Are you sure to delete this property";

            openAlertModal(actionRoute,target,message);
        });



        var chart1 = $('#chart1');
        var chart_one_data = chart1.data('chart_one_data');
        var month_day = chart1.data('month_day');
        var options = {
            series: [
                {
                name: '{{ __("Pending") }}',
                color: "#FFC300",
                data: chart_one_data.pending_data
                }, {
                name: '{{ __("Active") }}',
                color: "#0C56DB",
                data: chart_one_data.success_data
                }, {
                name: '{{ __("Canceled") }}',
                color: "#dc3545",
                data: chart_one_data.canceled_data
                }, {
                name: '{{ __("Expire") }}',
                color: "#ded7e9",
                data: chart_one_data.expire_data
                }
            ],
            chart: {
                height: 350,
                type: "area",
                toolbar: {
                    show: false,
                },
            },
            dataLabels: {
                enabled: false,
            },
            stroke: {
                curve: "smooth",
            },
            xaxis: {
                type: "datetime",
                categories:month_day,
            },
            tooltip: {
                x: {
                    format: "dd/MM/yy HH:mm",
                },
            },
        };

        var chart = new ApexCharts(document.querySelector("#chart1"), options);
        chart.render();


        var chart2 = $('#chart2');
        var property_data = chart2.data('chart_data'); // Use correct data attribute
        var month_day = property_data.dates; // Dynamic x-axis categories

        var options = {
          series: [{
            name: 'Active Properties',
            color: "#0ec6d5",
            data: property_data.active // Use dynamic data
          }],
          chart: {
            type: 'bar',
            toolbar: {
              show: false
            },
            height: 350
          },
          plotOptions: {
            bar: {
              horizontal: false,
              columnWidth: '55%',
              borderRadius: 5,
              endingShape: 'rounded'
            },
          },
          dataLabels: {
            enabled: false
          },
          stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
          },
          xaxis: {
            categories: month_day, // Use dynamic dates from PHP
            title: {
              text: '{{ __("Days of the Month") }}'
            }
          },
          yaxis: {
            title: {
              text: '{{ __("Property Count") }}'
            }
          },
          fill: {
            opacity: 1
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return val + " properties";
              }
            }
          }
        };

        var chart = new ApexCharts(document.querySelector("#chart2"), options);
        chart.render();

    </script>
@endpush
