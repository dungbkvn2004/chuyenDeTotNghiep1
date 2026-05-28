@php
    $barTotals = $revenueTotals ?? [];
    $barMax = max(1, (int) ($revenueMax ?? $yMax ?? 1));
    $barN = count($barTotals);
    $barGap = $barN > 45 ? 0.15 : ($barN > 20 ? 0.35 : 0.55);
    $barSlot = $barN > 0 ? 100 / $barN : 0;
    $barW = $barN > 0 ? max(0.25, $barSlot * (1 - $barGap)) : 0;
@endphp

<div id="adminRevenueYAxis" class="pointer-events-none absolute right-0 top-0 bottom-6 z-10 flex w-14 flex-col justify-between text-[10px] font-bold tracking-wide text-[#3d4a43]/70">
    <span id="adminRevenueYMax">{{ format_vnd($yMax) }}</span>
    <span id="adminRevenueYMid">{{ format_vnd($yMid) }}</span>
    <span>0 ₫</span>
</div>

<div id="adminRevenueBarWrap" class="admin-revenue-bar-wrap absolute left-0 right-14 bottom-6 top-0">
    <svg id="adminRevenueBarSvg" class="h-full w-full" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="adminBarGrad" x1="0%" x2="0%" y1="100%" y2="0%">
                <stop offset="0%" style="stop-color:#006c4e" />
                <stop offset="100%" style="stop-color:#6ee7b7" />
            </linearGradient>
        </defs>
        <line x1="0" y1="8" x2="100" y2="8" stroke="#93a59b" stroke-opacity="0.45" stroke-width="0.12" stroke-dasharray="0.8 1.2" />
        <line x1="0" y1="20" x2="100" y2="20" stroke="#93a59b" stroke-opacity="0.45" stroke-width="0.12" stroke-dasharray="0.8 1.2" />
        <line x1="0" y1="32" x2="100" y2="32" stroke="#93a59b" stroke-opacity="0.45" stroke-width="0.12" stroke-dasharray="0.8 1.2" />
        @if ($barN > 0)
            <g id="adminBarGroup">
                @foreach ($barTotals as $i => $v)
                    @php
                        $val = (int) $v;
                        $h = $barMax > 0 ? ($val / $barMax) * 32 : 0;
                        $h = max($h, $val > 0 ? 0.8 : 0.15);
                        $x = $i * $barSlot + ($barSlot - $barW) / 2;
                        $y = 38 - $h;
                        $rx = min($barW / 2, 0.9);
                    @endphp
                    <rect
                        x="{{ $x }}"
                        y="{{ $y }}"
                        width="{{ $barW }}"
                        height="{{ $h }}"
                        rx="{{ $rx }}"
                        fill="url(#adminBarGrad)"
                        class="admin-bar-rect"
                        data-idx="{{ $i }}"
                    />
                @endforeach
            </g>
        @endif
    </svg>
</div>

<div id="adminRevenueLineWrap" class="admin-revenue-line-wrap absolute left-0 right-14 bottom-6 top-0 hidden">
    <svg id="adminRevenueSvg" class="h-full w-full overflow-visible" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="adminRevGrad" x1="0%" x2="100%" y1="0%" y2="0%">
                <stop offset="0%" style="stop-color:#2cbf8b;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#a7f3d0;stop-opacity:1" />
            </linearGradient>
            <linearGradient id="adminAreaGrad" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0%" style="stop-color:#a7f3d0;stop-opacity:0.55" />
                <stop offset="100%" style="stop-color:#a7f3d0;stop-opacity:0.05" />
            </linearGradient>
        </defs>
        <line x1="0" y1="8" x2="100" y2="8" stroke="#93a59b" stroke-opacity="0.55" stroke-width="0.14" stroke-dasharray="0.9 1.25" />
        <line x1="0" y1="20" x2="100" y2="20" stroke="#93a59b" stroke-opacity="0.55" stroke-width="0.14" stroke-dasharray="0.9 1.25" />
        <line x1="0" y1="32" x2="100" y2="32" stroke="#93a59b" stroke-opacity="0.55" stroke-width="0.14" stroke-dasharray="0.9 1.25" />
        @if ($chartAreaPath !== '')
            <path id="adminChartArea" d="{{ $chartAreaPath }}" fill="url(#adminAreaGrad)" class="opacity-95" />
        @endif
        @if ($chartLinePath !== '')
            <path id="adminChartLine" d="{{ $chartLinePath }}" fill="none" stroke="url(#adminRevGrad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" class="admin-chart-line drop-shadow-sm opacity-95" />
        @endif
        <line id="adminChartCursorLine" x1="0" y1="2" x2="0" y2="38" stroke="#191c1d" stroke-opacity="0.22" stroke-width="0.35" stroke-dasharray="1 1" style="display:none;" />
        <circle id="adminChartCursorDot" cx="0" cy="0" r="1.05" fill="#191c1d" fill-opacity="0.9" stroke="#ffffff" stroke-opacity="0.9" stroke-width="0.35" style="display:none;" />
        <g id="adminChartPoints" aria-hidden="true"></g>
    </svg>
</div>

<div id="adminChartTooltip" class="admin-chart-tooltip" style="display:none;">
    <div class="admin-chart-tooltip-title" id="adminChartTooltipTitle">--</div>
    <div class="admin-chart-tooltip-value" id="adminChartTooltipValue">--</div>
</div>

@if (count($axisLabels) > 0)
    <div id="adminChartAxis" class="absolute bottom-0 left-0 right-14 flex justify-between px-0.5 text-[10px] font-bold tracking-wide text-[#3d4a43]/50">
        @foreach ($axisLabels as $lab)
            <span>{{ $lab }}</span>
        @endforeach
    </div>
@endif
