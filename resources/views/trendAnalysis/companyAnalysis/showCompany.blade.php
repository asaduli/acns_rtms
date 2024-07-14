<div class="form-group">
    <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY'):</label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('company_id[]', $companyList,null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'companyId', 'multiple' , 'data-width' => '100%']) !!}
        </span><br/>
        <span class="text-danger">{{ $errors->first('company_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#companyId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '100%',
            enableCaseInsensitiveFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
                allSelected = true;
            },
            onChange: function () {
                allSelected = false;
            }
        });
    });
</script>