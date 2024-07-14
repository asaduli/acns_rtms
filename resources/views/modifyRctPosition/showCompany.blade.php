<div class="form-group">
	<label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') :</label>
	<div class="col-md-8">
		{!! Form::select('company_id', $companyList, null, ['class' => 'form-control js-source-states', 'id' => 'companyId']) !!}
	</div>
</div>