
{{-- @dump($distributionResults) --}}

<div class="flex align-center">
    <h3 class="text-center mx-auto">
        @lang('label.UNIT_DISTRIBUTION_OF', ['batch' => $batch->name])
    </h3>

    {{-- <table class="table table-bordered" id="table-distribution-legends">
        <tr>
            <th class="text-center" colspan="2">@lang('label.LEGENDS')</th>
        </tr>
        <tr>
            <td>@lang('label.DMT_SCIENCE')</td>
            <td class="bg-403151 p-inline-40"></td>
        </tr>
        <tr>
            <td>@lang('label.DMT_NON_SCIENCE')</td>
            <td class="bg-76933C"></td>
        </tr>
        <tr>
            <td>@lang('label.SCIENCE')</td>
            <td class="bg-C4D79B"></td>
        </tr>
        <tr>
            <td>@lang('label.NON_SCIENCE')</td>
            <td></td>
        </tr>
    </table> --}}
</div>

<div id="unit-distribution-container" class="flex overflow-auto gap-3rem items-start webkit-scrollbar max-h-40rem">
    @foreach ($distributionResults as $distributionResult)
        <table class="table table-bordered unit-distribution-table opacity-0">
            <thead>
                <tr class="bg-00B0F0">
                    <th class="text-center vcenter" colspan="{{ $distributionResult->get('distribution')->count() }}">{{ $distributionResult->get('unit_name') }}</th>
                </tr>
                <tr>
                    @foreach ($distributionResult->get('distribution') as $trade)
                        <th class="text-center vcenter whitespace-nowrap bg-FFFF00">
                            {{ $trade['trade_name'] }} - {{ $trade['number'] ?? '0' }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @for ($i = 0; $i < $distributionResult->get('distribution')->reduce(fn($carry, $item) => max($carry, $item['recruits']->count()), 0); $i++)
                    <tr>
                        @foreach ($distributionResult->get('distribution') as $distribution)
                            <td @class([
                                'text-center',
                                'vcenter',
                            ])>
                                {{ $distribution['recruits']->get($i)?->position }}
                            </td>
                        @endforeach
                    </tr>
                @endfor
            </tbody>
            <tfoot>
                <tr>
                    <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.TOTAL_MERIT') </td>
                    <td class="text-center vcenter">{{ $distributionResult->get('distribution')->pluck('recruits')->flatten()->sum('position') }}</td>
                </tr>
                <tr>
                    <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.TOTAL_RECRUIT') </td>
                    <td class="text-center vcenter">{{ $distributionResult->get('distribution')->pluck('recruits')->flatten()->count() }}</td>
                </tr>
                <tr>
                    <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.AVERAGE_MERIT') </td>
                    <td class="text-center vcenter">{{ round($distributionResult->get('distribution_avg'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    @endforeach
</div>

<script src="{{ asset('public/assets/global/plugins/gsap/gsap.min.js') }}"></script>
<script src="{{ asset('public/js/floating-scrollbar-forked.js') }}"></script>
<script>
    $(function(){
        gsap.fromTo('.unit-distribution-table', {
            y: 200,
            opacity: 0
        }, {
            y: 0,
            opacity: 1,
            stagger: 0.2
        });

        $('#unit-distribution-container').floatingScrollbar();
    })
</script>
