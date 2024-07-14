@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.EVENT_ASSESSMENT')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
            {!! Form::hidden('module_id', $moduleId, ['id' => 'moduleId']) !!}
            {!! Form::hidden('batch_id', $activeBatchInfo->id, ['id' => 'batchId']) !!}
            {{ Form::hidden('term_id', $activeTermInfo->id, ['id' => 'termId']) }}


            <div class="row margin-bottom-10">
                <div class=" col-md-4">
                    <label class=" col-md-6 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                    <div class="col-md-6 ">
                        <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                        </div>
                    </div>
                </div>
                <div class=" col-md-4">
                    <label class="col-md-6 text-right" for="batchId">@lang('label.BATCH') :</label>
                    <div class="col-md-6">
                        <div class="text-left"> <strong> {{ $activeBatchInfo->name }}
                            </strong></div>
                    </div>
                </div>

                <div class=" col-md-4">
                    <label class="col-md-6 text-right" for="batchId">@lang('label.TERM') :</label>
                    <div class="col-md-6">
                        <div class="text-left"> <strong> {{ $activeTermInfo->name }}
                            </strong></div>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        @if (Auth::user()->group_id == '4' || Auth::user()->group_id == '10')
                        <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT') :<span
                                class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('subject_id', $subjectList, null, [
                            'class' => 'form-control js-source-states',
                            'id' => 'subjectId',
                            ]) !!}
                        </div>
                        @elseif(Auth::user()->group_id == '8' || Auth::user()->group_id == '11')
                        {!! Form::hidden('subject_id', $subjectInfo->id, ['id' => 'subjectId']) !!}
                        <label class="control-label col-md-4" for="">@lang('label.SUBJECT') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{ $subjectInfo->name }} </strong></div>
                        </div>
                        @endif
                    </div>


                    <!-- if Recruit batch fixed, Term will be fixed.And changed Multiple Recruit batch, term will be changed based on recruit batch-->

                    {{-- get Event List --}}

                    <div id="showEvent"> </div>
                    <div id="showTrade"></div>
                    <div id="showParticular"></div>
                    <div id="showCompany"></div>
                    <div id="showPlatoon"></div>


                    <!--get module data-->
                    <div id="showRecruit"></div>

                    <div id="setMksModal" class="modal fade bs-modal-lg" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content">
                                <div class="modal-header clone-modal-header">
                                    {{-- <button type="button" class="btn btn-sm   pull-right tooltips"
                                        data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')"><i class="fa fa-close color-blue"></i></button> --}}
                                    <h3 class="modal-title text-center">
                                        @lang('label.EVENT_ASSESSMENT')
                                    </h3>
                                </div>
                                <div class="modal-body">

                                    <div class="row">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 text-right" for="markModal">@lang('label.SET_A_MARK') :<span class="text-danger"> *</span></label>
                                            <div class="col-md-4">
                                                {!! Form::text('mark_modal', null, ['class' => 'form-control integer-decimal-only ', 'id' => 'markModal']) !!}
                                                <span class="text-danger" id="mrkErrorMsg"></span><br/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row margin-top-10">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 text-right" for="chestNo">@lang('label.CHEST_NO'): <span class="text-danger"> *</span></label>
                                            <div class="col-md-8">
                                                <!--<div class="input-icon right">-->
                                                    {{-- <i class="fa fa-warning tooltips" data-original-title="@lang('label.FORMAT_SUPPORT')"></i> --}}
                                                {!! Form::text('chest_no', Request::get('recruit_no'), ['class' =>'form-control','placeholder'=>'Enter Chest No','autocomplete'=>'off','id' => 'chestNo']) !!}

                                                <!--FOR VALIDATION-->
                                                {{-- @if(Request::get('recruit_no'))
                                                {!! Form::hidden('recruit_No',1, ['id'=>'recruitNoCheck']) !!}
                                                @else
                                                {!! Form::hidden('recruit_No',null, ['id'=>'recruitNoCheck']) !!}
                                                @endif --}}
                                                <span class="text-danger" id="chestErrorMsg"></span><br/>
                                                <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span>
                                                <!--END OF VALIDATION-->
                                                <!--</div>-->
                                            </div>
                                        </div >
                                    </div>

                                    <div class=" col-md-offset-2 text-center col-md-8 margin-top-20">
                                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20" id="setMarkBtn">
                                             @lang('label.SET_MKS')
                                        </button>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn bg-red-thunderbird bg-font-red-thunderbird tooltips"
                                        title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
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

           var  subjectId =$("#subjectId").val();

            if(subjectId){

                    var batchId = $("#batchId").val();
                
                    var termId = $("#termId").val();
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };

                    $.ajax({
                        url: "{{ URL::to('assessment/getEvent') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            subject_id: subjectId,
                            term_id: termId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.eventView != '') {
                                $('#showEvent').html(res.eventView);
                                $('.js-source-states').select2();
                            } else {
                                $('#showEvent').html('');
                            }
                            if (res.moduleId != '') {
                                $("#moduleId").val(res.moduleId);
                            } else {
                                $("#moduleId").val('');
                            }
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax

            }

            $(document).on("change", "#subjectId", function() {
                $('#showEvent').html('');
                $('#showParticular').html('');
                $('#showPlatoon').html('');
                $('#showRecruit').html('');

                var batchId = $("#batchId").val();
                var subjectId = $("#subjectId").val();
                var termId = $("#termId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('assessment/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        subject_id: subjectId,
                        term_id: termId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.eventView != '') {
                            $('#showEvent').html(res.eventView);
                            $('.js-source-states').select2();
                        } else {
                            $('#showEvent').html('');
                        }
                        if (res.moduleId != '') {
                            $("#moduleId").val(res.moduleId);
                        } else {
                            $("#moduleId").val('');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#eventId", function() {
                $('#showParticular').html('');
                $('#showPlatoon').html('');
                $('#showRecruit').html('');
                var subjecId = $("#subjectId").val();
                var moduleId = $("#moduleId").val();
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var eventId = $(this).val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('assessment/getData') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        module_id: moduleId,
                        subject_id: subjecId,
                        batch_id: batchId,
                        term_id: termId,
                        event_id: eventId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.viewParticular != '') {
                            $('#showParticular').html(res.viewParticular);
                            $('.js-source-states').select2();
                        } else {
                            // $('#showEvent').html('');
                            if (res.viewRecruit != '') {
                                $('#showRecruit').html(res.viewRecruit);

                                $('.js-source-states').select2();
                            } else {
                                $('#showRecruit').html('');
                            }
                            if (res.viewPlatoon != '') {
                                $('#showPlatoon').html(res.viewPlatoon);
                                $('.js-source-states').select2();
                            } else {
                                $('#showPlatoon').html('');
                            }
                           if(res.viewCompany!= ''){
                               $('#showCompany').html(res.viewCompany);
                                $('.js-source-states').select2();
                           }else{
                            $('#showCompany').html('');
                           }
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                            options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on('change','#companyId',function(){
                $('#platoonId').html('<option value="0">@lang("label.ALL_PLATOON")</option>');
            })

            $(document).on("change", "#particularId, #platoonId, #companyId", function() {
                // $('#showPlatoon').html('');
                $('#showRecruit').html('');
                var batchId = $("#batchId").val();
                var moduleId = $("#moduleId").val();
                var subjectId = $("#subjectId").val();
                var termId = $("#termId").val();
                var eventId = $("#eventId").val();
                var particularId = $('#particularId').val();
                var companyId = $('#companyId').val();
                var platoonId = $('#platoonId').val();
                var tradeId = $('#tradeId').val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                if (particularId != '0') {
                    $.ajax({
                        url: "{{ URL::to('assessment/getRecruit') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            module_id: moduleId,
                            subject_id: subjectId,
                            term_id: termId,
                            event_id: eventId,
                            particular_id: particularId,
                            company_id:companyId,
                            platoon_id: platoonId,
                            trade_id: tradeId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.viewRecruit != '') {
                                $('#showRecruit').html(res.viewRecruit);

                            } else {
                                // $('#showRecruit').html('');
                            }

                            if (res.viewPlatoon != '') {

                                $('#showPlatoon').html(res.viewPlatoon);

                                $('.js-source-states').select2();
                            }
                            if (res.viewCompany != '') {

                                $('#showCompany').html(res.viewCompany);

                                $('.js-source-states').select2();
                                }

                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                options);
                            App.unblockUI();
                        }
                    }); //ajax
                }
            });

            $(document).on("click","#setMarkBtn",function(){
            

                //get mark value from modal
                var mark = $("#markModal").val();

                //get chest no string from modal input field
                var chestNo = $("#chestNo").val();


                //check wather input field are empty !
               if(chestNo=="" || mark =="" ){
                
                //showing validation msg in chest no input feild
                if(chestNo == ""){
                    $("#chestErrorMsg").text("Chest no feild is required");
                }

                //showing validation msg in mark_modal input feild
               if (mark==""){
                    $("#mrkErrorMsg").text("Set Mks feild is required");
                }

               }else{

                //remove validation msg text
                $("#chestErrorMsg").text("");
                $("#mrkErrorMsg").text("");

               
                //covert array from chest no input stirng.
                var chestNoArray =  chestNo.split(",");

                let chestNoIntArr =[];

                //remove while space from array & convert string into number
                chestNoArray.forEach((element,index) => {

                    if(isNaN(Number(element))){  
                        $("#chestErrorMsg").text("Supported Format not matched");
                        $("#chestNo").val("");             
                    }
                    else{
                        chestNoIntArr.push(Number(element.trim()));
                   }     
                  
                });
              if(chestNoArray.length == chestNoIntArr.length){
              
                var batchId = $("#batchId").val();

                $.ajax({
                    url: "{{ URL::to('assessment/getRectId') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    
                        chest_arr: chestNoIntArr,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res != '') {

                       let rectIdArr = Object.values(res);
                           
                            rectIdArr.forEach(recruitId=>{

                                $('#mark-' + recruitId).val(mark);
                                $('#mark-' + recruitId).css({ "border-color": "#21b581"  });
                                $('#mark-' + recruitId).trigger("blur");
                             
                            });
                         
                        } else {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error')
                
                        }


                         
                         $('#setMksModal').modal('toggle');
                         $("#markModal").val("");  
                         $("#chestNo").val(""); 
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
             
               
                  
              }
            
               
               }
              
              
                  
            });

            $(document).on("blur", ".mark", function() {

                var particularId = $('#particularId').val();
                var recruitId = $(this).data('id');
                var mark = $('#mark-' + recruitId).val();
                var remarksId = $('#remarksId-' + recruitId).val();
                var weight6Val = $('#weight_6-' + recruitId).val();

                // get event / particular mark
                var eventPartMark = parseFloat($('#eventPartMark').val());
                // get event / particular wt
                var eventPartWt = parseFloat($('#eventPartWt').val());

                if (mark > eventPartMark) {
                    swal('@lang('label.PUT_A_VALUE_UP_TO'))' + ' ' + eventPartMark);
                    $('#mark-' + recruitId).val('');
                    $('#weight6-' + recruitId).val('');
                    $('#weight_2-' + recruitId).val('');
                    return false;
                } else if (mark == "" && weight6Val == "") {
                    return false;
                } else if (mark == "" && weight6Val != "") {
                    $('#weight_2-' + recruitId).val('');
                    $('#weight_6-' + recruitId).val('');
                    return false;
                }
                //var weight = (eventPartWt * mark) / eventPartMark;

                //Convert Weight through AJAX/PHP
                //var weight = getWeight(recruitId, eventPartWt, mark, eventPartMark);
                //alert(weight);

                $.ajax({
                    url: "{{ URL::to('assessment/convertWtUI') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        achievedMarks: mark,
                        eventPartWt: eventPartWt,
                        eventPartMark: eventPartMark,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {


                        $('#weight_2-' + recruitId).val(res.realWeight2);

                        //weight_6 means 6 decimal number
                        $('#weight_6-' + recruitId).val(res.realWeight6);


                        // show mark wise remarks
                        // var remarks = $('#remarksId-' + recruitId).val();
                        if (mark == '') {
                            // $('#mark-' + recruitId).val('');
                            $('#weight-' + recruitId).val('');
                        }
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                options);
                        }

                        App.unblockUI();
                    }
                }); //ajax
                App.unblockUI();
            });

            $(document).on('click', '#saveAsDraft, #submitBtn', function() {
                var saveAsDraftId = $('#saveAsDraft').val();
                var submitId = $('#submitBtn').val();

                // recall recruit after assign mark
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var subjectId = $('#subjectId').val();
                var moduleId = $('#moduleId').val();
                var eventId = $("#eventId").val();
                var particularId = $('#particularId').val();
                var platoonId = $('#platoonId').val();
                var tradeId = $('#tradeId').val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                var resultFormData = new FormData($('#submitForm')[0]);
                if (this.id == 'saveAsDraft') {
                    resultFormData.append('save_as_draft', saveAsDraftId);
                } else if (this.id == 'submitBtn') {
                    resultFormData.append('submit_to_oic', submitId);
                }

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
                            url: "{{ URL::to('assessment/markSave') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: resultFormData,
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                if (res.save_as_draft == 1) {
                                    toastr.success(res,'@lang('label.MARK_HAS_BEEN_SAVED_AS_DRAFT')',
                                        options);
                                } else {
                                    toastr.success(res, res.message, options);
                                }

                                if (particularId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                            batch_id: batchId,
                                            term_id: termId,
                                            module_id: moduleId,
                                            subject_id: subjectId,
                                            event_id: eventId,
                                            particular_id: particularId,
                                            platoon_id: platoonId,
                                            trade_id: tradeId,
                                        },
                                        beforeSend: function() {
                                            App.blockUI({
                                                boxed: true
                                            });
                                        },
                                        success: function(res) {
                                            if (res.viewRecruit != '') {
                                                $('#showRecruit').html(res
                                                    .viewRecruit);
                                            } else {
                                                $('#showRecruit').html('');
                                            }
                                            App.unblockUI();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                            thrownError) {
                                            toastr.error(
                                                '@lang('label.SOMETHING_WENT_WRONG')',
                                                'Error', options);
                                            App.unblockUI();
                                        }
                                    }); //ajax
                                }
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    var i = 0;
                                    var firstId = 0
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value + '</li>';

                                        var keyArr = key.split('.');
                                        var columnType = keyArr[0];
                                        var recruitId = keyArr[1];

                                        firstId = (i == 0) ? recruitId :
                                            firstId;

                                        if (columnType == 'mark') {
                                            $('#mark-' + recruitId).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }
                                        if (columnType == 'remarks_id') {
                                            $('#remarksId-' + recruitId).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }

                                        i++;
                                    });
                                    $('#mark-' + firstId).focus();

                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else {
                                    if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message,
                                            options);
                                    }
                                }
                                App.unblockUI();
                            }

                        });
                    };
                });
            });

            $(document).on('click', '#removeAllMark', function() {
                // recall recruit after assign mark
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var subjectId = $('#subjectId').val();
                var moduleId = $('#moduleId').val();
                var eventId = $("#eventId").val();
                var particularId = $('#particularId').val();
                var platoonId = $('#platoonId').val();
                var tradeId = $('#tradeId').val();


                if (typeof particularId === "undefined") {
                    var particularId = '';
                }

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
                    confirmButtonText: 'Yes, Remove All Marks',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('assessment/removeAllMarks') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            //                        cache: false,
                            //                        contentType: false,
                            //                        processData: false,
                            data: {
                                batch_id: batchId,
                                term_id: termId,
                                module_id: moduleId,
                                subject_id: subjectId,
                                event_id: eventId,
                                particular_id: particularId,
                                platoon_id: platoonId,
                                trade_id: tradeId,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success(res,'@lang('label.MARK_HAS_BEEN_REMOVED')',options);
                                App.unblockUI();

                                if (particularId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                            batch_id: batchId,
                                            term_id: termId,
                                            module_id: moduleId,
                                            subject_id: subjectId,
                                            event_id: eventId,
                                            particular_id: particularId,
                                            platoon_id: platoonId,
                                            trade_id: tradeId,
                                        },
                                        beforeSend: function() {
                                            App.blockUI({
                                                boxed: true
                                            });
                                        },
                                        success: function(res) {
                                            if (res.viewRecruit != '') {
                                                $('#showRecruit').html(res
                                                    .viewRecruit);
                                            } else {
                                                $('#showRecruit').html('');
                                            }
                                            App.unblockUI();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                            thrownError) {
                                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                            App.unblockUI();
                                        }
                                    }); //ajax
                                }
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')','Error', options);
                                }
                                App.unblockUI();
                            }

                        });
                    };
                });
            });

            $(document).on('click', '#unlockReqBtn', function() {

                var eventPartId = $('#eventPartId').val();
                var particularId = $('#particularId').val();
                var status = $('#status').val();
                var unlockMessage = $('#unlockMessage').val();

                // close modal
                $('#unlockForMark-' + eventPartId).modal('toggle');

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                    title: 'Are you sure, you want to unlock request?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('assessment/unlockRequest') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                event_particular_lock_id: eventPartId,
                                particular_id: particularId,
                                status: status,
                                unlock_message: unlockMessage,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {

                                toastr.success(res, res.message, options);

                                // recall recruit after assign mark
                                var batchId = $("#batchId").val();
                                var termId = $("#termId").val();

                                var subjectId = $('#subjectId').val();
                                var moduleId = $('#moduleId').val();
                                var eventId = $("#eventId").val();
                                var particularId = $('#particularId').val();
                                var platoonId = $('#platoonId').val();

                                if (particularId != '0' && platoonId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                            batch_id: batchId,
                                            term_id: termId,
                                            module_id: moduleId,
                                            subject_id: subjectId,
                                            event_id: eventId,
                                            particular_id: particularId,
                                            platoon_id: platoonId,
                                        },
                                        beforeSend: function() {
                                            App.blockUI({
                                                boxed: true
                                            });
                                        },
                                        success: function(res) {
                                            if (res.viewRecruit != '') {
                                                $('#showRecruit').html(res
                                                    .viewRecruit);
                                            } else {
                                                $('#showRecruit').html('');
                                            }

                                            App.unblockUI();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                            thrownError) {
                                            toastr.error( '@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                            App.unblockUI();
                                        }
                                    }); //ajax
                                }
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else {
                                    toastr.error( '@lang('label.SOMETHING_WENT_WRONG')','Error', options);
                                }

                                App.unblockUI();
                            }
                        }); //ajax
                    };
                });
            });


        });
</script>

@stop
