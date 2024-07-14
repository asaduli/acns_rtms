@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.INSTRUCTOR_GRADE')
                </div>
            </div>
            <div class="portlet-body">

                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'instructor-grade-report/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger"> *</span></label>
                            @if (Auth::user()->group_id == '8')
                                <!--check auth -->
                                <div class="col-md-8">
                                    <div class="control-label"></div> <strong> {{ $trainingYearInfo->name }}
                                    </strong>
                                    {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId']) !!}
                                </div>
                            @else
                                <div class="col-md-8">
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                        'class' => 'form-control
                                                                                                                                                                                                                                                                                                                                                                                                                                        js-source-states',
                                        'id' => 'trainingYearId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                                </div>
                            @endif
                            <!--check auth -->
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                    'class' => 'form-control
                                                                                                                                                                                                                                                                                                                                                                                            js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="GradeId">@lang('label.GRADE'):</label>

                            <span class="multiselect-native-select">
                                <div class="col-md-8">
                                    {!! Form::select('grade_id[]', $gradeList, !empty($gradeIdArr) ? $gradeIdArr : null, [
                                        'class' => 'form-control',
                                        'id' => 'GradeId',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}

                            </span>
                            <span class="text-danger">{{ $errors->first('grade_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="text-center col-md-4 col-md-offset-4">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    @if ($request->generate == 'true')
                        <div class="row">
                            <!--1st chart-->
                            <div class="col-md-12 margin-bottom-20">
                                <canvas id="instrGradeBarchart" width="800" height="300"></canvas>
                                {{-- <div id="instrGradeBarchart" style="width: 100%; height: 500px; margin: 0 auto;"></div> --}}
                            </div>
                            <div class="col-md-12 margin-top-20">
                                <canvas id="instrGradePiechart" width="500" height="200"></canvas>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/js/chart.min.js') }}" type="text/javascript"></script>
    <script>
        $(function() {

            //multiple grade select
            var allSelected = false;
            $('#GradeId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });

            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('instructor-grade-report/getBatch') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        training_year_id: trainingYearId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#batchId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });


            //Bar Chart Start 
            new Chart(document.getElementById("instrGradeBarchart"), {
                type: 'bar',
                data: {
                    labels: [
                        <?php
                if (!empty($gradeArr)) {
                    foreach ($gradeArr as $gradeId => $gradeName) {
                        ?> "{{ $gradeName }}",
                        <?php
                    }
                }
                ?>
                    ],
                    datasets: [{
                        label: "@lang('label.TOTAL_NO_OF_INSTRUCTOR')",
                        backgroundColor: [
                            <?php
                if (!empty($gradeArr)) {
                    foreach ($gradeArr as $gradeId => $gradeName) {
                        $colorCode = !empty(Helper::colorCodeList($gradeId)) ? Helper::colorCodeList($gradeId) : "#3e95cf";
                        ?> "{{ $colorCode }}",
                            <?php

                                    
                    }
                }
                ?>
                        ],
                        borderColor: [
                            <?php
                if (!empty($gradeArr)) {

                    $i =0;
                    foreach ($gradeArr as $gradeId => $gradeName) {
                        $colorCodeBorder = !empty(Helper::colorCodeList($i)) ? Helper::colorCodeList($i) : "#3e95cf";
                        ?> "{{ $colorCodeBorder }}",
                            <?php

                                            $i++;
                                        }
                }
                ?>
                        ],
                        borderWidth: 1,
                        hoverOffset: 4,
                        data: [
                            <?php
                if (!empty($gradeArr)) {
                    foreach ($gradeArr as $gradeId => $gradeName) {
                        ?>
                            {{ isset($instrGradeMksArr[$gradeId]->noOfInstr) ? $instrGradeMksArr[$gradeId]->noOfInstr : 0 }},
                            <?php
                    }
                }
                ?>
                        ]
                    }]
                },
                options: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: '@lang('label.INSTRUCTOR_GRADE_SUMMARY')'
                    }
                }
            });

            //Bar Chart End


            //pie chart start
            new Chart(document.getElementById("instrGradePiechart"), {
                type: 'pie',
                data: {
                    labels: [
                        <?php
            if (!empty($gradeArr)) {
                foreach ($gradeArr as $gradeId => $gradeName) {
                    ?> "{{ $gradeName }}",
                        <?php
                }
            }
            ?>
                    ],
                    datasets: [{
                        label: "Total Instructor",
                        backgroundColor: [
                            <?php
                if (!empty($gradeArr)) {
                    foreach ($gradeArr as $gradeId => $gradeName) {
                        $colorCode = !empty(Helper::colorCodeList($gradeId)) ? Helper::colorCodeList($gradeId) : "#3e95cf";
                        ?> "{{ $colorCode }}",
                            <?php

                                    
                    }
                }
                ?>
                        ],
                        data: [
                            <?php
            if (!empty($gradeArr)) {
                foreach ($gradeArr as $gradeId => $gradeName) {
                    ?>
                            {{ !empty($instrGradeMksArr[$gradeId]->noOfInstr) ? $instrGradeMksArr[$gradeId]->noOfInstr : 0 }},
                            <?php
                }
            }
            ?>
                        ]
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: '@lang('label.INSTRUCTOR_GRADE_SUMMARY')'
                    }
                }
            });

            //pie chart end

        });
    </script>
@stop
