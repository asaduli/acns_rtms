@if(empty($msg)) 
<div class="row">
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
<div class="row"><div class="col-md-12">&nbsp;</div></div>
<div class="row">
    <div class="col-md-12">

        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr>
                    <th class="vcenter">@lang('label.MODULE')</th>
                    <th class="vcenter">@lang('label.CODE')</th>
                    <th class="vcenter">@lang('label.WT')</th>

                </tr>
            </thead>
            <tbody>
                @if (!$targetArr->isEmpty())
                @foreach($targetArr as $target)
                <tr>
                    <td class="vcenter">{!! $target->name!!}</td>
                    <td class="vcenter">{!! $target->code!!}</td>
                    <td class="vcenter">
                        <div class="col-md-5">
                            {!! Form::text('weight['.$target->id.']', !empty($target->weight) ? $target->weight : null, ['id'=> 'wt-'.$target->id,'class' => 'form-control integer-decimal-only module-wt',$disabled]) !!} 
                        </div>
                    </td>  
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" class="vcenter text-right">
                        <div class="bold">@lang('label.MODULE') @lang('label.TOTAL_WT') :</div>
                    </td>  
                    <td class="vcenter text-left">
                        <div class="col-md-5">
                            <input type="hidden" name="batch_total_wt" id="batchTotalWt" value="{{Helper::numberformatSpecial($batchTotalWt->total_wt,6)}}">
                            <input type="hidden" name="total_wt" id="total" value=""/>
                            <strong><span id="divModTotalWt"></span></strong>
                        </div>
                    </td>  
                </tr>
                @else
                <tr>
                    <td colspan="2" class="vcenter">@lang('label.NO_MODULE_FOUND')</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@if(empty($msg)) 
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">

            <button class="btn btn-circle green button-submit" type="submit">
                <i class="fa fa-check"></i> @lang('label.SUBMIT')
            </button>
            <a href="{!! URL::to('moduleWtDistr') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
@endif
<script type="text/javascript">
    var sum = 0;
    var batchTotalWt = $('#batchTotalWt').val();
    $.each($('.module-wt'), function () {
        sum += +$(this).val();
    });
    $('#total').val(sum);
    $('#divModTotalWt').html(sum.toFixed(6));

    $('.module-wt').keyup(function (e) {
        var sum = 0;
        var batchTotalWt = $('#batchTotalWt').val();
        $.each($('.module-wt'), function () {
            sum += +$(this).val();
        });
        $('#total').val(sum);
        $('#divModTotalWt').html(sum.toFixed(6));
        if (batchTotalWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.MODULE_TOTAL_WT_SHOULD_BE') ?>' + batchTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#divModTotalWt').html('');
            return false;
        }

    });</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>