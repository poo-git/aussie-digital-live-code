<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Staking History
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="/user/stake"><i class="fa fa-dashboard"></i> Stake</a></li>
            <li class="active">Graph</li>
        </ol>
    </section>
    <!-- <script type="text/javascript" src="http://code.jquery.com/jquery-1.9.1.js"></script>-->
    <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>-->
    <section class="content">
        <!--menus-->
        <div style="float:right">
            <ul class="graph-interval-ul">
                <li onclick="changeInterval('day')">
                    <div  class="graph-interval day" >All Data</div>
                </li>
                <li onclick="changeInterval('week')" >
                    <div class="graph-interval week">1 Week</div>
                </li>
                <li onclick="changeInterval('month')">
                    <div  class="graph-interval month">1 Month</div>
                </li>
            </ul>
        </div>
        <div class="box box-info" style="margin-top:45px">
            <!--<div class="box-header">
                <h3 class="box-title">List of Staking Graph</h3>
            </div>-->
            <!-- /.box-header -->
<!--

            <br/><br/><br/><br/>-->


            <div id="linechart"></div>

            <!--<div id="chart-container">
                FusionCharts will render here
            </div>-->
            <!-- /.box-body -->
        </div>
        <div id="demo"  ></div>
    </section>

</div>
<style>
    .graph-interval-ul {padding: 0; margin: 0 0 20px 0;}
    .graph-interval-ul li {display: inline-block; padding: 6px 15px; color: black; border:1px solid #333; border-radius: 12px; margin-right: 5px;}
    .graph-interval-ul li.active {

        /*background: #2ae59b;*/
        /*background: -moz-linear-gradient(left,  rgba(18,111,183,1) 0%, rgba(15,79,153,1) 100%);*/
        /*background: -webkit-linear-gradient(left,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);*/
        /*background: linear-gradient(to right,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);*/
        /*filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#2ae59b', endColorstr='#0f4f99',GradientType=1 );*/

    }
    .graph-interval-ul li:hover{

        cursor: pointer;
        background: #2ae59b;
       /* background: -moz-linear-gradient(left,  rgba(18,111,183,1) 0%, rgba(15,79,153,1) 100%);
        background: -webkit-linear-gradient(left,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        background: linear-gradient(to right,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#126fb7', endColorstr='#0f4f99',GradientType=1 );*/

    }
    #linechart text {
        fill: white !important;
    }
    div.google-visualization-tooltip {
        width: 200px;
        height:auto;
        background-color: white;
        text-align: center;
    }

</style>
<?php
//echo $this->Html->script(['user/zoomchart.js']);?>
<script src="https://cdn.zoomcharts-cloud.com/1/stable/zoomcharts.js"></script>
<script type="text/javascript">
    var ZoomChartsLicense = "ZCS-lesq3ftk6: ZoomCharts SDK 30 day Free Trial License for nir..@..s.com (valid for testing only); upgrades until: 2019-10-03";
    var ZoomChartsLicenseKey = "58641005814222487c789acdbdf3b650030852850886df2221"+
        "9ada204cbd9fa221567924b197f7429ef4a3ac1fd8f8608e4ab8ab666644bacb7d56c1feda69c"+
        "84a225a6a3d13ea4a9e0295936fc29eb300b4f3dc8a25f2794c4e8b9f50122d1ca5dc1beb18ad"+
        "abfbe28424d07e79dc914d714a92bc132c24d1feaa151a4ab738235d72034f2577c2d2911e770"+
        "5fb85265bf090ac7b97bb3465a3cd42891e386ec11b863968a7ed46f51575794f0a050549e884"+
        "4bcf7cc5cef91a7757185586857812f98bd13c7ba9d9ef62f6bff629ca7d0f75ec74d84885c82"+
        "3a00c07b550fbee55f819ab0e704a7e0c37cb7eb2d5896edae48c61efe9cfd29b1f578bfae6e6";
</script>

<script>

    var t = new TimeChart(
        {
            container: document.getElementById("demo"),
            data:
                {
                    units: ["h"],
                    url: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'zoomGraph']); ?>"
                },
            theme:TimeChart.themes.dark,
            valueAxis: {
                "va1": {
                    title: "AUD",
                    side: "left",
                    position: "outside",
                    hgrid: true,
                    zeroLine: "visible", // "visible", "floating" or "center"
                    style: {
                        title: { font: "20px Arial", alignment: "center", margin: 0,fillColor:"#ffffff" },
                        // tick: { lineColor: "blue" },
                        valueLabel: {
                            font: "15px Arial",
                            margin: 0,
                            textStyle:{
                                fillColor: "#ffffff"
                            }
                        },
                        labelSpacing: 20,
                        baseLine: { lineColor: "black", lineWidth: 2 },
                        // hgrid: { lineColor: "blue" }
                    }
                }/*,
                "secondary": {
                    title  : 'USD',
                    side: "right",
                    position: "outside",
                    axisLine: true,
                    style: { axisLine: { lineDash: [3, 3] } }
                }*/
            },
            timeAxis:{
                vgrid: false,
                enabled : true,
                style: {
                    majorTimeLabel: {
                        fillColor: "#ffffff"
                    },
                    minorTimeLabel: {
                        fillColor: "#ffffff"
                    }
                }
            },
            toolbar:{
                location: "outside",
                zoomOut: true,
                displayUnit: false,
                export: false,
                logScale: true,
                "periods": [{
                    "name": "Last day",
                    "displayAnchor": "now",
                    "displayPeriod": "1 d",
                    "displayUnit": "1 h"
                }, {
                    "name": "Last week",
                    "displayAnchor": "now",
                    "displayPeriod": "1 w",
                    "displayUnit": "6 h"
                }, {
                    "name": "Last month",
                    "displayAnchor": "now",
                    "displayPeriod": "1 M",
                    "displayUnit": "1 d"
                }, {
                    "name": "All data",
                    "displayAnchor": "newestData",
                    "displayPeriod": "max",
                    "displayUnit": "auto"
                }]
            },
            area:{
                style:{
                    fillColor:'#171b30'
                }
            },
            series: [
                {
                    id: "s1",
                    name:"AUD Token",
                    type: "line",
                    valueAxis: "va1",
                    data: {
                        index: 1,
                        aggregation: "avg",
                    },
                    style:{
                        smoothing: false,
                        lineColor:"#0cbdf1",
                        lineWidth: 2
                    }

                },
                {
                    id: "s2",
                    name:"USD",
                    type: "line",
                    valueAxis: "va1",
                    data: {
                        index: 2,
                        aggregation: "avg",

                    },
                    style:{
                        smoothing: false,
                        lineColor:"white",
                        lineWidth: 1
                    }
                }
            ]
        }
    );
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script>

    function resizeGraph() {
        google.charts.load('current', {packages: ['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        changeInterval('day');
    }
    function changeInterval(val){

        $('.graph-interval-ul li.active').removeClass('active');
        $('.'+val).parent().addClass('active');

        dynamicChart(val);
    }

    function dynamicChart(val) {

        $.ajax({
            type: "POST",
            url: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'generateGraphNewAgain']);?>",
            data: {
                val: val
            },
            success: function (data) {
                data = JSON.parse(data);
                drawGraph(data);
            }
        });
    }

    function drawGraph(graph_data){

        var data = new google.visualization.DataTable();
        data.addColumn('string', '');
        data.addColumn('number', 'Stake Wallet($)');
        data.addRows(graph_data.result.length-1);
        for(var i = 1; i <= graph_data.result.length-1;i++ )
        {
            data.setValue(i-1, 0, graph_data.result[i][0]);
        }


        console.log(graph_data.result[graph_data.result.length -1][1]+5000);
        var options = {
            animation: {
                duration: 1,
            },
            tooltip: {isHtml: true},
            title:'Staking graph',
            backgroundColor: '#0d1c31',
            width:1030,
            height:350,
            textStyle: {
                color:'#fff',
                fontSize: 20,
                fontName: 'Arial',
                bold: true,
                italic: true,

            },
            hAxis: {
                title: "Stake Interval",
                color: '#fff',
                fontSize: 24,
                bold: true
            },
            vAxis: {
                title: 'USD',
                color: '#0000ff',
                fontSize: 24,
                bold: true,
                viewWindowMode:'explicit'
                /*viewWindow:{
                    max:graph_data.result[graph_data.result.length -1][1]+50,
                    min:graph_data.result[1][1]-50,
                }*/
            },
            colors: ['#2ae59b','#0cbdf1', '#0000ff', '#ff0000', '#00ff00']
            // ticks: [{v: 0, f:'Jan'},{v: 1, f:'Feb'},{v: 2, f:'Mar'},{v: 3, f:'Apr'}]
        };
        var chart = new google.visualization.LineChart(document.getElementById('linechart'));

        var index = 1;
        var chartData = graph_data.result;
        var drawChart1 = function() {
            console.log('drawChart index ' + index);
            if (index <= chartData.length-1) {
                //data.setValue(index, 1, 2+index);
                data.setValue(index-1, 1, chartData[index++][1]);
                chart.draw(data, options);
            }
        }

        google.visualization.events.addListener(chart, 'animationfinish', drawChart1);
        chart.draw(data, options);
        drawChart1();
        // chart.draw(data, options);
        console.log(graph_data);
    }
    function drawChart() {
        var value = 'day';
        dynamicChart(value);

    }
    window.onload = resizeGraph();
    window.onresize = resizeGraph;
</script>

<!--<script src="https://cdn.fusioncharts.com/fusioncharts/latest/fusioncharts.js"></script>
<script type="text/javascript" src="//cdn.fusioncharts.com/fusioncharts/latest/fusioncharts.js"></script>
<script type="text/javascript" src="//cdn.fusioncharts.com/fusioncharts/latest/fusioncharts.timeseries.js"></script>
<script type="text/javascript" src="//cdn.fusioncharts.com/fusioncharts/latest/themes/fusioncharts.theme.fusion.js" ></script>

<script>
    let schema = [{
        "name": "Time",
        "type": "date",
        "format": "%-m/%-d/%Y"
    }, {
        "name": "Sales",
        "type": "number"
    }];
    let data = [
        [
            "1/4/2011",
            16.448
        ],
        [
            "1/5/2011",
            272.736
        ],
        [
            "1/5/2011",
            11.784
        ],
        [
            "12/31/2014",
            20.72
        ],
        [
            "12/31/2014",
            13.904
        ],
        [
            "12/31/2014",
            3.024
        ]
    ];
    let fusionDataStore = new FusionCharts.DataStore();
    let fusionTable = fusionDataStore.createDataTable(data, schema);
    FusionCharts.ready(function () {
        // chart instance
        /*var chart = new FusionCharts({
            type: "column2d",
            renderAt: "chart-container", // container where chart will render
            width: "600",
            height: "400",
            dataFormat: "json",
            dataSource: {
                // chart configuration
                chart: {
                    caption: "Countries With Most Oil Reserves [2017-18]",
                    subcaption: "In MMbbl = One Million barrels"
                },
                // chart data
                data: [
                    { label: "Venezuela", value: "290000" },
                    { label: "Saudi", value: "260000" },
                    { label: "Canada", value: "180000" },
                    { label: "Iran", value: "140000" },
                    { label: "Russia", value: "115000" },
                    { label: "UAE", value: "100000" },
                    { label: "US", value: "30000" },
                    { label: "China", value: "30000" }
                ]
            }
        }).render();*/
        new FusionCharts({
            type: 'timeseries',
            renderAt: 'chart-container',
            width: "90%",
            height: 650,
            dataSource: {
                data: fusionTable,
                caption: {
                    text: 'Stake token'
                }
            }
        }).render();
    });
</script>-->

