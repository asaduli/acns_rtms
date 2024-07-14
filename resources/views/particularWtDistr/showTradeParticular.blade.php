@if(empty($msg) && (!$targetArr->isEmpty())) 
<div class="row margin-bottom-10">
    <div class="col-md-12">
        <div class="pull-right">
            <button class="btn green-jungle"  id="removeBtn" type="submit">
                <i class="fa fa-trash"></i>  @lang('label.REMOVE_MARK')
            </button>
        </div>
    </div>
</div>
@endif
@if(!empty($msg)) 
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered table-hover" id="dataTable" width="80%">
            <thead>
                <tr>
                    @if($eventInfo->trade == '1')
                    <th class="vcenter">@lang('label.TRADE')</th>
                    @endif
                    <th class="vcenter">@lang('label.PARTICULAR')</th>
                    <th class="vcenter">@lang('label.MARKS')</th>
                    <th class="vcenter">@lang('label.WT')</th>
                </tr>
            </thead>
            <tbody>
                @if (!$targetArr->isEmpty())
                @foreach($targetArr as $target)
                <tr>
                    @if($eventInfo->trade == '1')
                    <td class="vcenter">{!! $tradeList[$target->trade_id]!!}</td>
                    @endif
                    <td class="vcenter">{!! $target->particular_name!!}</td>
                    <td class="vcenter">
                        <div class="col-md-5">
                            {!! Form::text('mark['.$target->id.']', !empty($target->mark)?$target->mark:null, ['id'=> 'wt-'.$target->id,'class' => 'form-control integer-decimal-only particular-mark',$disabled]) !!} 
                        </div>
                    </td>  
                    <td class="vcenter">
                        <div class="col-md-5">
                            {!! Form::text('weight['.$target->id.']', !empty($target->weight)?$target->weight:$particularWt, ['id'=> 'wt-'.$target->id,'class' => 'form-control integer-decimal-only particular-wt',$disabled]) !!} 
                        </div>
                    </td>  
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" class="vcenter text-right">
                        <div class="bold">@lang('label.PARTICULAR') @lang('label.TOTAL') :</div>
                    </td>  
                    <td class="vcenter text-left">
                        <div class="col-md-5">
                            <input type="hidden" name="particular_total_mks" id="particularTotalMks" value="">
                            <input type="hidden" name="event_mks" id="eventMks" value="{{!empty($tradeEventMksInfo->marks)?$tradeEventMksInfo->marks:''}}">
                            @lang('label.MKS'): <strong><span id="divpartTotalMks"></span></strong>
                        </div>
                    </td>
                    <td class="vcenter text-left">

                        <div class="col-md-5">
                            <input type="hidden" name="particular_total_wt" id="particularTotalWt" value="">
                            <input type="hidden" name="event_wt" id="eventWt" value="{{!empty($eventWtInfo->weight)?$eventWtInfo->weight:''}}">
                            @lang('label.WT'): <strong><span id="divpartTotalWt"></span></strong>
                        </div>
                    </td>  
                </tr>
                @else
                <tr>
                    <td colspan="4" class="vcenter">@lang('label.NO_PARTICULAR_FOUND')</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@if(empty($msg) && (!$targetArr->isEmpty())) 
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">
            <button class="btn btn-circle green button-submit" type="submit">
                <i class="fa fa-check"></i> @lang('label.SUBMIT')
            </button>
            <a href="{!! URL::to('particularWtDistr') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
@endif
<script type="text/javascript">
    var sum = 0;
    $.each($('.particular-wt'), function () {
        sum += +$(this).val();
    });
    $('#particularTotalWt').val(sum.toFixed(2));
    $('#divpartTotalWt').html(sum.toFixed(2));

    $('.particular-wt').keyup(function (e) {
        var sum = 0;
        $.each($('.particular-wt'), function () {
            sum += +$(this).val();
        });
        $('#particularTotalWt').val(sum.toFixed(2));
        $('#divpartTotalWt').html(sum.toFixed(2));
        var eventWt = $('#eventWt').val();
        if (eventWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.PARTICULARS_TOTAL_WT_SHOULD_BE') ?>' + eventWt,
            });
            $(this).val('');
            $('#particularTotalWt').val('');
            $('#divpartTotalWt').html('');
            return false;
        }
    });
    // particular Mks    
    var mksSum = 0;
    $.each($('.particular-mark'), function () {
        mksSum += +$(this).val();
    });
    $('#particularTotalMks').val(mksSum.toFixed(2));
    $('#divpartTotalMks').html(mksSum.toFixed(2));

    $('.particular-mark').keyup(function (e) {
        var mksSum = 0;
        $.each($('.particular-mark'), function () {
            mksSum += +$(this).val();
        });
        $('#particularTotalMks').val(mksSum.toFixed(2));
        $('#divpartTotalMks').html(mksSum.toFixed(2));
        var eventMks = $('#eventMks').val();
        if (eventMks < mksSum) {
            swal({
                title: '',
                text: '<?php echo __('label.PARTICULARS_TOTAL_MKS_SHOULD_BE') ?>' + eventMks,
            });
            $(this).val('');
            $('#particularTotalMks').val('');
            $('#divpartTotalMks').html('');
            return false;
        }

    });
</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>