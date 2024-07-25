@if(!empty($squadList))
    {!! Form::select('squad_id', $squadList, null, ['class' => 'form-control js-source-states', 'id' => 'squadId']) !!}
@else
    {!! $squadInfo->squad_id !!}
@endif
