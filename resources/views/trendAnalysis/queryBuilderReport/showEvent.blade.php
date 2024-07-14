<div class="col-md-4">
    <div class="form-group">
        <label class="control-label col-md-4" for="eventId">@lang('label.EVENT') :</label>
        <div class="col-md-8">
            {!! Form::select('event_id[]', $eventList, [], ['class' => 'form-control mt-multiselect btn btn-default', 'id' => 'eventId' ,'multiple', 'data-width' => '100%']) !!}
            <span class="text-danger">{{ $errors->first('subject_id') }}</span>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        var allSelected = false;
        $('#eventId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '100%',
            enableCaseInsensitiveFiltering:true,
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
