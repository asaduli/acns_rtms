@if(!empty($moduleInfo->weight))
<div class="row">
    <div class="col-md-12">
        <label class="control-label col-md-4" for="batchId">@lang('label.MODULE') :</label>
        <div class="col-md-4">

            <div class="control-label pull-left"> <strong> {!! $moduleInfo->name !!} <span class="text-danger">(@lang('label.TOTAL_WT') : {!!$moduleInfo->weight !!})</span> </strong></div>
            {!! Form::hidden('module_id', $moduleInfo->id,['id'=>'moduleId']) !!}
            {!! Form::hidden('module_weight', $moduleInfo->weight,['id'=>'moduleWeight']) !!}

        </div>
    </div>
    @if(empty($msg))
    <div class="col-md-10">
        <div class="pull-right">
            <button class="btn green-jungle"  id="removeBtn" type="button">
                <i class="fa fa-trash"></i>  @lang('label.REMOVE_MARK')
            </button>
        </div>
    </div>
    @endif
</div>
@if(!empty($msg))
<div class="alert alert-danger alert-dismissable margin-top-10">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<div class="row"><div class="col-md-12">&nbsp;</div></div>
<div class="row">
    <div class="col-md-offset-2 col-md-8">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center vcenter bg-default" colspan="3">@lang('label.CHARACTER_ASSESSMENT_MKS_LIMIT')</th>
                </tr>
                <tr>
                    <th class="vcenter">@lang('label.CHARACTER_ASSESSMENT_NAME')</th>
                    <th class="vcenter text-center">@lang('label.MARKS')</th>
                    <th class="text-center vcenter">@lang('label.WT')</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($CharacterAssessmentList as $roleId=>$character )


                <tr>

                    <td class="vcenter">{{$character }}<span class="text-danger"> *</span></td>
                    <td class="vcenter">
                        {!! Form::text('mark['.$roleId.']', isset($previousData[$roleId]['mark'])?$previousData[$roleId]['mark']:null, ['id'=> 'mark-'.$roleId, 'class' => 'form-control integer-decimal-only text-right mark',$disabled]) !!}
                    </td>

                    <td class="vcenter">
                        {!! Form::text('weight['.$roleId.']', isset($previousData[$roleId]['weight'])?$previousData[$roleId]['weight']:null, ['id'=> 'wt-'.$roleId, 'class' => 'form-control integer-decimal-only text-right weight',$disabled]) !!}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td  class="vcenter text-right">
                        <div class="bold">@lang('label.CHARACTER_ASSESSMENT') @lang('label.TOTAL_WT') :</div>
                    </td>
                    <td class="vcenter text-left">
                        <div class="col-md-12 text-right">
                            <strong><span id="totalMark">{{ Helper::numberFormat( $previousData->sum('mark')) }}</span></strong>
                        </div>
                    </td>

                    <input type="hidden" name="total_wt" id="total" value="{{ Helper::numberFormatSpecial($previousData->sum('weight'),6) }}"/>
                    <td class="vcenter text-right">
                        <strong><span id="totalWeight">{{ Helper::numberFormatSpecial($previousData->sum('weight'),6) }}</span></strong>
                    </td>
                </tr>
            </tbody>
        </table>
        @if(empty($msg))
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-5">
                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" >
                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                    </button>
                    <a href="{{ URL::to('observationWtDistr') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@else
<div class="alert alert-danger alert-dismissable text-center">
    <p><strong> @lang('label.CHARACTER_ASSMT_WT_NOT_SET')</strong></p>
</div>
@endif
<script type="text/javascript">


$('.mark').keyup(function (e) {
        var sum = 0;
        $('#totalMark').html('');
        $.each($('.mark'), function () {
            sum += +$(this).val();
        
        });
        $('#totalMark').html(sum.toFixed(2));
        
    });


    // show onkeyup total weight
    $('.weight').keyup(function (e) {
        var sum = 0;
        var obsnTotalWt = $('#moduleWeight').val();

        $.each($('.weight'), function () {
            sum += +$(this).val();
        });

        $('#total').val(sum);
        $('#totalWeight').html(sum.toFixed(6));
        if (obsnTotalWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.CHARACTER_ASSMT_TOTAL_WT_SHOULD_BE') ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#totalWeight').html('');
            return false;
        }
    });
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
