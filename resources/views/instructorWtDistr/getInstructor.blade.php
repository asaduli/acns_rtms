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
                        <th class="text-center vcenter bg-default" colspan="4">@lang('label.INSTRUCTOR_WT_LIMIT')</th>
                    </tr>
                    <tr>

                        <th class="vcenter">@lang('label.INSTRUCTOR_ROLE')</th>
                        <th class="text-center vcenter">@lang('label.TERM_1_WT')</th>
                        <th class="text-center vcenter">@lang('label.TERM_2_WT')</th>
                        <th class="text-center vcenter">@lang('label.TOTAL_TERM_NET_WT')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($previousData as $instructor)
                        <tr>
                            <td class="vcenter">{{ $instructor->name }}<span class="text-danger"> *</span></td>
                            <td class="vcenter">
                                {!! Form::text(
                                    'weight_t1[' . $instructor->id . ']',
                                    !empty($instructor->term1_weight) ? $instructor->term1_weight : null,
                                    [
                                        'id' => 'wt-t1-' . $instructor->id,
                                        'data-instructor-id' => $instructor->id,
                                        'data-term-id' => '1',
                                        'class' => 'form-control integer-decimal-only text-center obsn-wt obsn-t1-wt obsn-wt-1-' . $instructor->id,
                                        $disabled,
                                    ],
                                ) !!}
                            </td>
                            <td class="vcenter ">
                                {!! Form::text(
                                    'weight_t2[' . $instructor->id . ']',
                                    !empty($instructor->term2_weight) ? $instructor->term2_weight : null,
                                    [
                                        'id' => 'wt-t2-' . $instructor->id,
                                        'data-instructor-id' => $instructor->id,
                                        'data-term-id' => '2',
                                        'class' => 'form-control integer-decimal-only text-center obsn-t2-wt obsn-wt obsn-wt-2-' . $instructor->id,
                                        $disabled,
                                    ],
                                ) !!}
                            </td>
                            @php
                                $term1= !empty($instructor->term1_weight) ? $instructor->term1_weight : 0;
                                $term2=   !empty($instructor->term2_weight) ? $instructor->term2_weight : 0;
                                $total = $term1 + $term2;
                            @endphp
                            <td class="vcenter text-center">
                             <span class="term-net-total-{{ $instructor->id }}">{{ Helper::numberformatSpecial($total,6)}}</span>
                            </td>
                        </tr>
                    @endforeach


                    <tr>
                        <td class="vcenter text-right">
                            <div class="bold"> @lang('label.TOTAL') :</div>
                        </td>
                        <td class="vcenter text-left">
                            <div class="col-md-12 text-center">
                                <input type="hidden" name="term1_subTotal_wt" id="term1Total" value="" />
                                <strong><span id="term1SubTotalWt"></span></strong>
                            </div>
                        </td>
                        <td class="vcenter text-left">
                            <div class="col-md-12 text-center">
                                <input type="hidden" name="term2_subTotal_wt" id="term2Total" value="" />
                                <strong><span id="term2SubTotalWt"></span></strong>
                            </div>

                        </td>
                        <td colspan="2" class="vcenter text-left">
                            <div class="col-md-12 text-center">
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
                            <a href="{{ URL::to('instructorWtDistr') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-danger alert-dismissable text-center">
        <p><strong> @lang('label.INSTRUCTOR_WT_NOT_SET')</strong></p>
    </div>
@endif
<script type="text/javascript">
    let term1SubTotal = 0;
    let term2SubTotal = 0;
    let total = 0;

    // show default total weight
    var sum = 0;
    $.each($('.obsn-t1-wt'), function() {
        term1SubTotal += +$(this).val();
    });
    $.each($('.obsn-t2-wt'), function() {
        term2SubTotal += +$(this).val();
    });
    $('#term1Total').val(term1SubTotal);
    $('#term1SubTotalWt').html(term1SubTotal.toFixed(6));

    $('#term2Total').val(term2SubTotal);
    $('#term2SubTotalWt').html(term2SubTotal.toFixed(6));

    total = term1SubTotal + term2SubTotal;
    $('#total').val(total);
    $('#divInstructorTotalWt').html(total.toFixed(6));

    // show onkeyup total weight
    $('.obsn-t1-wt').keyup(function(e) {
        var term1SubTotal = 0;
        var total = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();
        var term2SubTotal = parseFloat($('#term2Total').val());


        $.each($('.obsn-t1-wt'), function() {
            term1SubTotal += +$(this).val();
        });

        $('#term1Total').val(term1SubTotal);
        $('#term1SubTotalWt').html(term1SubTotal.toFixed(6));

        total = term1SubTotal + term2SubTotal;
        $('#total').val(total);
        $('#divInstructorTotalWt').html(total.toFixed(6));

        // console.log(term2SubTotal);

        if (obsnTotalWt < total) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#term1Total').val('');
            $('#term1SubTotalWt').html('');
            $('#total').val('');
            $('#divInstructorTotalWt').html('');
            return false;
        }
    });
    $('.obsn-t2-wt').keyup(function(e) {

        var term2SubTotal = 0;
        var total = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();
        var term1SubTotal = parseFloat($('#term1Total').val());

        $.each($('.obsn-t2-wt'), function() {
            term2SubTotal += +$(this).val();
        });

        $('#term2Total').val(term2SubTotal);
        $('#term2SubTotalWt').html(term2SubTotal.toFixed(6));

        total = term2SubTotal + term1SubTotal;
        $('#total').val(total);
        $('#divInstructorTotalWt').html(total.toFixed(6));
        if (obsnTotalWt < total) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#term2Total').val('');
            $('#term2SubTotalWt').html('');
            $('#total').val('');
            $('#divInstructorTotalWt').html('');
            return false;
        }
    });

    $('.obsn-wt').keyup(function(e) {
        var termNetTotal = 0;
        var termId = $(this).data('term-id');
        var instructorId = $(this).data('instructor-id');
       

        var term1 = $('.obsn-wt-1-' + instructorId).val();
        var term2 = $('.obsn-wt-2-' + instructorId).val();

        if(!term1){
            term1=0;
        }
        if(!term2){
            term2=0;
        }
        termNetTotal = parseFloat(term1) + parseFloat(term2);

        $('.term-net-total-'+ instructorId).html(termNetTotal.toFixed(6));
    });
</script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
