<div class="row">
	<div class="col-md-12">
		<div class="table-responsive">
			<table class="table table-bordered table-hover">
				<thead>
					<tr>
						<th class="vcenter">@lang('label.SL_NO')</th>
						<th class="vcenter">@lang('label.BATCH')</th>
						<th class="vcenter">@lang('label.OBSERVER')</th>
						<th class="vcenter">@lang('label.UNLOCK_REASON')</th>
						<th class="vcenter">@lang('label.REQUEST_BY')</th>
						<th class="vcenter">@lang('label.REQUEST_AT')</th>
						<th class="text-center vcenter">@lang('label.ACTION')</th>
					</tr>
				</thead>
				<tbody>
				   @if(!empty($targetArr))<!-- check targetArr-->
					<?php $sl = 0;?>
					@foreach($targetArr as $target)<!-- foreach targetArr -->
					<tr>
						<td class="vcenter">{!! ++$sl !!}</td>
						<td class="vcenter">{!! $target['batch'] !!}</td>
						<td class="vcenter">{!! $target['observer'] !!}</td>
						<td class="vcenter">{!! $target['unlock_message'] !!}</td>
						<td class="vcenter">{!! $target['rank'] .' '. $target['full_name'] .'('. $target['official_name'] .')' !!}</td>
						<td class="vcenter">{!! Helper::dateTimeFormat($target['locked_at']) !!}</td>
						<td>
							<div class="text-center vcenter">
								{!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
								{!! Form::hidden('id', !empty($target['id']) ? $target['id'] : null,['id'=>'id']) !!}
								{!! Form::hidden('batch_id', !empty($target['id']) ? $target['batch_id'] : null,['id'=>'batch_id']) !!}
								{!! Form::hidden('observer_id', !empty($target['observer_id']) ? $target['observer_id'] : null,['id'=>'observer_id']) !!}

								<button class="btn btn-sm btn-primary tooltips" title="@lang('label.CLICK_HERE_TO_UNLOCK')" id="unlock" type="button" data-placement="top" data-rel="tooltip" data-original-title="@lang('label.CLICK_HERE_TO_UNLOCK')">
									<i class="fa fa-unlock text-white"></i>
								</button>
								<button class="btn btn-sm btn-danger tooltips" title="@lang('label.CLICK_HERE_TO_DENY')" id="deny" type="button" data-placement="top" data-rel="tooltip" data-original-title="@lang('label.CLICK_HERE_TO_DENY')">
									<i class="fa fa-close text-white"></i>
								</button>
								{{ Form::close() }}
							</div>
						</td>
					</tr>
					@endforeach<!-- foreach targetArr -->
					@else
					<tr>
						<td class="vcenter" colspan="10">@lang('label.UNLOCK_REQUEST_NOT_AVAILABLE_HERE')</td>
					</tr>
					@endif<!-- check targetArr-->
				</tbody>
			</table>
		</div>
	</div>
</div>
