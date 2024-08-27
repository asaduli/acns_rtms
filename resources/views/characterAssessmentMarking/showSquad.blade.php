

<div class="form-group">
	<label class="control-label col-md-4" for="squadId">@lang('label.SQUAD') :</label>
	<div class="col-md-8">
		{!! Form::select('squad_id', $squadList, null, ['class' => 'form-control js-source-states', 'id' => 'squadId']) !!}
	</div>
</div>
<!--
<div class="row">
    <div class="col-md-3">
        <a href="#setMksModal" class="btn  green-jungle  pull-left tooltips" data-toggle="modal" title="@lang('label.SET_MKS')">@lang('label.SET_MKS') </a>
        {{-- <button type="button" class="btn  green-jungle  pull-left" id="setMksBtn">@lang('label.SET_MKS')</button> --}}
      </div>
 </div>

-->


