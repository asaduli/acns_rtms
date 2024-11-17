<div class="row">
    
    @isset($checkTradeDistributionData)
    <div class="text-center margin-bottom-20">
        <p class="label label-danger">@lang('label.TRADE_DISTRIBUTION_COMPETED_MESSAGE')</p>
    </div>
    @endisset
    <div class="col-md-12">
        <span class="label label-danger" >@lang('label.TOTAL_RECRUIT'): {!! count($targetArr) !!}</span>
        <span class="label label-success" >@lang('label.TOTAL_TRADE'): {!! count($tradeArr) !!}</span>
        @if($previousDataArr->isNotEmpty())
        <button class="label label-primary tooltips" href="#modalAssingedRecruit" id="assingedRecruit"  data-toggle="modal" title="@lang('label.SHOW_ASSIGNED_RECRUIT')">@lang('label.SHOW_ASSIGNED_RECRUIT_IN_THIS_ALLOTTED_TRADE'): {!!$previousDataForThisTrade->count()!!}</button>
        @else
        <span class="label label-warning" >@lang('label.ASSIGNED_IN_TRADE'): {!! count($previousDataArr)!!}</span>
        @endif
    </div>
    <br/>
    <br/>
    <div class="col-md-12">
        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr>
                    <th class="vcenter text-center">&nbsp;</th>
                    {{-- <th class="vcenter">@lang('label.SL_NO')</th> --}}
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    <th class=" vcenter text-center">@lang('label.PHOTO')</th>
                    <th class=" vcenter">@lang('label.NAME')</th>
                    {{-- <th class=" vcenter">@lang('label.EDUCATIONAL_DIVISION')</th> --}}
                    <th class=" vcenter">@lang('label.SQUAD')</th>
                    <th class=" vcenter text-center">@lang('label.ASSIGNED_TRADE')</th>
                </tr>
            </thead>
            <tbody>
                @if(!$targetArr->isEmpty())
                <?php $sl = 0; ?>
                @foreach($targetArr as $target)
                <?php

                 if($checkTradeDistributionData->isNotEmpty()){
                    $disabled = 'disabled';
                 }else{
                    $disabled = isset($previousDataArr[$target->id]) && $previousDataArr[$target->id]['trade_id'] != Request::get('trade_id') ? 'disabled' : '';
                 }
                
                $title = isset($previousDataArr[$target->id]) && $previousDataArr[$target->id] != Request::get('trade_id') ? 'Assign in ' .$previousDataArr[$target->id]['trade_name'] : '';
                ?>
                <tr>
                    <td class="vcenter">
                        <div class="md-checkbox has-success tooltips" title="{!! $title !!}" >
                            {!! Form::checkbox('recruit_id['.$target->id.']',$target->id, isset($previousDataArr[$target->id]) ? 'checked' : null, ['id' => $target->id, 'class'=> 'md-check student-check', $disabled]) !!}
                            <label for="{!! $target->id !!}">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </td>
                    {{-- <td class="vcenter">{!! ++$sl !!}</td> --}}
                    {{-- <td class="vcenter text-center">{!! $target->army_no !!} </td> --}}
                    <td class="vcenter text-center">{!! $target->recruit_no !!} </td>
                    <td class="vcenter text-center">
                        @if(!empty($target->photo))
                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}" alt="{!! $target->full_name !!}"/>
                        @else
                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/img/unknown.png" alt="{!! $target->full_name !!}"/>
                        @endif
                    </td>

                    <td class="vcenter">{!! $target->full_name .' ('. $target->nick_name .')' !!}</td>
                    {{-- <td class="vcenter">{!! $target->educationSsc->getRelationValue('division')->category!!}</td> --}}
                    <td class="vcenterr">{{!empty($squadArr[$target->id])?$squadArr[$target->id]:__('label.NOT_ASSIGNED_YET')}}</td>
                    {{-- <td class="vcenter text-center">{{!empty($recruitEduDivArr[$target->id])?$recruitEduDivArr[$target->id]:''}}</td> --}}
                    {{-- <td class="vcenter text-center">{!! $target->arms_service !!}</td> --}}
                    <td class="vcenter text-center">{!! isset($previousDataArr[$target->id]) ? $previousDataArr[$target->id]->trade_name : null !!}</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td class="vcenter" colspan="11">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                </tr>
                @endif
            </tbody>
        </table>
        @if($checkTradeDistributionData->isEmpty())
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-5">
                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" >
                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                    </button>
                    <a href="{{ URL::to('recruitToTrade') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                </div>
            </div>
        </div>
       @endif 
    </div>
</div>
{!! Form::close() !!}
<!-- Modal start -->
<div class="modal fade" id="modalAssingedRecruit" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showAssigendRecruit"></div>
</div>
<!-- Modal end-->
<script type="text/javascript">
    $(function () {
        $('#dataTable').dataTable({
            "paging": true,
            "info": false
        });
    });
</script>

