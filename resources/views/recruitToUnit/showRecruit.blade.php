<div class="row">

    @if($checkUnitDistributionData->isNotEmpty())
    <div class="text-center margin-bottom-20">
        <p class="label label-danger">@lang('label.UNIT_DISTRIBUTION_COMPETED_MESSAGE')</p>
    </div>
    @endif
    <div class="col-md-12">
        <span class="label label-danger" >@lang('label.TOTAL_RECRUIT'): {!! count($targetArr) !!}</span>
        <span class="label label-success" >@lang('label.TOTAL_UNIT'): {!! count($unitArr) !!}</span>
        @if($previousDataForThisUnit->isNotEmpty())
        <button class="label label-primary tooltips" href="#modalAssingedRecruit" id="assingedRecruit"  data-toggle="modal" title="@lang('label.SHOW_ASSIGNED_RECRUIT')">
            @lang('label.SHOW_ASSIGNED_RECRUIT_IN_THIS_UNIT'): {!!count($previousDataForThisUnit)!!}
        </button>
        @else
        <span class="label label-completed" >@lang('label.ASSIGNED_IN_UNIT'): {!!count($previousDataForThisUnit)!!}</span>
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
                    {{-- <th class="text-center vcenter">@lang('label.CHEST_NO')</th> --}}
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    <th class=" vcenter text-center">@lang('label.PHOTO')</th>
                    <th class=" vcenter">@lang('label.NAME')</th>
                    <th class=" vcenter">@lang('label.SQUAD')</th>
                    {{-- <th class=" vcenter">@lang('label.DIVISION')</th> --}}
                    <th class=" vcenter text-center">@lang('label.ASSIGNED_UNIT')</th>
                </tr>
            </thead>
            <tbody>
                @if(!$targetArr->isEmpty())
                <?php $sl = 0; ?>
                @foreach($targetArr as $target)
                <?php

                if($checkUnitDistributionData->isNotEmpty()){
                    $disabled = 'disabled';
                }else{
                    $disabled = isset($previousDataArr[$target->id]) && $previousDataArr[$target->id]['unit_id'] != Request::get('unit_id') ? 'disabled' : '';
                }
               
                $title =  isset($previousDataArr[$target->id]) && $previousDataArr[$target->id] != Request::get('unit_id') ? 'Assign in ' .$previousDataArr[$target->id]['unit_name'] : '';
                ?>
                <tr>
                    <td class="vcenter">
                        <div class="md-checkbox has-success tooltips" title="{!! $title !!}" >
                            {!! Form::checkbox('recruit_id['.$target->id.']',$target->id, isset($previousDataArr[$target->id])  ? 'checked' : null, ['id' => $target->id, 'class'=> 'md-check student-check', $disabled]) !!}
                            <label for="{!! $target->id !!}">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </td>
                    <td class="vcenter text-center">{!! $target->recruit_no !!} </td>
                    <td class="vcenter text-center">
                        @if(!empty($target->photo))
                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}" alt="{!! $target->full_name !!}"/>
                        @else
                        <img width="50" height="60" src="{!! URL::to('/') !!}/public/img/unknown.png" alt="{!! $target->full_name !!}"/>
                        @endif

                    </td>

                    <td class="vcenter">{!! $target->full_name !!}</td>
                    <td class="vcenterr">{{!empty($squadArr[$target->id])?$squadArr[$target->id]: __('label.NOT_ASSIGNED_YET')}}</td>
                    {{-- <td class="vcenter text-center">{{!empty($recruitEduDivArr[$target->id])?$recruitEduDivArr[$target->id]:''}}</td> --}}
                    {{-- <td class="vcenter text-center">{!! $target->arms_service !!}</td> --}}
                    <td class="vcenter text-center">{!! isset($previousDataArr[$target->id]) ? $previousDataArr[$target->id]->unit_name : null !!}</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td class="vcenter" colspan="11">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                </tr>
                @endif
            </tbody>
        </table>
        @if($checkUnitDistributionData->isEmpty())
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-5">
                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" disabled>
                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                    </button>
                    <a href="{{ URL::to('recruitToUnit') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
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

