@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.CHARACTER_ASSESSMENT')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
            {{-- {!! Form::hidden('module_id', $moduleId, ['id' => 'moduleId']) !!} --}}
            {!! Form::hidden('batch_id', $activeBatchInfo->id, ['id' => 'batchId']) !!}
            {{-- {{ Form::hidden('term_id', $activeTermInfo->id, ['id' => 'termId']) }} --}}


            <div class="row margin-bottom-10 col-md-offset-2 ">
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

        

            </div>
            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        @if (Auth::user()->group_id == '6')
                        <label class="control-label col-md-4" for="roleId">@lang('label.ROLE') :<span
                                class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('role_id', $characterAssessmentList, null, [
                            'class' => 'form-control js-source-states',
                            'id' => 'roleId',
                            ]) !!}
                        </div>
                        @elseif(Auth::user()->group_id == '7')
                        {!! Form::hidden('role_id', $subjectInfo->id, ['id' => 'subjectId']) !!}
                        <label class="control-label col-md-4" for="">@lang('label.SUBJECT') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{ $subjectInfo->name }} </strong></div>
                        </div>
                        @endif
                    </div>


                    <!-- if Recruit batch fixed, Term will be fixed.And changed Multiple Recruit batch, term will be changed based on recruit batch-->

                    {{-- get Event List --}}
                    <div id="showBattery"></div>
                    <div id="showSquad"></div>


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

<script  type="text/javascript">

$(function(){

    $(document).on('change','#roleId',function(){
          
        var batchId = $("#batchId").val();
        var characterRoleId = $(this).val();
        if (characterRoleId != '0') {
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('characterAssessmentMarking/getRecruit')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    role_id:characterRoleId,           
                },
                beforeSend: function () {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#showRecruit').html(res.html);

                    } 
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {

                  toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax      
        }


    });
})

</script>

@stop
