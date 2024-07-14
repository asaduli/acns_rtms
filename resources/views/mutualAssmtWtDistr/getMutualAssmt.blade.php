@if (!empty($characterAssmtInfo->weight))
    <div class="row">
        <div class="col-md-12">
            <label class="control-label col-md-4" for="batchId">@lang('label.MODULE') :</label>
            <div class="col-md-4">

                <div class="control-label pull-left"> <strong> {!! $moduleInfo->name !!} </strong></div>
                {!! Form::hidden('module_id', $moduleInfo->id, ['id' => 'moduleId']) !!}

            </div>
        </div>
        <div class="col-md-12">
            <label class="control-label col-md-4" for="batchId">@lang('label.CHARACTER_ASSESSMENT') :</label>
            <div class="col-md-4">

                {!! Form::hidden('character_assessment_id', $characterAssmtInfo->id, ['id' => 'characterAssmtId']) !!}
                <div class="control-label pull-left"> <strong> {!! $characterAssmtInfo->name !!} <span
                            class="text-danger">(@lang('label.TOTAL_WT') : {!! $characterAssmtInfo->weight !!})</span> </strong></div>

            </div>
        </div>
        @if (empty($msg))
            <div class="col-md-10">
                <div class="pull-right">
                    <button class="btn green-jungle" id="removeBtn" type="button">
                        <i class="fa fa-trash"></i> @lang('label.REMOVE_MARK')
                    </button>
                </div>
            </div>
        @endif
    </div>
    @if (!empty($msg))
        <div class="alert alert-danger alert-dismissable margin-top-10">
            <p><i class="fa fa-bell-o fa-fw"></i>{!! $msg !!}</p>
        </div>
    @endif
    <div class="row">
        <div class="col-md-12">&nbsp;</div>
    </div>
    <div class="row">
        <div class="col-md-offset-2 col-md-8">
            <table class="table table-bordered table-hover" id="instructorWt">
                <thead>
                    <tr>
                        <th class="text-center vcenter bg-default" colspan="4">@lang('label.MUTUAL_ASSMT_WT_LIMIT')</th>
                    </tr>
                    <tr>
                        <th class="text-center vcenter">@lang('label.TERM_1_WT')</th>
                        <th class="text-center vcenter">@lang('label.TERM_2_WT')</th>
                        <th class="text-center vcenter">@lang('label.TOTAL_WT')</th>
                    </tr>
                </thead>
                <tbody>

                        <tr>

                            <td class="vcenter">
                                {!! Form::text( 'weight_t1',!empty($previousData->term1_weight) ? $previousData->term1_weight : null,
                                    [ 'id' => 'wt_t1','class' => 'form-control integer-decimal-only text-right obsn-t1-wt',$disabled,],
                                ) !!}
                            </td>
                            <td class="vcenter">
                                {!! Form::text('weight_t2',!empty($previousData->term2_weight) ? $previousData->term2_weight : null,
                                    ['id' => 'wt_t2','class' => 'form-control integer-decimal-only text-right obsn-t2-wt',$disabled,],
                                ) !!}
                            </td>
                            <td class="vcenter text-left">
                                <div class="col-md-12 text-right">
                                    <input type="hidden" name="obsn_total_wt" id="obsnTotalWt"
                                        value="{!! $characterAssmtInfo->weight !!}">
                                    <input type="hidden" name="total_wt" id="total" value="" />
                                    <strong><span id="divInstructorTotalWt"></span></strong>
                                </div>
                            </td>
                        </tr>
                </tbody>
            </table>
            @if (empty($msg))
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-5">
                            <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                                <i class="fa fa-check"></i> @lang('label.SUBMIT')
                            </button>
                            <a href="{{ URL::to('mutualAssmtWtDistr') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-danger alert-dismissable text-center">
        <p><strong> @lang('label.MUTUAL_ASSMT_WT_NOT_SET')</strong></p>
    </div>
@endif
<script type="text/javascript">


    let total = 0;

    let term1Wt= parseFloat($("#wt_t1").val());
    let term2Wt=parseFloat($("#wt_t2").val());



    term1Wt= !isNaN(term1Wt) ? term1Wt : 0;
    term2Wt = !isNaN (term2Wt) ? term2Wt : 0;


    // });
    // show default total weight
    // var sum = 0;
    // $.each($('.wt_t1'), function() {
    //     term1Wt = $(this).val();
    // });
    // $.each($('.obsn-t2-wt'), function() {
    //     term2Wt += +$(this).val();
    // });
    total=term1Wt+term2Wt;
    $('#total').val(total);
    $('#divInstructorTotalWt').html(total.toFixed(6));

    // show onkeyup total weight
    $('#wt_t1').keyup(function(e) {
        var total = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();

        var term1Wt=parseFloat($(this).val());
        var term2Wt=parseFloat($("#wt_t2").val());
        term2Wt = !isNaN (term2Wt) ? term2Wt : 0;
        term1Wt = !isNaN (term1Wt) ? term1Wt : 0;

        total = term1Wt + term2Wt;
        $('#total').val(total);
        $('#divInstructorTotalWt').html(total.toFixed(6));


        if (obsnTotalWt < total) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#divInstructorTotalWt').html('');
            return false;
        }
    });
    $('#wt_t2').keyup(function(e) {

        var total = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();

        var term2Wt=parseFloat($(this).val());
        var term1Wt=parseFloat($("#wt_t1").val());
        term1Wt = !isNaN (term1Wt) ? term1Wt : 0;
        term2Wt = !isNaN (term2Wt) ? term2Wt : 0;


        total = term1Wt + term2Wt;
        $('#total').val(total);
        $('#divInstructorTotalWt').html(total.toFixed(6));
        if (obsnTotalWt < total) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#divInstructorTotalWt').html('');
            return false;
        }
    });
</script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
