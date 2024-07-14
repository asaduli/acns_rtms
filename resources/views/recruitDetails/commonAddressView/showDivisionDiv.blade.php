@if($request->type == '1')
	{!! Form::select('permanent_division_id', $divisionArr, isset($existingData->permanent_division_id)? $existingData->permanent_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId']) !!}
@else
	{!! Form::select('present_division_id', $divisionArr, isset($existingData->present_division_id)? $existingData->present_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDivisionId']) !!}
@endif