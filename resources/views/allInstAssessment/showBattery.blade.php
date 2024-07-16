<div class="form-group">
	<label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY') :<span class="text-danger"> *</span></label>
	<div class="col-md-4">
		{!! Form::select('battery_id', $batteryListArr, null, ['class' => 'form-control js-source-states', 'id' => 'batteryId']) !!}
	</div>
</div>
