<div class="form-group">
	<label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') :<span class="text-danger"> *</span></label>
	<div class="col-md-4">
		{!! Form::select('company_id', $companyListArr, null, ['class' => 'form-control js-source-states', 'id' => 'companyId']) !!}
	</div>
</div>
