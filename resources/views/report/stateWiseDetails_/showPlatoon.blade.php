@if(!empty($platoonList)) 
    {!! Form::select('platoon_id', $platoonList, null, ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}	
@else
    {!! $platoonInfo->platoon_id !!}
@endif  