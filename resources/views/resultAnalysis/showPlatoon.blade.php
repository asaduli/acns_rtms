<div class="form-group">
    <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON'):</label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('platoon_id[]', $platoonList,null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'platoonId', 'multiple' , 'data-width' => '100%']) !!}
        </span><br/>
        <span class="text-danger">{{ $errors->first('platoon_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#platoonId').multiselect({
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