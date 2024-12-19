{!! Form::select('batttery_ids[]', $batteryList, null, [
    'class' => 'mt-multiselect btn btn-default',
    'id' => 'batteryIds',
    'multiple',
    'data-width' => '100%',
]) !!}
