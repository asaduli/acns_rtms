@if (!empty($moduleInfo->weight))
    <div class="row">
        <div class="col-md-12">
            <label class="control-label col-md-4" for="batchId">@lang('label.MODULE') :</label>
            <div class="col-md-4">

                <div class="control-label pull-left"> <strong> {!! $moduleInfo->name !!} <span
                            class="text-danger">(@lang('label.TOTAL_WT') : {!! $moduleInfo->weight  !!})</span> </strong></div>
                {!! Form::hidden('module_id', $moduleInfo->id, ['id' => 'moduleId']) !!}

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
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center vcenter bg-default" colspan="4">@lang('label.DONATION_MKS_LIMIT')</th>
                    </tr>
                    <tr>
                        <th class="vcenter">@lang('label.ROLE')</th>
                        <th class="text-center vcenter">@lang('label.TERM_1_WT')</th>
                        <th class="text-center vcenter">@lang('label.TERM_2_WT')</th>
                        <th class="text-center vcenter">@lang('label.TOTAL_TERM_NET_WT')</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="vcenter">@lang('label.BN_COMD')<span class="text-danger"> *</span></td>
                        <td class="vcenter">
                            {!! Form::text('bn_comd_term1_weight', !empty($previousData->bn_comd_term1_weight) ? $previousData->bn_comd_term1_weight : null, [
                                'id' => 'bnComdTerm1Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt bn-comd-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        <td class="vcenter">
                            {!! Form::text('bn_comd_term2_weight', !empty($previousData->bn_comd_term2_weight) ? $previousData->bn_comd_term2_weight : null, [
                                'id' => 'bnComdTerm2Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt bn-comd-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        @php
                            $bnComdTerm1 = !empty($previousData->bn_comd_term1_weight) ? $previousData->bn_comd_term1_weight : 0;
                            $bnComdTerm2 = !empty($previousData->bn_comd_term2_weight) ? $previousData->bn_comd_term2_weight : 0;
                            $bnComdTotal = $bnComdTerm1 + $bnComdTerm2;
                            // if($bnComdtotal==0){
                            //     $bnComdtotal =number_format($bnComdtotal,2);
                            // }

                        @endphp
                        <td class="vcenter text-center">
                            <span id="bnComdTermNetWt">{{ Helper::numberformatSpecial( $bnComdTotal ,6)}}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="vcenter">@lang('label.DY_COMDT')<span class="text-danger"> *</span></td>
                        <td class="vcenter">
                            {!! Form::text('dy_comdt_term1_weight', !empty($previousData->dy_comdt_term1_weight) ? $previousData->dy_comdt_term1_weight : null, [
                                'id' => 'dyComdtTerm1Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt dy-comdt-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        <td class="vcenter">
                            {!! Form::text('dy_comdt_term2_weight', !empty($previousData->dy_comdt_term2_weight) ? $previousData->dy_comdt_term2_weight : null, [
                                'id' => 'dyComdtTerm2Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt dy-comdt-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        @php
                        $dyComdtTerm1 =!empty($previousData->dy_comdt_term1_weight) ? $previousData->dy_comdt_term1_weight : 0;
                        $dyComdtTerm2 =!empty($previousData->dy_comdt_term2_weight) ?  $previousData->dy_comdt_term2_weight : 0;
                        $dyComdtTotal = $dyComdtTerm1 + $dyComdtTerm2;
                        // if($bnComdtotal==0){
                        //     $bnComdtotal =number_format($bnComdtotal,2);
                        // }

                    @endphp
                    <td class="vcenter text-center">
                        <span id="dyComdtTermNetWt">{{ Helper::numberformatSpecial( $dyComdtTotal,6) }}</span>
                    </td>
                    </tr>
                    <tr>
                        <td class="vcenter">@lang('label.COMDT')<span class="text-danger"> *</span></td>
                        <td class="vcenter">
                            {!! Form::text('comdt_term1_weight', !empty($previousData->comdt_term1_weight) ? $previousData->comdt_term1_weight : null, [
                                'id' => 'comdtTerm1Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt comdt-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        <td class="vcenter">
                            {!! Form::text('comdt_term2_weight', !empty($previousData->comdt_term2_weight) ? $previousData->comdt_term2_weight: null, [
                                'id' => 'comdtTerm2Weight',
                                'class' => 'form-control integer-decimal-only text-right obsn-wt comdt-wt',
                                $disabled,
                            ]) !!}
                        </td>
                        @php
                        $comdtTerm1 =!empty($previousData->comdt_term1_weight) ? $previousData->comdt_term1_weight : 0;
                        $comdtTerm2 =!empty($previousData->comdt_term2_weight) ?  $previousData->comdt_term2_weight : 0;
                        $comdtTotal = $comdtTerm1 + $comdtTerm1;
                        // if($bnComdtotal==0){
                        //     $bnComdtotal =number_format($bnComdtotal,2);
                        // }

                    @endphp
                    <td class="vcenter text-center">
                        <span id="comdTermNetWt">{{ Helper::numberformatSpecial ($comdtTotal,6)  }}</span>
                    </td>
                    </tr>
                    <tr>
                        <td class="vcenter text-right">
                            <div class="bold"> @lang('label.TOTAL') :</div>
                        </td>
                        <td class="vcenter text-left">
                            <div class="col-md-12 text-right">
                                <input type="hidden" name="term1_subTotal_wt" id="term1Total" value="" />
                                <strong><span id="term1SubTotalWt"></span></strong>
                            </div>
                        </td>
                        <td class="vcenter text-left">
                            <div class="col-md-12 text-right">
                                <input type="hidden" name="term2_subTotal_wt" id="term2Total" value="" />
                                <strong><span id="term2SubTotalWt"></span></strong>
                            </div>

                        </td>
                        <td colspan="2" class="vcenter text-left">
                            <div class="col-md-12 text-center">
                                <input type="hidden" name="obsn_total_wt" id="obsnTotalWt"
                                    value="{{ $moduleInfo->weight }}">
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
                            <a href="{{ URL::to('observationWtDistr') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-danger alert-dismissable text-center">
        <p><strong> @lang('label.OBSERVATION_WT_NOT_SET')</strong></p>
    </div>
@endif
<script type="text/javascript">

    let term1SubTotal = 0;
    let term2SubTotal = 0;
    let total = 0;

    // show default total term 1 weight, term 2 weight & total weight


   let bnComdTerm1=parseFloat($('#bnComdTerm1Weight').val());
   let bnComdTerm2=parseFloat($('#bnComdTerm2Weight').val());

   bnComdTerm1= !isNaN(bnComdTerm1) ? bnComdTerm1 : 0;
   bnComdTerm2 = !isNaN (bnComdTerm2) ? bnComdTerm2 : 0;

   let dyComdtTerm1=parseFloat($('#dyComdtTerm1Weight').val());
   let dyComdtTerm2=parseFloat($('#dyComdtTerm2Weight').val());

   dyComdtTerm1= !isNaN(dyComdtTerm1) ? dyComdtTerm1 : 0;
   dyComdtTerm2 = !isNaN (dyComdtTerm2) ? dyComdtTerm2 : 0;

   let comdtTerm1=parseFloat($('#comdtTerm1Weight').val());
   let comdtTerm2=parseFloat($('#comdtTerm2Weight').val());

   comdtTerm1= !isNaN(comdtTerm1) ? comdtTerm1 : 0;
   comdtTerm2 = !isNaN (comdtTerm1) ? comdtTerm1 : 0;



   term1SubTotal = bnComdTerm1 + dyComdtTerm1 + comdtTerm1;
   term2SubTotal = bnComdTerm2 + dyComdtTerm2 + comdtTerm2;
   total = term1SubTotal + term2SubTotal;

    $('#term1Total').val(term1SubTotal);
    $('#term1SubTotalWt').html(term1SubTotal.toFixed(6));

    $('#term2Total').val(term2SubTotal);
    $('#term2SubTotalWt').html(term2SubTotal.toFixed(6));


    $('#total').val(total);
    $('#divInstructorTotalWt').html(total.toFixed(6));


    // show onkeyup total weight
    $('.obsn-wt').keyup(function(e) {

        let bnComdTerm1=parseFloat($('#bnComdTerm1Weight').val());
        let bnComdTerm2=parseFloat($('#bnComdTerm2Weight').val());

        bnComdTerm1= !isNaN(bnComdTerm1) ? bnComdTerm1 : 0;
        bnComdTerm2 = !isNaN (bnComdTerm2) ? bnComdTerm2 : 0;


        let dyComdtTerm1=parseFloat($('#dyComdtTerm1Weight').val());
        let dyComdtTerm2=parseFloat($('#dyComdtTerm2Weight').val());

        dyComdtTerm1= !isNaN(dyComdtTerm1) ? dyComdtTerm1 : 0;
        dyComdtTerm2 = !isNaN (dyComdtTerm2) ? dyComdtTerm2 : 0;



        let comdtTerm1=parseFloat($('#comdtTerm1Weight').val());
        let comdtTerm2=parseFloat($('#comdtTerm2Weight').val());

        comdtTerm1= !isNaN(comdtTerm1) ? comdtTerm1 : 0;
        comdtTerm2 = !isNaN (comdtTerm1) ? comdtTerm1 : 0;

        term1SubTotal = bnComdTerm1 + dyComdtTerm1 + comdtTerm1;
        term2SubTotal = bnComdTerm2 + dyComdtTerm2 + comdtTerm2;

        $('#term1Total').val(term1SubTotal);
        $('#term1SubTotalWt').html(term1SubTotal.toFixed(6));

        $('#term2Total').val(term2SubTotal);
        $('#term2SubTotalWt').html(term2SubTotal.toFixed(6));


        var sum = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();

        $.each($('.obsn-wt'), function() {
            sum += +$(this).val();
        });

        $('#total').val(sum);
        $('#divInstructorTotalWt').html(sum.toFixed(6));
        if (obsnTotalWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.OBSERVATION_TOTAL_WT_SHOULD_BE'); ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#term1SubTotalWt').html('');
            $('#term1SubTotalWt').val('');
            $('#term2SubTotalWt').html('');
            $('#term2SubTotalWt').val('');
            $('#total').val('');
            $('#divInstructorTotalWt').html('');

            return false;
        }
    });

     //for showing term net total value
    $('.bn-comd-wt').keyup(function(e){
       var bnComdTermNetTotal = 0 ;
       $.each($('.bn-comd-wt'), function() {
        bnComdTermNetTotal += +$(this).val();
        });

        $("#bnComdTermNetWt").html(bnComdTermNetTotal.toFixed(6));
    });
    $('.dy-comdt-wt').keyup(function(e){
       var dyComdtTermNetTotal = 0 ;
       $.each($('.dy-comdt-wt'), function() {
        dyComdtTermNetTotal += +$(this).val();
        });

        $("#dyComdtTermNetWt").html(dyComdtTermNetTotal.toFixed(6));
    });
    $('.comdt-wt').keyup(function(e){
       var comdtTermNetTotal = 0 ;
       $.each($('.comdt-wt'), function() {
        comdtTermNetTotal += +$(this).val();
        });

        $("#comdtTermNetWt").html(comdtTermNetTotal.toFixed(6));
    });
</script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
