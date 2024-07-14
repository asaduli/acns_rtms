<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th class="vcenter">
                <div class="md-checkbox has-success">
                    {!! Form::checkbox('check_all', 1, false, ['id' => 'checkAll', 'class' => 'md-check']) !!}
                    <label for="checkAll">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>&nbsp;&nbsp;
                    <span class="bold">@lang('label.CHECK_ALL')</span>
                </div>
            </th>
            <th class="vcenter">@lang('label.EVENT_NAME')</th>
            <th class="vcenter">@lang('label.CODE')</th>
            <th class="vcenter">@lang('label.NO_OF_PARTICULAR')</th>
            <th class="vcenter">@lang('label.REVISED')</th>
        </tr>
    </thead>
    <tbody>
        @if (!$targetArr->isEmpty())
            @foreach ($targetArr as $target)
                <?php
                $checked = '';
                $disabled = '';
                if (empty($target->no_of_particular)) {
                    $disabled = 'disabled';
                }
                if (!empty($previousDataArr[$target->id])) {
                    if (in_array($previousDataArr[$target->id], $previousDataArr)) {
                        $checked = 'checked';
                        $disabled = 'disabled';
                    }
                }
                ?>
                <tr>
                    <td class="vcenter">
                        <div class="md-checkbox has-success tooltips" title="">

                            {!! Form::checkbox('no_of_particular[' . $target->id . ']', $target->id, false, [
                                'id' => $target->id,
                                'data-id' => $target->id,
                                'class' => 'md-check no-of-check',
                                $checked,
                                $disabled,
                            ]) !!}
                            <label for="{!! $target->id !!}">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </td>
                    <td class="vcenter">{!! $target->name !!}</td>

                    <td class="vcenter">{!! $target->code !!}</td>
                    <td class="vcenter">
                        <div class="col-md-6">
                            {!! $target->no_of_particular !!}
                        </div>
                    </td>
                    <td class="vcenter">
                        @if (!empty($userList[$target->revised_by]))
                            {!! $userList[$target->revised_by] . '<br /> at <br />' . $target->revised_at !!}
                        @endif
                    </td>
            @endforeach
        @else
            <tr>
                <td colspan="10" class="vcenter">@lang('label.NO_EVENT_FOUND')</td>
            </tr>
        @endif
    </tbody>
</table>
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">

            <button class="btn btn-circle green button-submit" type="submit">
                <i class="fa fa-check"></i> @lang('label.REVISED')
            </button>
            <a href="{!! URL::to('revisedEvent') !!}" class="btn btn-circle btn-outline grey-salsa"><i class="fa fa-ban"></i>
                @lang('label.CANCEL')</a>
        </div>
    </div>
</div>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $('#checkAll').change(function() { //'check all' change
            if (this.checked == false) {
                $('.no-of-check').prop('checked', $(this).prop(
                'checked')); //change all 'checkbox' checked status
                $(".noOfParticular").prop('disabled', true);
            } else {
                $('.no-of-check').prop('checked', $(this).prop(
                'checked')); //change all 'checkbox' checked status
                $(".noOfParticular").prop('disabled', false);
            }

        });

        $('.no-of-check').change(function() {
            if (this.checked == false) { //if this item is unchecked
                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
                var eventId = $(this).data('id');
                $("#eventId-" + eventId).prop('disabled', true);
            } else {
                var eventId = $(this).data('id');
                $("#eventId-" + eventId).prop('disabled', false);
            }
            $("select.js-source-states").select2();
        });

    });
</script>
