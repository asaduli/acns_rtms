@if(!empty($msg)) 
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<div class="form-group">
    <label class="control-label col-md-4" for="noOfPaticular">@lang('label.NO_OF_PARTICULAR') :<span class="text-danger"> *</span></label>
    <div class="col-md-4">
        {!! Form::text('no_of_particular', $noOfParticularInfo->no_of_particular, ['id'=> 'noOfPaticular', 'class' => 'form-control', 'autocomplete' => 'off']) !!} 
        <span class="text-danger" data-minimum-parti="{{ $minimum }}">@lang('label.MINIMUM_NO_OF_PARTICULAR') : {{ $minimum }}</span>
         {!! Form::hidden('min_no_of_part',$minimum) !!}
    </div>
</div>
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">
            <button class="btn btn-circle green button-submit" type="submit">
                <i class="fa fa-check"></i> @lang('label.UPDATE')
            </button>
            <a href="{!! URL::to('revisedNoOfParticular') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i> @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {
        //
    });
</script>