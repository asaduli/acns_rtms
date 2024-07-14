@if(!empty($eventWtInfo->weight))
@lang('label.EVENT_TOTAL_WT') : <?php echo $eventWtInfo->weight; ?>
@if(!empty($tradeEventMksInfo->marks))
&nbsp;&nbsp;@lang('label.MKS') : <?php echo $tradeEventMksInfo->marks; ?>
@endif
@endif
