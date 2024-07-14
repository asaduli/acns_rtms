<div class="form-group">
	<label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :</label>
	<div class="col-md-8">
		{!! Form::select('platoon_id', $platoonLArr, null, ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}
	</div>
</div>


