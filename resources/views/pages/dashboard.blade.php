@extends('layouts.master')
<style>
    .main-content .container {
        border-left: none;
        border-bottom: none;
    }

    .container {
        max-width: none !important;
        width: auto !important;
    }
</style>
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />
    <div class="right_col" role="main" >
    {{--<div class="" role="main" style="padding: 10px 20px 0;margin-left: 230px; background: #F7F7F7">--}}
    <!-- top tiles -->

        <!-- /top tiles -->

        {{--<div class="row">--}}
        <div class="col-md-12 col-sm-12 col-xs-12">
            <?php
            //                echo '<pre>';
            //                print_r($location_count);

            ?>
            <div class="x_content">
                <div class="x_panel">
                    {{--<div class="x_title">--}}
                    <div class="surveyResultBody">
                        <div class="container">
                            <div class="row pc-40 report-header" style="justify-content: space-between;">
                                <div class="col-xs-12 pc-40" style="display: flex; justify-content: end">
                                    {{--<h2 class="Title">asasas </h2>--}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <?php
                                            $district = isset($_GET['district_id'])?$_GET['district_id']:'' ;
                                            ?>
                                            <select id="form-field-select-34 district_change" onchange="districtChange(this)" class="district_change form-control district_list" name="district">
                                                <option value="">District </option>

                                                @if(isset($all_districts) && !empty($all_districts) && count($all_districts)>0)
                                                    @foreach($all_districts as $key =>$districts)
                                                        {{-- <option data-code="{{$districts->division_code}}"  value="{{$districts->id}}">{{$districts->division_name}}-{{$districts->division_code}}</option> --}}
                                                        <option data-code="{{$districts->district_code}}"  value="{{ old('district',$districts->id) }}" {{ $district == $districts->id ? 'selected' : '' }}>{{$districts->district_name}}</option>
                                                    @endforeach
                                                @endif

                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{--<div class="row pc-40 float-right" >
                                    <a style="margin-right: 1px" href="{{url('campaign/excel/'.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><button class="btn-export"><i class="fa fa-file-excel"></i>   Export This Report To Excel</button></a>
                                </div>--}}

                            </div>


                            <div class="row m-35 pc-40">
                                <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        {{--<div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">11%</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Completation Status</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($user_count['khatib'])?$user_count['khatib']:0}}</h1>
                                                <h5 class="singleBoxSubTitle">Number of Khatib</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        {{--<div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">11%</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Completation Status</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($user_count['imam'])?$user_count['imam']:0}}</h1>
                                                <h5 class="singleBoxSubTitle">Number of Imam</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        {{--<div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">11%</h1>
                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                <h5 class="singleBoxSubTitle">Completation Status</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <div class="singleBox bgGray br20 p20">
                                                <h1 class="singleBoxTitle">{{isset($user_count['muazzin'])?  $user_count['muazzin']:0}}</h1>
                                                <h5 class="singleBoxSubTitle">Number of Muazzin</h5>
                                                <div class="icon">
                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>



                    </div>
                    {{--</div>--}}
                </div>
            </div>
            {{--</div>--}}

            <div class="x_content">
                <div class="x_panel">
                    {{--<div class="x_title">--}}
                    <div class="surveyResultBody">
                        <div class="container">
                            <div class="row pc-40 report-header" style="justify-content: space-between;">
                                <div class="col-xs-12 pc-40">
                                    {{--<h2 class="Title">asasas </h2>--}}
                                    {{--<h3 class="secTitle">Khatib Details </h3>--}}
                                </div>
                                {{--<div class="row pc-40 float-right" >
                                    <a style="margin-right: 1px" href="{{url('campaign/excel/'.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><button class="btn-export"><i class="fa fa-file-excel"></i>   Export This Report To Excel</button></a>
                                </div>--}}

                            </div>


                            <div class="row m-35 pc-40">
                                <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                    <div class="row">
                                        <script type = "text/javascript" src = "https://www.gstatic.com/charts/loader.js">
                                        </script>
                                        <script type = "text/javascript">
                                            google.charts.load('current', {packages: ['corechart']});
                                        </script>

                                        <div id = "container" style = "width: 550px; height: 400px; margin: 0 auto">
                                        </div>
                                        @if(count($user_chart)>0)
                                        <script language = "JavaScript">

                                            var user_info = <?php echo json_encode($user_chart) ?>

                                            function drawChart() {
                                                // Define the chart to be drawn.
                                                var data = new google.visualization.DataTable();
                                                data.addColumn('string', 'Browser');
                                                data.addColumn('number', 'Percentage');
                                                data.addRows(user_info);

                                                // Set chart options
                                                var options = {
                                                    'title':'Islamic Foundation Trust Member',
                                                    'width':550,
                                                    'height':400,
                                                    pieHole: 0.4
                                                };

                                                // Instantiate and draw the chart.
                                                var chart = new google.visualization.PieChart(document.getElementById('container'));
                                                chart.draw(data, options);
                                            }
                                            google.charts.setOnLoadCallback(drawChart);
                                        </script>
                                            @else
                                            <script type="text/javascript">
                                                google.charts.load('current', {'packages':['corechart']});
                                                google.charts.setOnLoadCallback(drawChart);

                                                function drawChart() {

                                                    var data = google.visualization.arrayToDataTable([
                                                        ['Effort', 'Amount given'],
                                                        ['No Data',     100],
                                                    ]);

                                                    var options = {
                                                        'title':'Islamic Foundation Trust Member (No Data Found)',
                                                        'width':550,
                                                        'height':400,
                                                        pieHole: 0.4,
                                                        pieSliceTextStyle: {
                                                            color: 'black',
                                                        },
                                                        legend: 'none'
                                                    };

                                                    var chart = new google.visualization.PieChart(document.getElementById('container'));
                                                    chart.draw(data, options);
                                                }
                                            </script>
                                            @endif
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">

                                    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
                                    <div id="chart_div"></div>
                                    <br/>
                                    {{--<div id="btn-group">
                                        <button class="button button-blue" id="none">No Format</button>
                                        <button class="button button-blue" id="scientific">Scientific Notation</button>
                                        <button class="button button-blue" id="decimal">Decimal</button>
                                        <button class="button button-blue" id="short">Short</button>
                                    </div>--}}
                                    <script type="text/javascript">

                                        google.charts.load('current', {'packages':['bar']});
                                        google.charts.setOnLoadCallback(drawChart);
                                        var barChartData = <?php echo json_encode($payment_chart) ?> ;
                                        function drawChart() {
                                            var data = google.visualization.arrayToDataTable(barChartData);

                                            var options = {
                                                chart: {
                                                    title: 'Islamic Foundation Monthly fees',
                                                    // subtitle: 'Khatib, Imam, and Muazzin',
                                                },
                                                bars: 'vertical', // Required for Material Bar Charts.
                                                hAxis: {format: 'decimal'},
                                                height: 400,
                                                colors: ['#1b9e77', '#d95f02', '#7570b3']
                                            };

                                            var chart = new google.charts.Bar(document.getElementById('chart_div'));

                                            chart.draw(data, google.charts.Bar.convertOptions(options));

                                            var btns = document.getElementById('btn-group');

                                            btns.onclick = function (e) {

                                                if (e.target.tagName === 'BUTTON') {
                                                    options.hAxis.format = e.target.id === 'none' ? '' : e.target.id;
                                                    chart.draw(data, google.charts.Bar.convertOptions(options));
                                                }
                                            }
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>

                    </div>
                    {{--</div>--}}
                </div>
            </div>


        </div>

    </div>
@endsection
@section('JScript')
<script>
    function districtChange(id) {
        var district_id = id.value;
        var site_url = $('.site_url').val();
        window.location = site_url+"/administrator/dashboard?district_id="+district_id;

    }
</script>
@endsection