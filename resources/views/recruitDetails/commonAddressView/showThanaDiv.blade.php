@if($request->type == '1')
{!! Form::select('permanent_thana_id', $thanaArr, isset($existingData->permanent_thana_id)? $existingData->permanent_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId']) !!}

@else
	{!! Form::select('present_thana_id', $thanaArr, isset($existingData->present_thana_id)? $existingData->present_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId']) !!}

@endif