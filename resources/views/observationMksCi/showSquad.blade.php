

<div class="form-group">
	<label class="control-label col-md-4" for="squadId">@lang('label.SQUAD') :</label>
	<div class="col-md-8">
		{!! Form::select('squad_id', $squadList, Request::get('squad_id') ?? null, ['class' => 'form-control js-source-states', 'id' => 'squadId']) !!}
	</div>
</div>



