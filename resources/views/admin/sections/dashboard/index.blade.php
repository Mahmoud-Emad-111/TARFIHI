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
    ], 'active' => __("Dashboard")])
@endsection

@section('content')
    <div class="dashboard-area">
        <div class="dashboard-item-area">
            <div class="row">

                <div class="col-xxxl-3 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __('Total Users') }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_users }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __('Active') }} {{ $active_users }}</span>
                                    <span class="badge badge--warning">{{ __("Unverified") }} {{ $unverified_users }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart11" data-percent="{{ $user_percent }}"><span>{{ round($user_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxxl-3 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __('Active Tickets') }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_tickets }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __('Active') }} {{ $active_tickets }}</span>
                                    <span class="badge badge--warning">{{ __('Pending') }} {{ $pending_tickets }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart7" data-percent="{{ $ticket_percent }}"><span>{{ round($ticket_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxxl-3 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{__('Total Properties')}}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ @$total_property }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--success">{{ __('Active') }} {{ $active_property }}</span>
                                    <span class="badge badge--warning">{{ __('Pending') }} {{ $pending_property }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart6" data-percent="{{ $active_percent }}"><span>{{ round($active_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxxl-3 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{__('companies')}}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ @$total_property }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--success">{{ __('Active') }} {{ $active_property }}</span>
                                    <span class="badge badge--warning">{{ __('Pending') }} {{ $pending_property }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart6" data-percent="{{ $active_percent }}"><span>{{ round($active_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <div class="chart-area mt-15">
        <div class="row mb-15-none">


            <div class="col-xxl-12 col-xl-12 col-lg-12 mb-20">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{__('Property Renew')}}</h4>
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

            <div class="col-xxxl-6 col-xxl-3 col-xl-6 col-lg-6 mb-15">
                <div class="chart-wrapper">
                    <div class="chart-area-header">
                        <h5 class="title">{{ __("User Analytics") }}</h5>
                    </div>
                    <div class="chart-container">
                        <div id="chart4" data-chart_four_data="{{ json_encode($chartData['chart_four_data']) }}" class="balance-chart"></div>
                    </div>
                    <div class="chart-area-footer">
                        <div class="chart-btn">
                            <a href="{{ setRoute('admin.users.index') }}" class="btn--base w-100">{{__("View User")}}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxxl-6 col-xxl-6 col-xl-6 col-lg-6 mb-15">
                <div class="chart-wrapper">
                    <div class="chart-area-header">
                        <h5 class="title">{{ __('Plan Renew') }}</h5>
                    </div>
                    <div class="chart-container">
                        <div id="chart5" data-chart_five_data="{{ json_encode($chartData['chart_five_data']) }}" class="growth-chart"></div>
                    </div>
                    <div class="chart-area-footer">
                        <div class="chart-btn">
                            <a href="{{ setRoute('admin.transaction-log.index') }}" class="btn--base w-100">{{ __('View Donation') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="table-area mt-15">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __('Latest Transactions') }}</h5>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('Full Name') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Username') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Method') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Time') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $item)
                            <tr>
                                <td><span>{{ @$item->user->fullname }}</span></td>
                                <td><span>{{ @$item->user->email }}</span></td>
                                <td><span>{{ @$item->user->username }}</span></td>
                                <td><span>{{ get_amount(@$item->total_payable)}} {{ get_default_currency_symbol() }}</span></td>
                                <td><span class="text--info">{{ @$item->gateway_currency->name }}</span></td>
                                <td><span class="{{ @$item->stringStatus->class }}"> {{ @$item->stringStatus->value }} </span></td>

                                <td>{{ $item->created_at->format('d-m-y h:i:s A') }}</td>
                                <td>

                                    <a href="{{ setRoute('admin.transaction-log.index') }}" class="btn btn--base"><i class="las la-expand"></i></a>
                                </td>
                            </tr>

                        @empty

                        @endforelse


                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>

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



        // User Analytics
        var chart4 = $('#chart4');
        var chart_four_data = chart4.data('chart_four_data');

        var options = {
            series: chart_four_data,
            chart: {
            width: 350,
            type: 'pie'
            },
            colors: ['#10c469', '#f03d30', '#ff9f43', '#A192D9'],
            labels: ['{{__("Active")}}', '{{__("Banned")}}','{{__("Unverified")}}', '{{__("All")}}'],
            responsive: [{
            breakpoint: 1480,
            options: {
                chart: {
                width: 280
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 1199,
            options: {
                chart: {
                width: 380
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 575,
            options: {
                chart: {
                width: 280
                },
                legend: {
                position: 'bottom'
                }
            }
            }],
            legend: {
            position: 'bottom'
            },
            };

        var chart = new ApexCharts(document.querySelector("#chart4"), options);
        chart.render();






        var chart5 = $('#chart5');
        var chart_five_data = chart5.data('chart_five_data');

        var options = {
            series: chart_five_data,
            chart: {
            width: 350,
            type: 'donut',
            },
            colors: ['#5A5278', '#6F6593', '#8075AA', '#A192D9'],
            labels: ['{{ __("Today") }}', '1 {{ __("Week") }}', '1 {{ __("Month") }}', '1 {{ __("Year") }}'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
            breakpoint: 1600,
            options: {
                chart: {
                width: 100,
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 1199,
            options: {
                chart: {
                width: 380
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 575,
            options: {
                chart: {
                width: 280
                },
                legend: {
                position: 'bottom'
                }
            }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#chart5"), options);
        chart.render();



    </script>
@endpush
