<div class="form-group">
	<label class="control-label col-md-6" for="batteryId">@lang('label.BATTERY') :</label>
	<div class="col-md-6">
		{!! Form::select('battery_id', $batteryList, null, ['class' => 'form-control js-source-states', 'id' => 'batteryId']) !!}
	</div>
</div>
