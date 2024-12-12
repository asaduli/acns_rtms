<div class="form-group">
    <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'): <span class="text-danger">*</span></label>
    <div class="col-md-8">
        <span class="multiselect-native-select">
            {!! Form::select('subject_id[]', $subjectList, null, [
                'class' => 'mt-multiselect btn btn-default',
                'id' => 'subjectId',
                'multiple',
                'data-width' => '100%',
            ]) !!}
        </span><br />
        <span class="text-danger">{{ $errors->first('subject_id') }}</span>
    </div>
</div>
<script type="text/javascript">
    $(function() {
        var allSelected = false;
        $('#subjectId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '100%',
            enableFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function() {
                allSelected = true;
            },
            onChange: function() {
                allSelected = false;
            }
        });
    });
</script>
