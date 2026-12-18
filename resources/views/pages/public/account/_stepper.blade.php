@php
    $stepList = array_values($steps);
    $stepCount = count($stepList);
    $resolveSegmentColor = static function (int $fromStep, int $toStep) use ($currentStep): string {
        if ($currentStep > $toStep) {
            return 'bg-emerald-500';
        }
        if ($currentStep > $fromStep) {
            return 'bg-orange-400';
        }

        return 'bg-slate-200';
    };
@endphp

<div class="relative">
    <div class="grid grid-cols-2 {{ $gridColsClass }} gap-3 sm:gap-0 relative z-10 text-center">
        @foreach($stepList as $index => $stepData)
            @php
                $stepNum = $stepData['step'];
                $isPast = $currentStep >= $stepNum;
                $isCurrent = $currentStep === $stepNum;
                $leftSegmentColor = $index > 0
                    ? $resolveSegmentColor($stepList[$index - 1]['step'], $stepNum)
                    : '';
                $rightSegmentColor = $index < ($stepCount - 1)
                    ? $resolveSegmentColor($stepNum, $stepList[$index + 1]['step'])
                    : '';
            @endphp
            <div class="relative flex flex-col items-center sm:px-1.5">
                @if($index > 0)
                    <div class="hidden sm:block absolute top-[18px] left-0 w-1/2 h-1 -translate-y-1/2 z-0 {{ $leftSegmentColor }}"></div>
                @endif
                @if($index < ($stepCount - 1))
                    <div class="hidden sm:block absolute top-[18px] left-1/2 w-1/2 h-1 -translate-y-1/2 z-0 {{ $rightSegmentColor }}"></div>
                @endif

                <div class="relative z-10 w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-xs
                    {{ $isCurrent ? 'bg-[#f97316] text-white ring-4 ring-orange-100 scale-110' : ($isPast ? 'bg-emerald-500 text-white' : 'bg-white border-2 border-stone-300 text-stone-400') }}">
                    @if($isPast && !$isCurrent)
                        <i data-lucide="check" class="w-4 h-4"></i>
                    @else
                        <i data-lucide="{{ $stepData['icon'] }}" class="w-4 h-4"></i>
                    @endif
                </div>
                <span class="text-[11px] font-bold mt-2 {{ $isCurrent ? 'text-[#f97316]' : ($isPast ? 'text-stone-800' : 'text-stone-400') }}">
                    {{ $stepData['label'] }}
                </span>
            </div>
        @endforeach
    </div>
</div>
