<div class="form-group">
    <label class="control-label col-md-4" for="squadId">@lang('label.SQUAD'):</label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('squad_id[]', $squadList,null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'squadId', 'multiple' , 'data-width' => '100%']) !!}
        </span><br/>
        <span class="text-danger">{{ $errors->first('squad_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#squadId').multiselect({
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
