@if(!empty($moduleInfo->weight))
<div class="row">
    <div class="col-md-12">
        <label class="control-label col-md-4" for="batchId">@lang('label.MODULE') :</label>
        <div class="col-md-4">

            <div class="control-label pull-left"> <strong> {!! $moduleInfo->name !!} <span class="text-danger">(@lang('label.TOTAL_WT') : {!!$moduleInfo->weight !!})</span> </strong></div>
            {!! Form::hidden('module_id', $moduleInfo->id,['id'=>'moduleId']) !!}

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
                    <th class="text-center vcenter">@lang('label.WT')</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($previousData as $character )


                <tr>

                    <td class="vcenter">{{$character->name  }}<span class="text-danger"> *</span></td>

                    <td class="vcenter">
                        {!! Form::text('weight['.$character->id.']', !empty($character->weight)?$character->weight:null, ['id'=> 'wt-'.$character->id, 'class' => 'form-control integer-decimal-only text-right obsn-wt',$disabled]) !!}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td  class="vcenter text-right">
                        <div class="bold">@lang('label.CHARACTER_ASSESSMENT') @lang('label.TOTAL_WT') :</div>
                    </td>
                    <td class="vcenter text-left">
                        <div class="col-md-12 text-right">
                            <input type="hidden" name="character_assessment_total_wt" id="obsnTotalWt" value="{!! $moduleInfo->weight !!}">
                            <input type="hidden" name="total_wt" id="total" value=""/>
                            <strong><span id="divObsnTotalWt"></span></strong>
                        </div>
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
    // show default total weight
    var sum = 0;
    $.each($('.obsn-wt'), function () {
        sum += +$(this).val();
    });
    $('#total').val(sum);
    $('#divObsnTotalWt').html(sum.toFixed(6));

    // show onkeyup total weight
    $('.obsn-wt').keyup(function (e) {
        var sum = 0;
        var obsnTotalWt = $('#obsnTotalWt').val();

        $.each($('.obsn-wt'), function () {
            sum += +$(this).val();
        });

        $('#total').val(sum);
        $('#divObsnTotalWt').html(sum.toFixed(6));
        if (obsnTotalWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.CHARACTER_ASSMT_TOTAL_WT_SHOULD_BE') ?>' + obsnTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#divObsnTotalWt').html('');
            return false;
        }
    });
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
