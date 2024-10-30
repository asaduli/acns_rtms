
{{-- @dump($distributionResults) --}}

<div class="flex align-center">
    <h3 class="text-center m-auto">
        @lang('label.TRADE_DISTRIBUTION_OF', ['batch' => $batch->name])
    </h3>

    <table class="table table-bordered" id="table-distribution-legends">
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
    </table>
</div>

<div id="trade-distribution-container" class="flex overflow-auto gap-3rem items-start webkit-scrollbar max-h-50rem">
    @foreach ($distributionResults as $distributionResult)
        <table class="table table-bordered trade-distribution-table opacity-0">
            <thead>
                <tr class="bg-00B0F0">
                    <th class="text-center vcenter" colspan="{{ $distributionResult->get('distribution')->keys()->count() }}">{{ $distributionResult->get('trade_name') }}</th>
                </tr>
                <tr class="bg-00B0F0">
                    <th class="text-center vcenter" colspan="{{ $distributionResult->get('distribution')->keys()->count() }}">{{ implode(' & ', $distributionResult->get('allocations')->pluck('division_category')->all()) }}</th>
                </tr>
                <tr>
                    @foreach ($distributionResult->get('distribution')->keys()->all() as $class)
                        <th class="text-center vcenter whitespace-nowrap bg-FFFF00">
                            {{ $class }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @for ($i = 0; $i < $threshold = $distributionResult->get('distribution')->reduce(fn($carry, $item) => max($carry, count($item)), 0); $i++)
                    <tr>
                        @foreach ($distributionResult->get('distribution') as $distribution)
                            <td @class([
                                'text-center',
                                'vcenter',
                                'text-red-600' => $distribution->get($i)?->is_player,
                                'bg-C4D79B' => $distribution->get($i)?->division_category == 'science',
                                'bg-403151 font-white' => $distribution->get($i)?->division_category == 'science' && $distribution->get($i)?->alotted_trade_id == 6,
                                'bg-76933C' => $distribution->get($i)?->division_category == 'non-science' && $distribution->get($i)?->alotted_trade_id == 6,
                            ])>
                                {{ $distribution->get($i)?->position }}
                            </td>
                        @endforeach

                        {{-- <td>dd</td> --}}

                        {{-- @php
                            $distributionResult->get('distribution')->transform(function($item, $key){
                                // dd(array_shift($item)->position);
                                echo "<td>" . array_shift($item)->position . "</td>";
                                // array_shift()
                                return $item;
                            })
                        @endphp --}}
                    </tr>
                    @if ($i == $threshold-1)
                        <tr>
                            <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.TOTAL_MERIT') </td>
                            <td class="text-center vcenter">{{ $distributionResult->get('distribution')->collapse()->sum('position') }}</td>
                        </tr>
                        <tr>
                            <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.TOTAL_RECRUIT') </td>
                            <td class="text-center vcenter">{{ $distributionResult->get('distribution')->collapse()->count() }}</td>
                        </tr>
                        <tr>
                            <td class="text-right vcenter" colspan="{{ $distributionResult->get('distribution')->count() - 1 }}"> @lang('label.AVERAGE_MERIT') </td>
                            <td class="text-center vcenter">{{ round($distributionResult->get('distribution_avg'), 2) }}</td>
                        </tr>
                    @endif
                @endfor
            </tbody>
        </table>
    @endforeach
</div>

<script src="{{ asset('public/assets/global/plugins/gsap/gsap.min.js') }}"></script>
<script src="{{ asset('public/js/floating-scrollbar-forked.js') }}"></script>
<script>
    $(function(){
        gsap.fromTo('.trade-distribution-table', {
            y: 200,
            opacity: 0
        }, {
            y: 0,
            opacity: 1,
            stagger: 0.2
        });

        $('#trade-distribution-container').floatingScrollbar();
    })
</script>
