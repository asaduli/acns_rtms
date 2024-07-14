<div class="form-group">
	<label class="control-label col-md-4" for="platoonRoleId">@lang('label.PLATOON_ROLE') :</label>
	<div class="col-md-4">
		{!! Form::select('pl_role_id', $platoonRoleListArr, null, ['class' => 'form-control js-source-states', 'id' => 'platoonRoleId']) !!}
	</div>
</div>
