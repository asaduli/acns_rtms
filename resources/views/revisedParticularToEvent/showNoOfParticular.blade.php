@if(!empty($noOfParticularInfo->no_of_particular))
@lang('label.NO_OF_PARTICULAR') : <?php echo $noOfParticularInfo->no_of_particular;?>
 {!! Form::hidden('event_total_no_of_part', $noOfParticularInfo->no_of_particular,['id'=>'eventTotalCount']) !!}
@endif
