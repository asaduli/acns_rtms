<div class="col-md-7">
    <select class="form-control js-source-states " name="event_id[{!! $subjectId !!}]" id="event-{!! $subjectId !!}">
        <?php $i = 0; ?>
        @foreach($eventList as $eventKey => $eventName)
        <?php
        $selectData = !empty($previousDataList['event_id'][$subjectId]) ? $previousDataList['event_id'][$subjectId] : '0';
        //$disArr = !empty($prevSyndicateList[$syndicate->id]) ? $prevSyndicateList[$syndicate->id] : [];
        $optionId = ($i == 0) ? '0' : $eventKey;
        $i++;
        ?>

        <option value="{!! $eventKey !!}" id="{!! $subjectId.'-'.$optionId !!}" 
                data-subject-id="{!!$subjectId !!}" data-option-id="{!! $optionId !!}"
                <?php
                if ($selectData == $eventKey) {
                    echo 'selected="selected"';
                } else {
                    echo '';
                }
                ?>>{!! $eventName !!} 
        </option>
        @endforeach
    </select>
</div>

