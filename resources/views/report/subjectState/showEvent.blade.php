<div class="form-group">
    <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'): <span class="text-danger">
            *</span></label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('event_id[]', $eventList,null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'eventId', 'multiple' , 'data-width' => '100%']) !!}
        </span><br/>
        <span class="text-danger">{{ $errors->first('event_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#eventId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '200px',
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