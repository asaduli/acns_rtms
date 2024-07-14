<div class="form-group">
    <label class="control-label col-md-4" for="fmnBdeId">@lang('label.FMN_BDE') :</label>
    <div class="col-md-8">
        {!! Form::text('fmn_bde_name', $fmnBdeInfo->name, ['id'=> 'fmnBdeName', 'class' => 'form-control', 'autocomplete' => 'off','readonly']) !!} 
        {!! Form::hidden('fmn_bde_id', $fmnBdeInfo->fmn_bde_id) !!} 
        <span class="text-danger"></span>
    </div>
</div>