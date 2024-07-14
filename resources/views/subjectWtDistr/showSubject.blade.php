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
                    <th class="vcenter">@lang('label.SUBJECT')</th>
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
                            {!! Form::text('weight['.$target->id.']', !empty($target->weight) ?$target->weight : null, ['id'=> 'wt-'.$target->id,'class' => 'form-control integer-decimal-only subject-wt',$disabled]) !!} 
                        </div>
                    </td>  
                </tr>
                @endforeach
                <tr>
                    <td colspan="2" class="vcenter text-right">
                        <div class="bold">@lang('label.SUBJECT') @lang('label.TOTAL_WT') :</div>
                    </td>  
                    <td class="vcenter text-left">
                        <div class="col-md-5">
                            <input type="hidden" name="module_total_wt" id="moduleTotalWt" value="{{Helper::numberformatSpecial($moduleWt->weight,6)}}">
                            <input type="hidden" name="total_wt" id="total" value=""/>
                            <strong><span id="divSubTotalWt"></span></strong>
                        </div>
                    </td>  
                </tr>
                @else
                <tr>
                    <td colspan="3" class="vcenter">@lang('label.NO_SUBJECT_FOUND')</td>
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
            <a href="{!! URL::to('subjectWtDistr') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
@endif
<script type="text/javascript">
    var sum = 0;
    $.each($('.subject-wt'), function () {
        sum += +$(this).val();
    });
    $('#total').val(sum);
    $('#divSubTotalWt').html(sum.toFixed(6));

    $('.subject-wt').keyup(function (e) {
        var sum = 0;
        var moduleTotalWt = $('#moduleTotalWt').val();
        $.each($('.subject-wt'), function () {
            sum += +$(this).val();
        });
        $('#total').val(sum);
        $('#divSubTotalWt').html(sum.toFixed(6));
        if (moduleTotalWt < sum) {
            swal({
                title: '',
                text: '<?php echo __('label.SUBJECT_TOTAL_WT_SHOULD_BE') ?>' + moduleTotalWt,
            });
            $(this).val('');
            $('#total').val('');
            $('#divSubTotalWt').html('');
            return false;
        }

    });</script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>