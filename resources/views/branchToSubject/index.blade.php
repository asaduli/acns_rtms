@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.BRANCH_TO_SUBJECT')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            {{csrf_field()}}
            {!! Form::hidden('batch_id', $activeBatchInfo->id) !!}
            <div class="row margin-bottom-10">
                <div class=" col-md-6">
                    <label class=" col-md-8 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                    <div class="col-md-2 ">
                        <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                        </div>
                    </div>
                </div>
                <div class=" col-md-6">
                    <label class="col-md-2 text-right" for="batchId">@lang('label.BATCH') :</label>
                    <div class="col-md-8">
                        <div class="text-left" id="batchId"> <strong> {{ $activeBatchInfo->name }}
                            </strong></div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12">



                    {{-- <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div> --}}

                    {{-- <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.TERM') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('term_id', $termList, null, ['class' => 'form-control js-source-states', 'id' => 'termId']) !!}
                        </div>
                    </div> --}}

                    <!--get module data-->
                    <div id="showBranchToSubject">
                        <table class="table table-bordered table-hover table-responsive" >
                            <thead>
                                <tr>
                                    <th>
                                        <div class="md-checkbox has-success">
                                            {!! Form::checkbox('check_all',1,false, ['id' => 'checkAll', 'class'=> 'md-check checkbox-modifier']) !!}
                                            <label for="checkAll">
                                                <span class="inc"></span>
                                                <span class="check mark-caheck"></span>
                                                <span class="box mark-caheck"></span>
                                            </label>
                                        </div>
                                    </th>
                                    <th class="center text-center ">@lang('label.BRANCH')</th>
                                    <th class="center text-center ">@lang('label.SUBJECT')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($branchListArr))
                                @foreach($branchListArr as $branchKey => $branch)
                                <?php
                                //check and show previous value
                                $checkDisabled = array_key_exists($branchKey, $disableCell) ? 'disabled' : '';
                                $title = array_key_exists($branchKey, $disableCell) ? $disableCell[$branchKey] . ' ' . __('label.ASSIGNED_IN_RECRUIT_TO_SQUAD') : '';
                                $checked = '';
                                $disabled = 'disabled';
                                if (!empty($prevDataList)) {
                                    if (array_key_exists($branchKey, $prevDataList)) {
                                        $checked = 'checked';
                                        $disabled = '';
                                    }
                                }
                                ?>
                                <tr>

                                    <td class="vcenter">
                                        <div class="md-checkbox has-success tooltips " title="{!!$title!!}">
                                            {!! Form::checkbox('branch_id['.$branchKey.']', $branchKey, $checked, ['id' => $branchKey, 'data-id'=>$branchKey,'class'=> 'md-check branch-check',$checkDisabled]) !!}
                                            <label for="{!! $branchKey !!}">
                                                <span class="inc"></span>
                                                <span class="check mark-caheck" ></span>
                                                <span class="box mark-caheck"></span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="vcenter text-center">{!! $branch!!}</td>
                                    <td class="vcenter text-center">
                                        <div class="form-group">
                                            <div class="col-md-9">
                                                <select class="form-control js-source-states sub-list" name="branch_subject_id[{!! $branchKey!!}]" id="branch-{!! $branchKey !!}" {{$disabled  }}>
                                                    <?php $i = 0; ?>
                                                    @foreach($subjectListArr as $subKey => $subValue)
                                                    <?php
                                                   $selectData = !empty($prevDataList[$branchKey ]) ? $prevDataList[$branchKey] : '0';
                                                    $optionId = ($i == 0) ? '0' : $subKey;
                                                    $i++;
                                                    ?>
                                                    <option value="{!! $subKey !!}" id="{!! $branchKey.'-'.$optionId !!}"
                                                            data-branch-id="{!! $branchKey !!}" data-option-id="{!! $optionId !!}"
                                                            <?php
                                                            if ($selectData == $subKey) {
                                                                echo 'selected="selected"';
                                                            } else {
                                                                echo '';
                                                            }
                                                            ?>>{!! $subValue !!}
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
                                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" >
                                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                    </button>
                                    <a href="{{ URL::to('branchToSubject') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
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
    $(function () {
        $('#checkAll').change(function () {  //'check all' change
            if (this.checked) {
                $('.branch-check').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
                $(".sub-list").prop('disabled', false);
            } else {
                $(".branch-check").each(function () {
                    this.checked = false;
                });
                $(".sub-list").prop('disabled', true);
            }

        });

        $('.branch-check').change(function () {
            if (this.checked == false) { //if this item is unchecked
                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
                var branchId = $(this).data('id');
                $("#branch-" + branchId).prop('disabled', true);
            } else {
                var branchId = $(this).data('id');
                $("#branch-" + branchId).prop('disabled', false);
            }

            //check 'check all' if all checkbox items are checked
            if ($('.branch-check:checked').length == $('.branch-check').length) {
                $('#checkAll')[0].checked = true; //change 'check all' checked status to true
            }

        });
        var selections = [];
        $('select.sub-list option:selected').each(function () {
            if ($(this).val() != '0') {
                var optionId = $(this).attr('data-option-id');
                selections.push(optionId);
            }
        });

        $('select.sub-list option').each(function () {
            $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this).is(":selected"));
        });

        $(document).on('change', 'select.sub-list', function () {
            var selections = [];
            $('select.sub-list option:selected').each(function () {
                if ($(this).val() != '0') {
                    var optionId = $(this).attr('data-option-id');
                    selections.push(optionId);
                }
            });

            $('select.sub-list option').each(function () {
                $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this).is(":selected"));
            });
            $("select.js-source-states").select2({width:'100%'});
        });
    });

        $(document).on('click', '.button-submit', function (e) {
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
            }, function (isConfirm) {
                if (isConfirm) {

                    $.ajax({
                        url: "{{URL::to('branchToSubject/saveSubject')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data:formData,

                        success: function (res) {
                            toastr.success(res, '@lang("label.SUBJECT_HAS_BEEN_ASSIGNED_TO_CELL")', options);
                            // var batchId = $("#batchId").val();
                            // var termId = $("#termId").val();
                            // if (termId == '0') {
                            //     $('#showSquad').html('');
                            //     return false;
                            // }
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
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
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
