<br />

<div class="text-center">
    <p class="label label-danger">{!! $msg !!}</p>
</div>
<br />
<div class="row">
    <div class="col-md-12">
        <span class="label label-danger">@lang('label.TOTAL_RECRUIT'): {!! count($targetArr) !!}</span>
        <span class="label label-success">@lang('label.TOTAL_SQUAD'): {!! count($squadList) !!}</span>

        @if (!empty($numberOfRecruit))
            <button class='label label-primary tooltips' href="#modalAssingedRecruit" id="assingedRecruit"
                data-toggle="modal" title="@lang('label.SHOW_ASSIGNED_RECRUIT')">@lang('label.SHOW_ASSIGNED_RECRUIT_IN_THIS_SQUAD') : {!! $numberOfRecruit !!}</button>
        @else
            <span class="label label-warning">@lang('label.ASSIGNED_IN_THIS_SQUAD'): {!! $numberOfRecruit !!}</span>
        @endif
    </div>
    <br />
    <br />
    <div class="col-md-12">
        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr>
                    <th class="vcenter" width="15%">
                        <div class="md-checkbox has-success">
                            <?php
                            $checkAllDis = '';
                            if (!empty($msg)) {
                                $checkAllDis = 'disabled';
                            }
                            ?>
                            {!! Form::checkbox('check_all', 1, false, ['id' => 'checkAll', 'class' => 'md-check', $checkAllDis]) !!}
                            <label for="checkAll">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>&nbsp;&nbsp;
                            <span class="bold">@lang('label.CHECK_ALL')</span>
                        </div>
                    </th>
                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    {{-- <th class="vcenter">@lang('label.SL_NO')</th> --}}
                    <th class=" vcenter text-center">@lang('label.PHOTO')</th>
                    <th class=" vcenter">@lang('label.NAME')</th>
                    {{-- <th class=" vcenter text-center">@lang('label.ARMS_SERVICES')</th> --}}

                    <th class=" vcenter text-center">@lang('label.ASSIGNED_SQUAD_LIST')</th>
                </tr>
            </thead>
            <tbody>
                @if (!$targetArr->isEmpty())
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $target)
                        <?php
                        $disabled = isset($previousDataList['squad_id'][$target->id]) && $previousDataList['squad_id'][$target->id] != Request::get('squad_id') ? 'disabled' : '';
                        $title = isset($previousDataList['squad_id'][$target->id]) && $previousDataList['squad_id'][$target->id] != Request::get('squad_id') ? 'Assign in ' . $squadList[$previousDataList['squad_id'][$target->id]] : '';
                        if (!empty($msg)) {
                            $disabled = 'disabled';
                        }
                        ?>
                        <tr>
                            <td class="vcenter">
                                <div class="md-checkbox has-success tooltips" title="{!! $title !!}">
                                    {!! Form::checkbox(
                                        'recruit_id[' . $target->id . ']',
                                        $target->id,
                                        isset($previousDataList['recruit_id'][$target->id]) ? 'checked' : null,
                                        ['id' => $target->id, 'class' => 'md-check student-check', $disabled],
                                    ) !!}
                                    <label for="{!! $target->id !!}">
                                        <span class="inc"></span>
                                        <span class="check mark-caheck"></span>
                                        <span class="box mark-caheck"></span>
                                    </label>
                                </div>
                            </td>
                            {{-- <td class="vcenter">{!! ++$sl !!}</td> --}}
                            <td class="vcenter text-center">{!! $target->army_no !!} </td>
                            <td class="vcenter text-center">{!! $target->recruit_no !!} </td>
                            <td class="vcenter text-center">
                                @if (!empty($target->photo))
                                    <img width="50" height="60"
                                        src="{!! URL::to('/') !!}/public/uploads/recruit/{{ $target->photo }}"
                                        alt="{!! $target->full_name !!}" />
                                @else
                                    <img width="50" height="60"
                                        src="{!! URL::to('/') !!}/public/img/unknown.png"
                                        alt="{!! $target->full_name !!}" />
                                @endif
                            </td>


                            <td class="vcenter">{!! $target->full_name !!}</td>
                            {{-- <td class="vcenter text-center">{!! $target->arms_service !!}</td> --}}

                            <td class="vcenter text-center">{!! isset($previousDataList['squad_id'][$target->id])
                                ? $squadList[$previousDataList['squad_id'][$target->id]]
                                : null !!}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="vcenter" colspan="7">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-5">
                    @if (empty($msg))
                        <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                    @endif
                    <a href="{{ URL::to('recruitToSquad') }}"
                        class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                </div>
            </div>
        </div>
    </div>
</div>
{!! Form::close() !!}
<!-- Modal start -->
<div class="modal fade" id="modalAssingedRecruit" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showAssigendRecruit"></div>
</div>
<!-- Modal end-->





<script type="text/javascript">
    $(function() {


        var recruitArr = {{ Js::from($targetArr) }};


        if (recruitArr.length != 0) {
            $('#dataTable').dataTable({
                "paging": true,
                "info": false,
                "order": false
            });
        }

        $('#checkAll').change(function() { //'check all' change
            $('.student-check').prop('checked', $(this).prop(
            'checked')); //change all 'checkbox' checked status
        });
        $('.student-check').change(function() {
            if (this.checked == false) { //if this item is unchecked
                $('#checkedAll')[0].checked = false; //change 'check all' checked status to false
            }
            //check 'check all' if all checkbox items are checked
            if ($('.student-check:checked').length == $('.student-check').length) {
                $('#checkedAll')[0].checked = true; //change 'check all' checked status to true
            }
        });

    });
</script>
