

<div class="form-group">
	<label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :</label>
	<div class="col-md-4">
		{!! Form::select('platoon_id', $platoonList, null, ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}
	</div>
</div>
<div class="row">
    <div class="col-md-3">
        <a href="#setMksModal" class="btn  green-jungle  pull-left tooltips" data-toggle="modal" title="@lang('label.SET_MKS')">@lang('label.SET_MKS') </a>
        {{-- <button type="button" class="btn  green-jungle  pull-left" id="setMksBtn">@lang('label.SET_MKS')</button> --}}
      </div>
 </div>


