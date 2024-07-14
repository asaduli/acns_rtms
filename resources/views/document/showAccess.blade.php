<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header text-center">
            <button type="button" data-dismiss="modal" class="btn white pull-right">@lang('label.CLOSE')</button>
            <h4 class="modal-title">@lang('label.SET_ACCESS')</h4>
        </div>
        <div class="modal-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="documentCategory">@lang('label.DOCUMENT_CATEGORY') :</label>
                        <div class="col-md-8">
                            {!! Form::text('document_category', $target->docu_cat_name, ['id'=> 'documentCategory', 'class' => 'form-control', 'readonly']) !!} 
                            {!! Form::hidden('doc_id', $target->id, ['id'=> 'docId']) !!} 
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-4" for="documentName">@lang('label.DOCUMENT_NAME') :</label>
                        <div class="col-md-8">
                            {!! Form::text('document_name', $target->title, ['id'=> 'documentName', 'class' => 'form-control', 'readonly']) !!} 
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-4" for="set_access">@lang('label.GLOBAL_ACCESS') : <span class="text-danger"> *</span></label>

                        <div class="col-md-8">
                            <div class="mt-radio-inline">
                                <label class="mt-radio">
                                    <input type="radio" name="global_access" {!!$yes!!} id="yes" class="global-access" value="1" >@lang('label.YES')
                                    <span></span>
                                </label>
                                <label class="mt-radio">
                                    <input type="radio" name="global_access" {!!$no!!} id="no" class="global-access" value="2" > @lang('label.NO')
                                    <span></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="showRecipient">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="fmnId">@lang('label.SELECT_FMN') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('fmn_id[]', $fmnList, $fmnIds, [ 'class' => 'form-control mt-multiselect btn btn-default', 'id' => 'fmnId', 'multiple' , 'data-width' => '100%']) !!}
                                </span>
                            </div>
                        </div> 
                        <div class="form-group">
                            <label class="control-label col-md-4" for="bdeId">@lang('label.SELECT_BDE') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('bde_id[]', $bdeList, $bdeIds, [ 'class' => 'form-control mt-multiselect btn btn-default', 'id' => 'bdeId', 'multiple' , 'data-width' => '100%']) !!}
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="unitId">@lang('label.SELECT_UNITS') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('unit_id[]', $unitList, $unitIds, [ 'class' => 'form-control mt-multiselect btn btn-default', 'id' => 'unitId', 'multiple' , 'data-width' => '100%']) !!}
                                </span>
                            </div>
                        </div> 
                        <div class="form-group">
                            <label class="control-label col-md-4" for="userId">@lang('label.SELECT_USERS') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('user_id[]', $userList, $userIds, [ 'class' => 'form-control mt-multiselect btn btn-default', 'id' => 'userId', 'multiple' , 'data-width' => '100%']) !!}
                                </span>
                            </div>
                        </div> 
                    </div>
                </div>

            </div>
            {!! Form::close() !!}
        </div>
        <div class="modal-footer">
            <button type="button" class="btn blue" id="submitBtn" value="1">@lang('label.ACCESS')</button>
            <button type="button" data-dismiss="modal" class="btn btn-outline dark">@lang('label.CANCEL')</button>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
    @if($no == 'checked')
        $('#showRecipient').show();
        $('#fmnId').fSelect();
        $('#bdeId').fSelect();
        $('#unitId').fSelect();
        $('#userId').fSelect();
//    $('#fmnId').multiselect({
//        includeSelectAllOption: true,
////             maximumInputLength: 5, // only allow terms up to 20 characters long
//            search:true,
//    });
//    $('#unitId').multiselect({
//        includeSelectAllOption: true,
//    });
//    $('#userId').multiselect({
//        includeSelectAllOption: true,
//    });
    @else
        $('#showRecipient').hide();
    @endif

    $(document).on('click', '.global-access', function () {
        var accessId = $(this).val();
        if (accessId == '1') {
            $('#showRecipient').hide();
        } else {
            $('#showRecipient').show();
            
            $('#fmnId').fSelect();
            $('#bdeId').fSelect();
            $('#unitId').fSelect();
            $('#userId').fSelect();
            
//            $('#fmnId').multiselect({
//                columns: 1,
//                placeholder: 'Select Languages',
//                search: true,
//                selectAll: true
//                includeSelectAllOption: true,
//                filter: true,
//                 maximumInputLength: 5, // only allow terms up to 20 characters long
//            search:true,
//            });
//            $('#unitId').multiselect({
//                includeSelectAllOption: true,
//            });
//            $('#userId').multiselect({
//                includeSelectAllOption: true,
//            });
        }
    });
    });
</script>