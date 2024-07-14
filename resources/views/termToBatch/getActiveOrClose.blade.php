
<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center">@lang('label.TERM')</th>
                    <th class="text-center">@lang('label.INITIAL_DATE')</th>
                    <th class="text-center">@lang('label.TERMINATION_DATE')</th>
                    <th class="text-center">@lang('label.NUMBER_OF_WEEK')</th>
                    <th class="text-center">@lang('label.ACTIVE')</th>
                    <th class="text-center">@lang('label.STATUS')</th>
                    <th class="text-center">@lang('label.ACTION')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($activeInactiveTerm))
                @foreach($activeInactiveTerm as $termInfo)
                <?php
                //            check and show previous value
                $checked = '';
                $radioChecked = '';
                $disabled = '';
                if ($termInfo->status == '0') {
                    $disabled = 'disabled';
                }elseif($termInfo->active == '1'){
                      $radioChecked = 'checked';
                }
                ?>
                <tr>
                    <td class="vcenter text-center">{{$termInfo->term_name}}</td>
                    <td class="vcenter text-center">{{Helper::printDate($termInfo->initial_date)}}</td>
                    <td class="vcenter text-center">{{Helper::printDate($termInfo->termination_date)}}</td>
                    <td class="vcenter text-center">{{ $termInfo->number_of_week }}</td>
                    <td class="vcenter">

                        <div class="md-radio-list">
                            <div class="md-radio">
                                <input class="redioAcIn" type="radio" id="radio-{{$termInfo->id}}" name="admin_si" class="md-radiobtn" value="{{$termInfo->id}}" data-batch-id="{!! !empty($termInfo->batch_id)?$termInfo->batch_id:'' !!}" data-term-id="{!! !empty($termInfo->term_id)?$termInfo->term_id:'' !!}" data-id="{!! !empty($termInfo->id)?$termInfo->id:'' !!}"  data-status="{!! $termInfo->status=='0'?'1':'0'!!}"  {{ $radioChecked }} {{$disabled}}>
                                <label for="radio-{{$termInfo->id}}">
                                    <span class="inc"></span>
                                    <span class="check"></span>
                                    <span class="box"></span> @lang('label.YES')</label>
                            </div>
                        </div>
                    </td>
                    <td class="vcenter text-center">
                        @if($termInfo->status=='0')
                        <span class="label label-sm bg-blue-soft">@lang('label.NOT_INITIATED')</span>
                        @elseif($termInfo->status=='2')
                        <span class="label label-sm label-danger">@lang('label.CLOSED')</span>
                        @else
                        <span class="label label-sm label-success">@lang('label.INITIATE')</span>
                        @endif
                    </td>
                    <td class="vcenter text-center">
                        @if($termInfo->status=='0')
                        <button class="btn btn-xs btn-success activeIn tooltips activeInactive"  type="button" data-placement="top" data-rel="tooltip" data-batch-id="{!! !empty($termInfo->batch_id)?$termInfo->batch_id:'' !!}" data-term-id="{!! !empty($termInfo->term_id)?$termInfo->term_id:'' !!}" data-id="{!! !empty($termInfo->id)?$termInfo->id:'' !!}"  data-status="{!! $termInfo->status=='0'?'1':'0'!!}" title="Activate/Initiate This Term">
                            <i class="fa fa-play"></i>
                        </button>
                        @elseif($termInfo->status=='1')
                        <button class="btn btn-xs btn-success activeIn tooltips activeInactive"  type="button" data-placement="top" data-rel="tooltip" data-batch-id="{!! !empty($termInfo->batch_id)?$termInfo->batch_id:'' !!}" data-term-id="{!! !empty($termInfo->term_id)?$termInfo->term_id:'' !!}"  data-id="{!! !empty($termInfo->id)?$termInfo->id:'' !!}" data-status="{!!$termInfo->status=='1'?'2':'1'!!}"  title="Close This Term">
                            <i class="fa fa-stop"></i>
                        </button>
                        @elseif($termInfo->status=='2')
                        <button class="btn btn-xs btn-success activeIn tooltips activeInactive"  type="button" data-batch-id="{!! !empty($termInfo->batch_id)?$termInfo->batch_id:'' !!}" data-term-id="{!! !empty($termInfo->term_id)?$termInfo->term_id:'' !!}" data-id="{!! !empty($termInfo->id)?$termInfo->id:'' !!}" data-status="{!!$termInfo->status=='2'?'1':'0'!!}"  title="Reactivate This Term">
                            <i class="fa fa-fast-forward"></i>
                        </button>

                        @endif
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="10">@lang('label.NO_TERM_FOUND')</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>