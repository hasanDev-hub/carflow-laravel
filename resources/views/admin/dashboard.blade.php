@extends('layouts.admin')
@section('title', get_phrase('Dashboard'))
@section('admin_layout')

<style>
    .style-color {
        background-color: #EBEEF4;
        border-radius: 10px !important;
    }
    .chart-title {
        margin-bottom: 30px;
    }
    .chart-title h4 {
        font-size: 20px;
        margin: 0;
        color: #000;
    }
    .chart-title p {
        font-size: 14px;
    }
</style>

<!-- Mani section header and breadcrumb -->
<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gr-15">
                <div class="d-flex flex-column">
                    <h4> {{get_phrase('Dashboard')}} </h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li><a href="javascript:void(0);"> {{get_phrase('Admin')}} </a></li>
                        <li><a href="javascript:void(0);"> {{get_phrase('Dashboard')}} </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        <div class="row">
            <div class="col-sm-6">
                <div class="total-listing dash-card">
                    <div class="dash-icon">
                        <svg width="30" height="30" viewBox="0 0 36 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M26.382 0C32.56 0 36 3.56 36 9.66V30.32C36 36.52 32.56 40 26.382 40H9.62C3.54 40 0 36.52 0 30.32V9.66C0 3.56 3.54 0 9.62 0H26.382ZM10.16 27.48C9.56 27.42 8.98 27.7 8.66 28.22C8.34 28.72 8.34 29.38 8.66 29.9C8.98 30.4 9.56 30.7 10.16 30.62H25.84C26.638 30.54 27.24 29.858 27.24 29.06C27.24 28.24 26.638 27.56 25.84 27.48H10.16ZM25.84 18.358H10.16C9.298 18.358 8.6 19.06 8.6 19.92C8.6 20.78 9.298 21.48 10.16 21.48H25.84C26.7 21.48 27.4 20.78 27.4 19.92C27.4 19.06 26.7 18.358 25.84 18.358ZM16.138 9.3H10.16V9.32C9.298 9.32 8.6 10.02 8.6 10.88C8.6 11.74 9.298 12.44 10.16 12.44H16.138C17 12.44 17.7 11.74 17.7 10.858C17.7 10 17 9.3 16.138 9.3Z" fill="white"/>
                        </svg>                            
                    </div>
                    <h4> {{get_phrase('Total Listing')}} </h4>
                    <h2> {{App\Models\Listing::get()->count()}} </h2>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="total-user dash-card">
                    <div class="dash-icon">
                        <svg width="30" height="30" viewBox="0 0 44 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21.8981 21.0792C28.7604 21.0792 34.6199 22.1672 34.6199 26.5207C34.6199 30.8724 28.798 32 21.8981 32C15.0357 32 9.17618 30.9121 9.17618 26.5603C9.17618 22.2068 14.9981 21.0792 21.8981 21.0792ZM32.8701 18.4578C35.4937 18.4091 38.3142 18.7694 39.3564 19.0251C41.5645 19.4592 43.0168 20.3454 43.6186 21.6333C44.1271 22.6906 44.1271 23.9172 43.6186 24.9727C42.6981 26.9703 39.7307 27.6115 38.5774 27.7772C38.3393 27.8133 38.1476 27.6061 38.1727 27.3666C38.7619 21.8314 34.0754 19.2071 32.863 18.6037C32.811 18.5766 32.8003 18.5352 32.8057 18.51C32.8093 18.492 32.8307 18.4632 32.8701 18.4578ZM11.1312 18.4585C11.1706 18.4639 11.1903 18.4927 11.1939 18.5089C11.1992 18.5359 11.1885 18.5756 11.1384 18.6044C9.9242 19.2078 5.23766 21.8321 5.82683 27.3655C5.8519 27.6068 5.66208 27.8122 5.4239 27.778C4.27062 27.6122 1.30326 26.971 0.382785 24.9735C-0.127595 23.9162 -0.127595 22.6913 0.382785 21.634C0.984495 20.3461 2.43505 19.46 4.64311 19.0241C5.68715 18.7701 8.50588 18.4098 11.1312 18.4585ZM21.8981 0C26.5703 0 30.3166 3.76454 30.3166 8.4657C30.3166 13.1651 26.5703 16.9332 21.8981 16.9332C17.2258 16.9332 13.4795 13.1651 13.4795 8.4657C13.4795 3.76454 17.2258 0 21.8981 0ZM33.3268 1.41179C37.8396 1.41179 41.3836 5.68247 40.1766 10.4395C39.3618 13.642 36.4124 15.7693 33.1262 15.6828C32.7967 15.6738 32.4726 15.6432 32.1592 15.5891C31.9318 15.5495 31.8172 15.2919 31.9461 15.101C33.1997 13.2458 33.9142 11.0141 33.9142 8.61845C33.9142 6.11836 33.1334 3.78759 31.7778 1.8765C31.7348 1.81706 31.7025 1.7252 31.7455 1.65676C31.7813 1.60092 31.8476 1.5721 31.9103 1.55769C32.3669 1.46403 32.8361 1.41179 33.3268 1.41179ZM10.6719 1.41161C11.1625 1.41161 11.6317 1.46385 12.0902 1.55751C12.1511 1.57192 12.2191 1.60254 12.2549 1.65658C12.2961 1.72502 12.2657 1.81688 12.2227 1.87632C10.8671 3.78741 10.0863 6.11818 10.0863 8.61827C10.0863 11.0139 10.8008 13.2456 12.0544 15.1008C12.1833 15.2918 12.0687 15.5493 11.8413 15.589C11.5261 15.6448 11.2037 15.6736 10.8742 15.6826C7.58809 15.7691 4.63863 13.6419 3.82382 10.4393C2.61502 5.68229 6.15903 1.41161 10.6719 1.41161Z" fill="white"/>
                        </svg>
                    </div>
                    <h4> {{get_phrase('Total User')}} </h4>
                    <h2> {{App\Models\User::get()->count()}} </h2>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="total-earning dash-card mb-0">
                    <div class="dash-icon">
                        <svg width="30" height="30" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.51436 30.4537C4.87029 30.5156 4.39779 31.0865 4.45967 31.7306C4.51686 32.3372 5.02779 32.7918 5.62498 32.7918C5.66154 32.7918 5.69904 32.79 5.73748 32.7862C5.97561 32.7637 11.6409 32.1937 18.7875 28.7287C22.979 26.6962 26.8115 24.0825 30.18 20.9597C34.0781 17.3456 37.3565 13.0378 39.9403 8.14309L40.0819 8.54997C40.2497 9.03465 40.7034 9.3384 41.189 9.3384C41.3165 9.3384 41.4459 9.31778 41.5734 9.27372C42.1847 9.06184 42.509 8.39434 42.2962 7.78215L41.2565 4.7859C41.1544 4.49247 40.9406 4.25153 40.6603 4.11559C40.3809 3.97965 40.0584 3.9609 39.765 4.06309L36.7687 5.10278C36.1575 5.31465 35.834 5.98215 36.0459 6.59434C36.2578 7.20559 36.9253 7.52903 37.5375 7.31715L37.7662 7.23747C35.3315 11.8003 32.265 15.8203 28.6322 19.1981C25.4465 22.1606 21.8194 24.6431 17.8519 26.5772C11.0822 29.8772 5.58936 30.4453 5.51436 30.4528V30.4537Z" fill="white"/>
                            <path d="M13.8628 25.1475C20.085 25.1475 25.1475 20.085 25.1475 13.8628C25.1475 7.64062 20.085 2.57812 13.8628 2.57812C7.64062 2.57812 2.57812 7.64062 2.57812 13.8628C2.57812 20.085 7.64062 25.1475 13.8628 25.1475ZM13.8628 4.92281C18.7922 4.92281 22.8038 8.93344 22.8038 13.8638C22.8038 18.7941 18.7931 22.8047 13.8628 22.8047C8.9325 22.8047 4.92188 18.7941 4.92188 13.8638C4.92188 8.93344 8.9325 4.92281 13.8628 4.92281Z" fill="white"/>
                            <path d="M13.6443 15.0137C13.7672 15.0371 14.8415 15.2575 14.8415 15.8509C14.8415 16.3009 14.4028 16.6675 13.8628 16.6675C13.4587 16.6675 13.0903 16.4537 12.9459 16.1359C12.6778 15.5471 11.9831 15.2865 11.3943 15.5546C10.8056 15.8228 10.545 16.5175 10.8131 17.1062C11.1778 17.9078 11.864 18.5115 12.6918 18.8078V19.5531C12.6918 20.2 13.2168 20.725 13.8637 20.725C14.5106 20.725 15.0356 20.2 15.0356 19.5531V18.8078C16.2909 18.3559 17.1862 17.2018 17.1862 15.8509C17.1862 14.3003 15.9675 13.0684 14.0822 12.7103C13.9593 12.6868 12.885 12.4665 12.885 11.8731C12.885 11.4221 13.3237 11.0565 13.8637 11.0565C14.2678 11.0565 14.6362 11.2703 14.7806 11.589C15.0487 12.1778 15.7425 12.4384 16.3322 12.1703C16.9209 11.9021 17.1815 11.2075 16.9134 10.6187C16.5487 9.81715 15.8625 9.21246 15.0347 8.91621V8.1709C15.0347 7.52402 14.5097 6.99902 13.8628 6.99902C13.2159 6.99902 12.6909 7.52402 12.6909 8.1709V8.91621C11.4356 9.36809 10.5403 10.5231 10.5403 11.8731C10.5403 13.4228 11.759 14.6556 13.6453 15.0128L13.6443 15.0137Z" fill="white"/>
                            <path d="M44.25 43.0782H40.7344V25.3154C40.7344 22.6014 38.5266 20.3936 35.8125 20.3936C33.0985 20.3936 30.8906 22.6014 30.8906 25.3154V43.0782H28.9228V33.9414C28.9228 31.2273 26.715 29.0195 24.001 29.0195C21.2869 29.0195 19.0791 31.2273 19.0791 33.9414V43.0782H17.1113V38.4414C17.1113 35.7273 14.9035 33.5195 12.1894 33.5195C9.47533 33.5195 7.26752 35.7273 7.26752 38.4414V43.0782H3.75189C3.10502 43.0782 2.58002 43.6032 2.58002 44.2501C2.58002 44.897 3.10502 45.422 3.75189 45.422H44.251C44.8978 45.422 45.4228 44.897 45.4228 44.2501C45.4228 43.6032 44.8978 43.0782 44.251 43.0782H44.25Z" fill="white"/>
                        </svg>                            
                    </div>
                    <h4> {{get_phrase('Total Earning')}} </h4>
                    <h2> {{currency(App\Models\Subscription::get()->sum('paid_amount'))}} </h2>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="total-agent dash-card mb-0">
                    <div class="dash-icon">
                        <svg width="30" height="30" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 30.3479C32.6773 30.3479 40 31.7579 40 37.1979C40 42.64 32.6292 44 24 44C15.3247 44 8 42.59 8 37.1499C8 31.7079 15.3708 30.3479 24 30.3479ZM24 4C29.8782 4 34.588 8.70805 34.588 14.5821C34.588 20.4562 29.8782 25.1662 24 25.1662C18.1238 25.1662 13.412 20.4562 13.412 14.5821C13.412 8.70805 18.1238 4 24 4Z" fill="white"/>
                        </svg>                            
                    </div>
                    <h4> {{get_phrase('Total Agent')}} </h4>
                    <h2> {{App\Models\User::where('is_customer', 1)->get()->count()}} </h2>
                </div>
            </div>            
        </div>        
    </div>

@php
    $monthlyData = App\Models\Subscription::select(
        DB::raw('MONTH(created_at) as month'),
        DB::raw('SUM(paid_amount) as total_amount')
    )
    ->groupBy(DB::raw('MONTH(created_at)'))
    ->get();
    // Create an array to store total amounts indexed by month
    $totalAmountsByMonth = [];
    for ($i = 1; $i <= 12; $i++) {
        $totalAmountsByMonth[$i] = 0;
    }
    // Populate total amounts for months that have data
    foreach ($monthlyData as $data) {
        $totalAmountsByMonth[$data->month] = $data->total_amount;
    }
    // Create x-values and y-values arrays
    for ($i = 1; $i <= 12; $i++) {
        $monthName = substr(date('F', mktime(0, 0, 0, $i, 1)), 0, 3);
        $xvalues[] = $monthName;
        $yvalues[] = $totalAmountsByMonth[$i];
    }
    $xvalues[12] = '';
    $yvalues[12] = '';

@endphp

    <div class="col-sm-7 style-color p-3 rounded">
        <div class="chart-title">
            <h4 class="card-title"> {{get_phrase('Subscription this year')}} </h4>
            <p> {{get_phrase('Users from all channels')}} </p>
        </div>
        <script src="{{asset('assets/js/chart.js')}}"></script>
        <canvas id="myChart" class="w-100"></canvas>
        <script>
            "use strict";
            const xValues = @json($xvalues);
            const yValues = @json($yvalues);
        
            new Chart("myChart", {
                type: "line",
                data: {
                    labels: xValues,
                    datasets: [{
                        fill: true,
                        lineTension: 0,
                        steppedLine: true,
                        pointRadius: 0,
                        backgroundColor: "rgba(0, 0, 255, 0.1)",
                        borderColor: "rgba(0, 0, 255, 1)",
                        borderWidth: 2,
                        borderJoinStyle: 'round',
                        data: yValues
                    }]
                },
                options: {
                    legend: { display: false },
                    tooltips: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            title: function(tooltipItem, data) {
                                // Display the month as the tooltip title
                                return data.labels[tooltipItem[0].index];
                            },
                            label: function(tooltipItem, data) {
                                // Display the sales amount with a currency symbol
                                return 'Sales: ' + new Intl.NumberFormat('en-US', {
                                    style: 'currency',
                                    currency: 'USD' // Change to your desired currency code
                                }).format(tooltipItem.yLabel);
                            }
                        }
                    },
                    scales: {
                        xAxes: [{
                            barPercentage: 0.5,
                            gridLines: {
                                display: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });
        </script>      

    </div>
</div>

    
@endsection