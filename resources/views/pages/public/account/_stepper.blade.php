@php
    $stepList = array_values($steps);
    $stepCount = count($stepList);
    $lastStepNum = $stepCount > 0 ? $stepList[$stepCount - 1]['step'] : 0;
    $isAllCompleted = $stepCount > 0 && $currentStep >= $lastStepNum;
    $baseColsClass = $stepCount >= 5 ? 'grid-cols-5' : ($stepCount === 4 ? 'grid-cols-4' : 'grid-cols-3');
    $resolveSegmentColor = static function (int $fromStep, int $toStep) use ($currentStep, $isAllCompleted): string {
        if ($isAllCompleted || $currentStep > $toStep) {
            return 'bg-emerald-500';
        }
        if ($currentStep > $fromStep) {
            return 'bg-orange-400';
        }

        return 'bg-slate-200';
    };
@endphp

<div class="relative">
    <!-- Responsive Horizontal Stepper (Mobile + Desktop) -->
    <div class="grid {{ $baseColsClass }} {{ $gridColsClass }} gap-0 relative z-10 text-center">
        @foreach($stepList as $index => $stepData)
            @php
                $stepNum = $stepData['step'];
                $isPast = $currentStep >= $stepNum;
                $isCurrent = $currentStep === $stepNum;
                $isCurrentCompleted = $isCurrent && $isAllCompleted;
                $leftSegmentColor = $index > 0
                    ? $resolveSegmentColor($stepList[$index - 1]['step'], $stepNum)
                    : '';
                $rightSegmentColor = $index < ($stepCount - 1)
                    ? $resolveSegmentColor($stepNum, $stepList[$index + 1]['step'])
                    : '';
                $circleClass = $isCurrentCompleted
                    ? 'bg-emerald-500 text-white ring-4 ring-emerald-100 scale-105 sm:scale-110'
                    : ($isCurrent
                        ? 'bg-[#f97316] text-white ring-4 ring-orange-100 scale-105 sm:scale-110'
                        : ($isPast
                            ? 'bg-emerald-500 text-white'
                            : 'bg-white border-2 border-stone-300 text-stone-400'));
                $labelClass = $isCurrentCompleted
                    ? 'text-emerald-600'
                    : ($isCurrent
                        ? 'text-[#f97316]'
                        : ($isPast
                            ? 'text-stone-800'
                            : 'text-stone-400'));
            @endphp
            <div class="relative flex flex-col items-center px-0.5 sm:px-1.5 min-w-0">
                @if($index > 0)
                    <div class="absolute top-3.5 sm:top-[18px] left-0 w-1/2 h-0.5 sm:h-1 -translate-y-1/2 z-0 {{ $leftSegmentColor }}"></div>
                @endif
                @if($index < ($stepCount - 1))
                    <div class="absolute top-3.5 sm:top-[18px] left-1/2 w-1/2 h-0.5 sm:h-1 -translate-y-1/2 z-0 {{ $rightSegmentColor }}"></div>
                @endif

                <div class="relative z-10 w-7 h-7 sm:w-9 sm:h-9 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-xs {{ $circleClass }}">
                    @if($isPast && !$isCurrent)
                        <i data-lucide="check" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                    @else
                        <i data-lucide="{{ $stepData['icon'] }}" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                    @endif
                </div>
                <span class="text-[9.5px] sm:text-[11px] leading-tight tracking-tight sm:tracking-normal font-bold mt-1.5 sm:mt-2 break-words {{ $labelClass }}">
                    {{ $stepData['label'] }}
                </span>
            </div>
        @endforeach
    </div>
</div>
