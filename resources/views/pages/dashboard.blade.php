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
                                        <div class="col-xs-12 pc-40">
                                            {{--<h2 class="Title">asasas </h2>--}}
                                            <h3 class="secTitle">Khatib Details </h3>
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
                                                        <h5 class="singleBoxSubTitle">Number of Participant</h5>
                                                        <div class="icon">
                                                            <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{ isset($location_count['khatib'])&&count($location_count['khatib'])>0?$location_count['khatib'][0]->div_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Division</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['khatib'])&&count($location_count['khatib'])>0?$location_count['khatib'][0]->dis_count:0}}</h3>
                                                    <p class="SurveyorType text-center">District</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['khatib'])&&count($location_count['khatib'])>0?$location_count['khatib'][0]->upa_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Upazila</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['khatib'])&&count($location_count['khatib'])>0?$location_count['khatib'][0]->uni_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Union</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="container">
                                    <div class="row pc-40 report-header" style="justify-content: space-between;">
                                        <div class="col-xs-12 pc-40">
                                            {{--<h2 class="Title">asasas </h2>--}}
                                            <h3 class="secTitle">Imam Details </h3>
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
                                                        <h1 class="singleBoxTitle">{{isset($user_count['imam'])?$user_count['imam']:0}}</h1>
                                                        <h5 class="singleBoxSubTitle">Number of Participant</h5>
                                                        <div class="icon">
                                                            <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['imam']) && count($location_count['imam'])>0?$location_count['imam'][0]->div_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Division</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['imam']) && count($location_count['imam'])>0?$location_count['imam'][0]->dis_count:0}}</h3>
                                                    <p class="SurveyorType text-center">District</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['imam']) &&count($location_count['imam'])>0?$location_count['imam'][0]->upa_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Upazila</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['imam']) &&count($location_count['imam'])>0?$location_count['imam'][0]->uni_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Union</p>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="container">
                                    <div class="row pc-40 report-header" style="justify-content: space-between;">
                                        <div class="col-xs-12 pc-40">
                                            {{--<h2 class="Title">asasas </h2>--}}
                                            <h3 class="secTitle">Muazzin Details </h3>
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
                                                        <h1 class="singleBoxTitle">{{isset($user_count['muazzin'])?  $user_count['muazzin']:0}}</h1>
                                                        <h5 class="singleBoxSubTitle">Number of Participant</h5>
                                                        <div class="icon">
                                                            <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                            <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['muazzin'][0])?$location_count['muazzin'][0]->div_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Division</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['muazzin'][0]) ? $location_count['muazzin'][0]->dis_count:0}}</h3>
                                                    <p class="SurveyorType text-center">District</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['muazzin'][0]) ? $location_count['muazzin'][0]->upa_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Upazila</p>
                                                </div>
                                                <div class="SurveyorCountBox">
                                                    <h3 class="SurveyorTitle text-center">{{isset($location_count['muazzin'][0])?$location_count['muazzin'][0]->uni_count:0}}</h3>
                                                    <p class="SurveyorType text-center">Union</p>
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
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                        <div class="row">
                                            <script type = "text/javascript" src = "https://www.gstatic.com/charts/loader.js">
                                            </script>
                                            <script type = "text/javascript">
                                                google.charts.load('current', {packages: ['corechart']});
                                            </script>

                                            <div id = "container" style = "width: 550px; height: 400px; margin: 0 auto">
                                            </div>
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
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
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

                                            function drawChart() {
                                                var data = google.visualization.arrayToDataTable([
                                                    ['Year', 'Sales', 'Expenses', 'Profit'],
                                                    ['2014', 1000, 400, 200],
                                                    ['2015', 1170, 460, 250],
                                                    ['2016', 660, 1120, 300],
                                                    ['2017', 1030, 540, 350]
                                                ]);

                                                var options = {
                                                    chart: {
                                                        title: 'Company Performance',
                                                        subtitle: 'Sales, Expenses, and Profit: 2014-2017',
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