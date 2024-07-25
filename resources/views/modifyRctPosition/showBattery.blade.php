<div class="form-group">
	<label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY') :</label>
	<div class="col-md-8">
		{!! Form::select('battery_id', $batteryList, null, ['class' => 'form-control js-source-states', 'id' => 'batteryId']) !!}
	</div>
</div>
