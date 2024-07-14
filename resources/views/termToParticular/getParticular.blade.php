@if(!empty($msg))
<div class="alert alert-danger alert-dismissable">
    <p><i class="fa fa-bell-o fa-fw"></i>{!!$msg!!}</p>
</div>
@endif
<div class="col-md-12">
    <span><strong>@lang('label.MODULE'): </strong>{!! $moduleInfo->name ?? '' !!} | </span>
    <span><strong>@lang('label.SUBJECT'):</strong> {!! $subjectInfo->name ?? '' !!}</span>
</div>
<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter">
                <!--div class="md-checkbox has-success">
                    {!! Form::checkbox('check_all',1,false, ['id' => 'checkAll', 'class'=> 'md-check']) !!}
                    <label for="checkAll">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>&nbsp;&nbsp;
                    <span class="bold">@lang('label.CHECK_ALL')</span>
                </div-->
                #
            </th>
            <th class="vcenter">@lang('label.PARTICULAR')</th>
            {{-- <th class="vcenter text-center">@lang('label.TRADE')</th> --}}
            <th class="vcenter">@lang('label.ASSIGNED_TERM')</th>
        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
        @foreach($targetArr as $target)
        <?php
        $disabled = isset($prevDataList['term_id'][$target->id]) && ($prevDataList['term_id'][$target->id] != Request::get('term_id')) ? 'disabled' : '';
        $title = isset($prevDataList['term_id'][$target->id]) && $prevDataList['term_id'][$target->id] != Request::get('term_id') ? 'Assign in ' . $termList[$prevDataList['term_id'][$target->id]] : '';
        ?>
        <tr>
            <td class="vcenter">
                <div class="md-checkbox has-success tooltips" title="{!!$title!!}" >
                    {!! Form::checkbox('particular_id['.$target->id.']',$target->id, isset($prevDataList['particular_id'][$target->id]) ? 'true' : false, ['id' => $target->id, 'data-id'=>$target->id,'class'=> 'md-check',$disabled,$disabled2]) !!}
                    @if(!empty($msg))
                    {!! Form::checkbox('particular_id['.$target->id.']',$target->id) !!}
                    @endif
                    <label for="{!! $target->id !!}">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </td>
            <td class="vcenter">{!! $target->name!!}</td>
            {{-- <td class="vcenter text-center">
                @if($target->trade == '1')
                <span class="label label-sm label-success">@lang('label.YES')</span>
                @else
                <span class="label label-sm label-warning">@lang('label.NO')</span>
                @endif
            </td> --}}
            <td>
                @if(!empty($prevDataList['term_id'][$target->id]))
                {!!  $termList[$prevDataList['term_id'][$target->id]] ?? null !!}
                @endif
            </td>
            @endforeach
            @else
        <tr>
            <td colspan="4" class="vcenter">@lang('label.NO_EVENT_FOUND')</td>
        </tr>
        @endif
    </tbody>
</table>
<!-- if submit wt chack Start -->
@if(empty($msg))
<div class = "form-actions">
    <div class = "col-md-offset-4 col-md-8">
        <button class = "button-submit btn btn-circle green" type="button">
            <i class = "fa fa-check"></i> @lang('label.SUBMIT')
        </button>
        <a href = "{{ URL::to('termToParticular') }}" class = "btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
    </div>
</div>
@endif
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
