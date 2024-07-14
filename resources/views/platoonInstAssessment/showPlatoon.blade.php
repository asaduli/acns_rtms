<div class="form-group">
	<label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :<span class="text-danger"> *</span></label>
	<div class="col-md-4">
		{!! Form::select('platoon_id', $platoonListArr, null, ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}
	</div>
</div>
