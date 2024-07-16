<div class="form-group">
	<label class="control-label col-md-4" for="squadId">@lang('label.SQUAD') :<span class="text-danger"> *</span></label>
	<div class="col-md-4">
		{!! Form::select('squad_id', $squadListArr, null, ['class' => 'form-control js-source-states', 'id' => 'squadId']) !!}
	</div>
</div>
