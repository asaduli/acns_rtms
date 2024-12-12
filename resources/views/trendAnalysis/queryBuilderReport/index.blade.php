@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.QUERY_BUILDER')
                </div>
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'queryBuilder/filter', 'class' => 'form-horizontal']) !!}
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
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):</label>
                            <div class="col-md-8">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('term_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div id="showSubject">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('subject_id[]', $subjectList, $subjectMultiId, [
                                        'class' => 'form-control mt-multiselect btn btn-default',
                                        'id' => 'subjectId',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="showEvent">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="eventId">@lang('label.EVENT') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('event_id[]', $eventList, $eventMultiId, [
                                        'class' => 'form-control mt-multiselect btn btn-default',
                                        'id' => 'eventId',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="profileId">@lang('label.PROFILE'): <span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('profile_id', $profileArr, Request::get('profile_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'profileId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('profile_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="academicId">@lang('label.ACADEMIC_LEVEL'):</label>
                            <div class="col-md-8">
                                {!! Form::select('academic_level_id', $academicLevelArr, Request::get('academic_level_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'academicId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('academic_level_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="gradeId">@lang('label.GRADE'):</label>
                            <div class="col-md-8">
                                {!! Form::select('grade_id', $gradeArr, Request::get('grade_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'gradeId',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="divId">@lang('label.DIV'):</label>
                            <div class="col-md-8">
                                {!! Form::select('div_id', $divArr, Request::get('div_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'divId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="professionId">@lang('label.FAMILY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('profession_id', $professionArr, Request::get('profession_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'professionId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="skillId">@lang('label.SKILL'):</label>
                            <div class="col-md-8">
                                {!! Form::select('skill_id', $skillArr, Request::get('skill_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'skillId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="text-center col-md-4">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                    <div id="reportBody">
                        @if (request('generate') == 'true')
                            <div class="row">
                                <div class="col-md-12 margin-top-20">
                                    <div id="chart" style="width: 100%; height: 500px; margin: 0 auto;"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>
        </div>
    </div>
    <script src="{{ asset('public/js/apexcharts.min.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        $(function() {
            var allSelected = false;
            $('#subjectId').multiselect({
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
            $('#eventId').multiselect({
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
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#subjectId').html('<option value="0">@lang('label.SELECT_SUBJECT_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('queryBuilder/getBatch') }}",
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
            $(document).on("change", "#batchId", function() {

                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#subjectId').html('<option value="0">@lang('label.SELECT_SUBJECT_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('queryBuilder/getTerm') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.subject != '') {
                            $('#termId').html(res.term);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.SUBJECT_WT_NOT_SET')', 'Error', options);
                        }
                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        }
                        if (res.subject != '') {
                            $('#showSubject').html(res.subject);
                            $('.js-source-states').select2();
                        }
                        $('#showEvent').html(res.event);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#termId,#subjectId", function() {

                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var subjectId = $("#subjectId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('queryBuilder/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        subject_id: subjectId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#showEvent').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                            $('#particularId').html(
                                '<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                            $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                            toastr.error('@lang('label.EVENT_TO_SUBJECT_NOT_ASSIGNED')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            //LINE CHART START
            var options = {
                chart: {
                    height: 500,
                    type: 'line',
                    shadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 1
                    },
                    toolbar: {
                        show: true
                    }
                },
                colors: ['#369EAD', '#C24642', '#7F6084', '#4B77BE', '#1BA39C', '#E08283', '#F2784B', '#E35B5A',
                    '#5E738B', '#E08283', '#9A12B3', '#E87E04', '#D91E18', '#555555', '#C49F47'
                ],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                series: [
                    <?php
        if (!empty($groupList)) {
            foreach ($groupList as $groupId => $name) {
        ?> {
                        name: "{{ $name }}",
                        data: [
                            <?php
        if (!empty($eventSubArr)) {
            foreach ($eventSubArr as $eventSubId => $name) {
                $recruitWt = !empty($targetArr[$eventSubId][$groupId]) ? $targetArr[$eventSubId][$groupId] : 0;
                ?> "{{ $recruitWt }}",
                            <?php
            }
        }
        ?>
                        ]
                    },
                    <?php
            }
        }
        ?>

                ],
                title: {
                    text: '.',
                    align: 'left'
                },
                grid: {
                    borderColor: '#e7e7e7',
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                markers: {

                    size: 6
                },
                xaxis: {
                    categories: [
                        <?php
            if (!empty($eventSubArr)) {
                foreach ($eventSubArr as $name) {
                    ?> "{{ $name }}",
                        <?php
                }
            }
            ?>
                    ],
                    title: {
                        text: "{{ $chatTile }}"
                    }
                },
                yaxis: {},
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                }
            }

            var chart = new ApexCharts(
                document.querySelector("#chart"),
                options
            );
            chart.render();
            //ENDOF LINE CHART
        });
    </script>
@stop
