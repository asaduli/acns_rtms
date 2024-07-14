@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RELIGOIN_WISE_SUMMARY')
            </div>
            <div class="actions">
                <?php
                $dataCount = count($religionRectSummary);
                if (!empty($request->batch_id) && !empty($centerId) && !empty($request->religion_id)) {
                    $dataCount = count($religionRectInfo);
                }
                ?>
                @if(!empty($dataCount))
                <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
                <a class="btn btn-md green-seagreen vcenter" target="_blank"
                   href="{!! URL::full().$oparator.'view=print' !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                </a>
                <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                            class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-primary vcenter" href="{!! URL::full().$oparator.'view=excel' !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                </a>
                @endif
            </div>
        </div>
        <div class="portlet-body">
            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'religionWiseSummaryReport/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):</label>
                        <div class="col-md-8">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' =>'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                        <div class="col-md-8">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'form-control js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="religionId">@lang('label.RELIGION'):</label>
                        <div class="col-md-8">
                            {!! Form::select('religion_id', $religionList, Request::get('religion_id'), ['class' =>'form-control js-source-states', 'id' => 'religionId']) !!}
                            <span class="text-danger">{{ $errors->first('religion_id') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="text-center col-md-4 col-md-offset-4">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.GENERATE')
                    </button>
                </div>
            </div>
            {!! Form::close() !!}

            <!-- End Filter -->
            <div id="reportBody">
                <div class="row">
                    <div class="col-md-12">
                        @if(!empty($request->batch_id) && !empty($centerId) && !empty($request->religion_id))
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH'): {{$batchList[$request->batch_id]}}</span> |
                            @if(in_array(Auth::user()->group_id, [1, 2]))
                            <span>@lang('label.CENTER'): {{$centerList[$centerId]}}</span> |
                            @endif
                            <span>@lang('label.RELIGION'): {{$religionList[$request->religion_id]}}</span>
                        </h5>
                        <div class="table-responsive sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">@lang('label.HEIGHT')</th>
                                        <th class="text-center vcenter">@lang('label.DATE_OF_BIRTH')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$religionRectInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($religionRectInfo as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            <?php if (!empty($target->photo)) { ?>
                                                <img width="50" height="auto"
                                                     src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}"
                                                     alt="{{ $target->full_name}}" />
                                                 <?php } else { ?>
                                                <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                                     alt="{{ $target->full_name}}" />
                                                 <?php } ?>
                                        </td>
                                        <td class="text-center vcenter">{{$target->recruit_no}}</td>
                                        <td class="text-left vcenter">{{$target->full_name}}</td>
                                        <td class="text-center vcenter">{{$target->code}}</td>
                                         <?php
                                        $height = $target['ht_ft'] . '\' ' . $target['ht_inch'] . '"';
                                        if ($target['ht_ft'] == 0 && $target['ht_inch'] == 0) {
                                            $height = '';
                                        }
                                        ?>
                                        <td class="text-center vcenter">{{$height}}</td>
                                        <td class="text-center vcenter">{{Helper::formatDate2($target->date_of_birth)}}</td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @else
                        <!--details-->
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |

                            <span>@lang('label.RELIGION'): {{!empty($request->religion_id)?$religionList[$request->religion_id]:__('label.ALL')}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.RELIGION')</th>
                                        <th class="text-center vcenter">@lang('label.RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$religionRectSummary->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($religionRectSummary as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            @if(!empty($religionList[$target->religion_id]))
                                            {{$religionList[$target->religion_id]}}
                                            @endif
                                        </td>
                                        <td class="text-center vcenter bold">
                                            <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-religion-id="{{!empty($target->religion_id)?$target->religion_id:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
                                                {{$target->total_rect}}
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-7">
                                    <div id="chartdiv" style="min-width: 310px; height: 350px; margin: 0 auto;"></div>
                                </div>
                                <div class="col-md-5">
                                    <div id="pieChartDiv" style="min-width: 50%; height:150px; margin: 0 auto;"></div>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div id="modalShow" class="modal fade" tabindex="-1" role="basic" aria-hidden="true" >
    <div class="modal-dialog modal-lg">
        <div id="showRect">
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        $(document).on("change", "#trainingYearId", function () {
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            var trainingYearId = $("#trainingYearId").val();
            $('#reportBody').html('');
            $('.actions').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('religionWiseSummaryReport/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#batchId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });
<?php
if (in_array(Auth::user()->group_id, ['1', '2'])) {
    ?>
            $(document).on("change", "#batchId", function () {
                $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
                var batchId = $("#batchId").val();
                $('#reportBody').html('');
                $('.actions').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('religionWiseSummaryReport/getCenter')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {

                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#centerId", function () {
                $('#reportBody').html('');
                $('.actions').html('');
            });
<?php } else { ?>

            $(document).on("change", "#batchId", function () {
                $('#reportBody').html('');
                $('.actions').html('');
            });
<?php } ?>
        $(document).on("change", "#religionId", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });

         $(document).on("click", ".view-recruit", function (e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var religionId = $(this).attr("data-religion-id");
            var trainingYearId = $(this).attr("data-year-id");
            $.ajax({
                url: "{{ URL::to('/religionWiseSummaryReport/getRect')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                     $("#showRect").html('');
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                    religion_id: religionId,
                    training_year_id: trainingYearId,
                },
                success: function (res) {
                    $("#showRect").html(res.html);
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                }
            }); //ajax
        });

 @if(empty($request->batch_id) && empty($request->religion_id))
        //religion chart
        am4core.useTheme(am4themes_animated);
        // Themes end
        // Create chart instance
        var chart = am4core.create("chartdiv", am4charts.XYChart3D);
        // Add data
        chart.data = [
            {recruit: "@lang('label.ISLAM')", percentage:<?php echo!empty($religionCountArr[1]) ? $religionCountArr[1] : 0; ?>},
            {recruit: "@lang('label.HINDUISM')", percentage:<?php echo!empty($religionCountArr[2]) ? $religionCountArr[2] : 0; ?>},
            {recruit: "@lang('label.BUDDHISM')", percentage:<?php echo!empty($religionCountArr[3]) ? $religionCountArr[3] : 0; ?>},
            {recruit: "@lang('label.CHRISTIANITY')", percentage:<?php echo!empty($religionCountArr[4]) ? $religionCountArr[4] : 0; ?>},
            {recruit: "@lang('label.OTHERS')", percentage:<?php echo!empty($religionCountArr[5]) ? $religionCountArr[5] : 0; ?>},
        ];
        // Create axes
        let categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
        categoryAxis.dataFields.category = "recruit";
        categoryAxis.renderer.labels.template.rotation = 300;
        categoryAxis.renderer.labels.template.hideOversized = false;
        categoryAxis.renderer.minGridDistance = 20;
        categoryAxis.renderer.labels.template.horizontalCenter = "right";
        categoryAxis.renderer.labels.template.verticalCenter = "middle";
        categoryAxis.tooltip.label.rotation = 270;
        categoryAxis.tooltip.label.horizontalCenter = "right";
        categoryAxis.tooltip.label.verticalCenter = "middle";
        let valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
        valueAxis.title.text = "Religion Wise Summary";
        valueAxis.title.fontWeight = "bold";
        valueAxis.min = 0;
        valueAxis.strictMinMax = true;
        // Create series
        var series = chart.series.push(new am4charts.ColumnSeries3D());
        series.dataFields.valueY = "percentage";
        series.dataFields.categoryX = "recruit";
        series.name = "Percentage";
        series.dataFields.stdName = "stdName",
                series.tooltipText = "{stdName} \n\
                    {categoryX}: [bold]{valueY} [/]"; //% if uses
        series.columns.template.fillOpacity = .8;
        var columnTemplate = series.columns.template;
        columnTemplate.strokeWidth = 2;
        columnTemplate.strokeOpacity = 1;
        columnTemplate.stroke = am4core.color("#FFFFFF");
        columnTemplate.adapter.add("fill", (fill, target) => {
            return chart.colors.getIndex(target.dataItem.index);
        })

        columnTemplate.adapter.add("stroke", (stroke, target) => {
            return chart.colors.getIndex(target.dataItem.index);
        })

        chart.cursor = new am4charts.XYCursor();
        chart.cursor.lineX.strokeOpacity = 0;
        chart.cursor.lineY.strokeOpacity = 0;



        //        pie chart
        // Create chart instance
        var piechart = am4core.create("pieChartDiv", am4charts.PieChart3D);
        piechart.hiddenState.properties.opacity = 0; // this creates initial fade-in

        // Set data
        var selected;
        var types = [

            {type: "@lang('label.ISLAM')", percent:<?php echo!empty($religionCountArr[1]) ? $religionCountArr[1] : 0; ?>, color: chart.colors.getIndex(0), },
            {type: "@lang('label.HINDUISM')", percent:<?php echo!empty($religionCountArr[2]) ? $religionCountArr[2] : 0; ?>, color: chart.colors.getIndex(0), },
            {type: "@lang('label.BUDDHISM')", percent:<?php echo!empty($religionCountArr[3]) ? $religionCountArr[3] : 0; ?>, color: chart.colors.getIndex(0), },
            {type: "@lang('label.CHRISTIANITY')", percent:<?php echo!empty($religionCountArr[4]) ? $religionCountArr[4] : 0; ?>, color: chart.colors.getIndex(0), },
            {type: "@lang('label.OTHERS')", percent:<?php echo!empty($religionCountArr[5]) ? $religionCountArr[5] : 0; ?>, color: chart.colors.getIndex(0), },
        ];
        // Add data
        piechart.data = generateChartData();
        piechart.innerRadius = am4core.percent(40);
        piechart.depth = 20;
        // Add and configure Series
        var pieSeries = piechart.series.push(new am4charts.PieSeries3D());
        pieSeries.dataFields.value = "percent";
        pieSeries.dataFields.category = "type";
        //        pieSeries.slices.template.propertyFields.fill = "color";
        pieSeries.slices.template.propertyFields.isActive = "pulled";
        pieSeries.slices.template.strokeWidth = 0;
        pieSeries.slices.template.cornerRadius = 5;
        pieSeries.colors.step = 3;
        function generateChartData() {
            var chartData = [];
            for (var i = 0; i < types.length; i++) {
                if (i == selected) {
                    for (var x = 0; x < types[i].subs.length; x++) {
                        chartData.push({
                            type: types[i].subs[x].type,
                            percent: types[i].subs[x].percent,
                            color: types[i].color,
                            pulled: true
                        });
                    }
                } else {
                    chartData.push({
                        type: types[i].type,
                        percent: types[i].percent,
                        color: types[i].color,
                        id: i
                    });
                }
            }
            return chartData;
        }

        pieSeries.slices.template.events.on("hit", function (event) {
            if (event.target.dataItem.dataContext.id != undefined) {
                selected = event.target.dataItem.dataContext.id;
            } else {
                selected = undefined;
            }
            piechart.data = generateChartData();
        });
     @endif
    });
</script>
@stop
