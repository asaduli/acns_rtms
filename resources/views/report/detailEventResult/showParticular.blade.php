 <label class="control-label col-md-4" for="particularId">@lang('label.PARTICULAR'):</label>
<div class="col-md-8">
    {!! Form::select('particular_id', $particularList, Request::get('particular_id'), ['class' =>'form-control js-source-states', 'id' => 'particularId']) !!}
</div>	
