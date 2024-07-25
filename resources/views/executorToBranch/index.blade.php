@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.EXECUTOR_TO_CELL')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{ csrf_field() }}
                {!! Form::hidden('batch_id', $activeBatchInfo->id) !!}
                <div class="row margin-bottom-10">
                    <div class=" col-md-6">
                        <label class=" col-md-8 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-2 ">
                            <div class=" text-right"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-6">
                        <label class="col-md-2 text-left" for="batchId">@lang('label.BATCH') :</label>
                        <div class="col-md-8">
                            <div class="text-left" id="batchId"> <strong> {{ $activeBatchInfo->name }}
                                </strong></div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">

                        <!--get module data-->
                        <div id="showExecutorToBranch">
                            <table class="table table-bordered table-hover table-responsive oic-clk-table">
                                <thead>
                                    <tr>
                                        <th class="vcenter text-center">
                                            <div class="md-checkbox has-success ">
                                                {!! Form::checkbox('check_all', 1, false, ['id' => 'checkAll', 'class' => 'md-check checkbox-modifier']) !!}
                                                <label for="checkAll">
                                                    <span class="inc"></span>
                                                    <span class="check mark-caheck"></span>
                                                    <span class="box mark-caheck"></span>
                                                </label>
                                            </div>
                                        </th>
                                        <th class="vcenter text-center ">@lang('label.CELL')</th>
                                        <th class="vcenter text-center">@lang('label.CELL_OIC')</th>
                                        <th class="vcenter text-center">@lang('label.CELL_CLK')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($branchList))
                                        @foreach ($branchList as $branchKey => $branch)
                                            <?php
                                            //check and show previous value
                                            $checkDisabled = array_key_exists($branchKey, $disableCell) ? 'disabled' : '';
                                            $title = array_key_exists($branchKey, $disableCell) ? $disableCell[$branchKey] . ' ' . __('label.ASSIGNED_IN_EXECUTOR_TO_CELL') : '';
                                            $checked = '';
                                            $oicDisabled = $clkDisabled = 'disabled';
                                            if (!empty($prevDataList)) {
                                                if (array_key_exists($branchKey, $prevDataList['branch_oic'])) {
                                                    $checked = 'checked';
                                                    $oicDisabled = '';
                                                }

                                                if (array_key_exists($branchKey, $prevDataList['branch_clk'])) {
                                                    $checked = 'checked';
                                                    $clkDisabled = '';
                                                }
                                            }
                                            ?>
                                            <tr>

                                                <td class="vcenter ">
                                                    <div class="md-checkbox has-success tooltips "
                                                        title="{!! $title !!}">
                                                        {!! Form::checkbox('branch_id[' . $branchKey . ']', $branchKey, $checked, [
                                                            'id' => $branchKey,
                                                            'data-id' => $branchKey,
                                                            'class' => 'md-check branch-check',
                                                            $checkDisabled,
                                                        ]) !!}
                                                        <label for="{!! $branchKey !!}">
                                                            <span class="inc"></span>
                                                            <span class="check mark-caheck"></span>
                                                            <span class="box mark-caheck"></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="vcenter text-center">{!! $branch !!}</td>
                                                <td class="vcenter text-center">
                                                    <div class="form-group">
                                                        <div class="col-md-9">
                                                            <select
                                                                class="form-control js-source-states width-100 oic_list oic-clk-{!! $branchKey !!} "
                                                                name="branch_oic_id[{!! $branchKey !!}]"
                                                                id="oic-{!! $branchKey !!}" {{ $oicDisabled }}>
                                                                <?php $i = 0; ?>
                                                                @foreach ($branchOicList as $oicKey => $oicValue)
                                                                    <?php
                                                                    $selectData = !empty($prevDataList['branch_oic'][$branchKey]) ? $prevDataList['branch_oic'][$branchKey] : '0';
                                                                    $optionId = $i == 0 ? '0' : $oicKey;
                                                                    $i++;
                                                                    ?>
                                                                    <option value="{!! $oicKey !!}"
                                                                        id="{!! $branchKey . '-' . $optionId !!}"
                                                                        data-branch-id="{!! $branchKey !!}"
                                                                        data-option-id="{!! $optionId !!}"
                                                                        <?php
                                                                        if ($selectData == $oicKey) {
                                                                            echo 'selected="selected"';
                                                                        } else {
                                                                            echo '';
                                                                        }
                                                                        ?>>{!! $oicValue !!}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="vcenter text-center">
                                                    <div class="form-group">
                                                        <div class="col-md-9 ">
                                                            <select
                                                                class="form-control js-source-states width-100 clk_list oic-clk-{!! $branchKey !!}"
                                                                name="branch_clk_id[{!! $branchKey !!}]"
                                                                id="clk-{!! $branchKey !!}" {{ $clkDisabled }}>
                                                                <?php $j = 0; ?>
                                                                @foreach ($branchClkList as $clkKey => $clkValue)
                                                                    <?php
                                                                    $selectData = !empty($prevDataList['branch_clk'][$branchKey]) ? $prevDataList['branch_clk'][$branchKey] : '0';
                                                                    $optionId = $j == 0 ? '0' : $clkKey;
                                                                    $j++;
                                                                    ?>
                                                                    <option value="{!! $clkKey !!}"
                                                                        id="{!! $branchKey . '-' . $optionId !!}"
                                                                        data-branch-id="{!! $branchKey !!}"
                                                                        data-option-id="{!! $optionId !!}"
                                                                        <?php
                                                                        if ($selectData == $clkKey) {
                                                                            echo 'selected="selected"';
                                                                        } else {
                                                                            echo '';
                                                                        }
                                                                        ?>>{!! $clkValue !!}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-offset-5 col-md-5">
                                        <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                        </button>
                                        <a href="{{ URL::to('executorToBranch') }}"
                                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal start -->
                            <div class="modal fade" id="modelAssingDs" tabindex="-1" role="basic" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div id="showAssingDs">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {

            $('#checkAll').change(function() { //'check all' change
                if (this.checked) {
                    $('.branch-check').prop('checked', $(this).prop(
                    'checked')); //change all 'checkbox' checked status
                    $(".oic_list").prop('disabled', false);
                } else {
                    $(".branch-check").each(function() {
                        this.checked = false;
                    });
                    $(".oic_list").prop('disabled', true);
                }
            });

            $('.branch-check').change(function() {
                var plId = $(this).data('id');
                if (this.checked == false) { //if this item is unchecked
                    $('#checkAll')[0].checked = false; //change 'check all' checked status to false
                    $(".oic-clk-" + plId).prop('disabled', true);
                } else {
                    $(".oic-clk-" + plId).prop('disabled', false);
                }

                //check 'check all' if all checkbox items are checked
                if ($('.branch-check:checked').length == $('.branch-check').length) {
                    $('#checkAll')[0].checked = true; //change 'check all' checked status to true
                }
                $("select.js-source-states").select2({
                    width: '100%'
                });
            });



            var oicselections = [];
            var clkselections = [];
            $('select.oic_list option:selected').each(function() {
                if ($(this).val() != '0') {
                    var optionId = $(this).attr('data-option-id');
                    oicselections.push(optionId);
                }



            });


            $('select.clk_list option:selected').each(function() {
                if ($(this).val() != '0') {
                    var optionId = $(this).attr('data-option-id');
                    clkselections.push(optionId);
                }

            });

            $('select.oic_list option').each(function() {
                $(this).attr('disabled', $.inArray($(this).val(), oicselections) > -1 && !$(this).is(
                    ":selected"));


            });

            $('select.clk_list option').each(function() {
                $(this).attr('disabled', $.inArray($(this).val(), clkselections) > -1 && !$(this).is(
                    ":selected"));

            });

            $(document).on('change', 'select.oic_list', function() {

                var selections = [];
                $('select.oic_list option:selected').each(function() {
                    if ($(this).val() != '0') {
                        var optionId = $(this).attr('data-option-id');
                        selections.push(optionId);
                    }
                });

                $('select.oic_list option').each(function() {
                    $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this)
                        .is(":selected"));
                });
                $("select.js-source-states").select2({
                    width: '100%'
                });
            });
            $(document).on('change', 'select.clk_list', function() {
                var selections = [];
                $('select.clk_list option:selected').each(function() {
                    if ($(this).val() != '0') {
                        var optionId = $(this).attr('data-option-id');
                        selections.push(optionId);
                    }

                    $("select.js-source-states").select2({
                    width: '100%'
                });
                });

                $('select.clk_list option').each(function() {
                    $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this)
                        .is(":selected"));
                });
                $("select.js-source-states").select2({
                    width: '100%'
                });
            });
        });

        $(document).on('click', '.button-submit', function(e) {
            e.preventDefault();
            var formData = new FormData($('#submitForm')[0]);
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {

                    $.ajax({
                        url: "{{ URL::to('executorToBranch/saveExecutor') }}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: formData,

                        success: function(res) {

                            toastr.success(res, '@lang('label.EXECUTOR_HAS_BEEN_ASSIGNED_TO_CELL')', options);
                            var options = {
                                closeButton: true,
                                debug: false,
                                positionClass: "toast-bottom-right",
                                onclick: null
                            };

                            // reload the page
                            setTimeout(function() {
                            location.reload();
                                }, 500);

                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }


                    });
                }

            });

        });
    </script>
@stop
