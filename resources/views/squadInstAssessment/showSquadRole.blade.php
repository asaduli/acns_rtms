<div class="form-group">
	<label class="control-label col-md-4" for="squadRoleId">@lang('label.SQUAD_ROLE') :</label>
	<div class="col-md-4">
		{!! Form::select('pl_role_id', $squadRoleListArr, null, ['class' => 'form-control js-source-states', 'id' => 'squadRoleId']) !!}
	</div>
</div>
