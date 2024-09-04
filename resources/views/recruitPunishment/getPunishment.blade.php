{{-- @dump($recruit) --}}
<div class="table-responsive">
    <table class="table bg-default table-fixed">
        <tbody>
            <tr>
                <td class="w-50px border-revert">
                    <div><img width="50px" src="{{ asset($recruit->photo ? "public/uploads/recruit/$recruit->photo" : "public/img/unknown.png") }}" alt="{{ $recruit->full_name }}"></div>
                </td>
                <td class="vcenter border-revert">
                    <div><strong>@lang('label.FULL_NAME') : </strong>{{ $recruit->full_name }}</div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead>
            <tr class="bg-default">
                <th class="text-center" colspan="2">@lang('label.DATE') : {{ request()->query('date') }}</th>
            </tr>
            <tr>
                <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                <th class="text-center vcenter">@lang('label.REMARKS')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recruit->punishments as $punishment)
                <tr>
                    <td class="text-center vcenter">{{$punishment->name}}</td>
                    <td @class([
                        blank($punishment->pivot->remarks) => 'text-center'
                    ])>
                    {{$punishment->pivot->remarks ?? '--'}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">@lang('label.NO_PUNISHMENT_RECORD')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
