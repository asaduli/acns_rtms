@if($request->type == '1')
  {!! Form::select('permanent_district_id', $districtArr, isset($existingData->permanent_district_id)? $existingData->permanent_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId']) !!}
@else
	{!! Form::select('present_district_id', $districtArr, isset($existingData->present_district_id)? $existingData->present_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId']) !!}

@endif