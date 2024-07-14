<div class="form-group">
	<label class="control-label col-md-4" for="particularId">@lang('label.PARTICULAR') :<span class="text-danger"> *</span></label>
	<div class="col-md-4">
		{!! Form::select('particular_id', $particularList, null, ['class' => 'form-control js-source-states', 'id' => 'particularId']) !!}
	</div>
</div>
