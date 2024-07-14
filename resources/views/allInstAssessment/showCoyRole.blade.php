<div class="form-group">
	<label class="control-label col-md-4" for="coyRoleId">@lang('label.COY_ROLE') :</label>
	<div class="col-md-4">
		{!! Form::select('coy_role_id', $coyRoleListArr, null, ['class' => 'form-control js-source-states', 'id' => 'coyRoleId']) !!}
	</div>
</div>
