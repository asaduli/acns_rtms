<label class="control-label col-md-4" for="termId">@lang('label.TERM') :</label>
<div class="col-md-4">
    {!! Form::select('term_id', $termList, null, ['class' => 'form-control js-source-states', 'id' => 'termId']) !!}
</div>
