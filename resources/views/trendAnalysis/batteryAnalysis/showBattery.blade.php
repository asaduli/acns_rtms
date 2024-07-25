<div class="form-group">
    <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY'):</label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('battery_id[]', $batteryList,null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'batteryId', 'multiple' , 'data-width' => '100%']) !!}
        </span><br/>
        <span class="text-danger">{{ $errors->first('battery_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#batteryId').multiselect({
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
