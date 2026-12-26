@props([
    'startName' => 'date_from',
    'endName' => 'date_to',
    'startValue' => '',
    'endValue' => '',
    'placeholder' => 'Pilih tanggal / rentang',
    'autoSubmit' => true,
    'triggerClass' => '',
])

@php
    $startVal = trim((string) $startValue);
    $endVal = trim((string) $endValue);
    $monthNamesShort = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
    $formatShort = static function (string $iso) use ($monthNamesShort): string {
        if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $iso, $m)) {
            return $iso;
        }
        $month = (int) $m[2];

        return ((int) $m[3]).' '.($monthNamesShort[$month] ?? $m[2]).' '.$m[1];
    };
    if ($startVal !== '' && $endVal !== '' && $startVal !== $endVal) {
        $initialLabel = $formatShort($startVal).' – '.$formatShort($endVal);
    } elseif ($startVal !== '') {
        $initialLabel = $formatShort($startVal);
    } elseif ($endVal !== '') {
        $initialLabel = $formatShort($endVal);
    } else {
        $initialLabel = $placeholder;
    }
    $hasValue = $startVal !== '' || $endVal !== '';
    $uid = 'drp-'.\Illuminate\Support\Str::random(8);
@endphp

<div class="relative {{ $triggerClass ?: 'w-full sm:w-auto' }}"
     data-drp
     data-drp-id="{{ $uid }}"
     data-placeholder="{{ $placeholder }}"
     data-auto-submit="{{ $autoSubmit ? '1' : '0' }}">
    <input type="hidden" name="{{ $startName }}" value="{{ $startVal }}" data-drp-start>
    <input type="hidden" name="{{ $endName }}" value="{{ $endVal }}" data-drp-end>

    <button type="button"
            data-drp-trigger
            aria-haspopup="dialog"
            aria-expanded="false"
            class="w-full sm:w-auto sm:min-w-[210px] inline-flex items-center justify-between gap-2 px-3 py-2 sm:py-1.5 rounded-xl border text-xs transition-all cursor-pointer {{ $hasValue ? 'border-[#f97316] bg-orange-50/40 text-[#131b2e] font-bold' : 'border-stone-200 bg-stone-50 text-stone-600 font-medium hover:border-orange-300' }}">
        <span class="inline-flex items-center gap-2 min-w-0">
            <i data-lucide="calendar" class="w-3.5 h-3.5 shrink-0 {{ $hasValue ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
            <span data-drp-label class="truncate">{{ $initialLabel }}</span>
        </span>
        <span data-drp-clear-inline
              role="button"
              tabindex="0"
              aria-label="Hapus filter tanggal"
              class="{{ $hasValue ? 'inline-flex' : 'hidden' }} items-center justify-center w-4 h-4 rounded-full hover:bg-orange-200/70 text-stone-500 hover:text-stone-800 shrink-0 transition-colors">
            <i data-lucide="x" class="w-3 h-3"></i>
        </span>
        <i data-lucide="chevron-down" data-drp-chevron class="{{ $hasValue ? 'hidden' : 'block' }} w-3.5 h-3.5 text-stone-400 shrink-0"></i>
    </button>

    <!-- Backdrop (Mobile Modal Mode) -->
    <div data-drp-backdrop class="hidden fixed inset-0 z-[60] bg-stone-900/50 backdrop-blur-xs sm:hidden"></div>

    <!-- Calendar Popover / Mobile Sheet -->
    <div data-drp-popover
         role="dialog"
         aria-label="Pilih tanggal atau rentang tanggal"
         class="hidden fixed inset-x-4 top-1/2 -translate-y-1/2 z-[70] sm:inset-x-auto sm:translate-y-0 sm:w-[304px] bg-white rounded-2xl border border-stone-200 shadow-2xl p-4 space-y-3">
        <!-- Header: Month Navigation -->
        <div class="flex items-center justify-between gap-2">
            <button type="button" data-drp-prev aria-label="Bulan sebelumnya"
                    class="w-8 h-8 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
            </button>
            <span data-drp-month-title class="text-xs sm:text-sm font-extrabold text-[#131b2e]"></span>
            <button type="button" data-drp-next aria-label="Bulan berikutnya"
                    class="w-8 h-8 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
            </button>
        </div>

        <!-- Quick Presets -->
        <div class="grid grid-cols-4 gap-1.5 text-[11px] font-bold">
            <button type="button" data-drp-preset="today" class="px-1.5 py-1.5 rounded-lg bg-stone-100 hover:bg-orange-50 hover:text-[#f97316] text-stone-700 transition-colors cursor-pointer">Hari Ini</button>
            <button type="button" data-drp-preset="7d" class="px-1.5 py-1.5 rounded-lg bg-stone-100 hover:bg-orange-50 hover:text-[#f97316] text-stone-700 transition-colors cursor-pointer">7 Hari</button>
            <button type="button" data-drp-preset="month" class="px-1.5 py-1.5 rounded-lg bg-stone-100 hover:bg-orange-50 hover:text-[#f97316] text-stone-700 transition-colors cursor-pointer">Bulan Ini</button>
            <button type="button" data-drp-preset="clear" class="px-1.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors cursor-pointer">Reset</button>
        </div>

        <!-- Selection Hint -->
        <div data-drp-hint class="text-[11px] text-center font-medium text-stone-500 bg-stone-50 rounded-xl px-2.5 py-1.5 border border-stone-100">
            Klik 1 tanggal, atau pilih awal &amp; akhir
        </div>

        <!-- Day Names -->
        <div class="grid grid-cols-7 text-center text-[10px] font-bold text-stone-400 uppercase">
            <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
        </div>

        <!-- Calendar Days Grid -->
        <div data-drp-days class="grid grid-cols-7 gap-y-1 text-center text-xs"></div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
            <button type="button" data-drp-cancel class="px-3 py-1.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-600 text-xs font-bold transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" data-drp-apply class="px-3.5 py-1.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-colors shadow-xs cursor-pointer">
                Terapkan
            </button>
        </div>
    </div>
</div>

@once
<script>
(function () {
    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const MONTHS_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    const toIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    const parseIso = (iso) => {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return null;
        const [y, m, d] = iso.split('-').map(Number);
        return new Date(y, m - 1, d);
    };
    const formatShort = (iso) => {
        const d = parseIso(iso);
        if (!d) return '';
        return `${d.getDate()} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}`;
    };

    let openPickerInstance = null;

    function initDateRangePicker(root) {
        if (root.dataset.drpReady === '1') return;
        root.dataset.drpReady = '1';

        const trigger = root.querySelector('[data-drp-trigger]');
        const labelEl = root.querySelector('[data-drp-label]');
        const clearInline = root.querySelector('[data-drp-clear-inline]');
        const chevron = root.querySelector('[data-drp-chevron]');
        const backdrop = root.querySelector('[data-drp-backdrop]');
        const popover = root.querySelector('[data-drp-popover]');
        const monthTitle = root.querySelector('[data-drp-month-title]');
        const daysGrid = root.querySelector('[data-drp-days]');
        const hintEl = root.querySelector('[data-drp-hint]');
        const startInput = root.querySelector('[data-drp-start]');
        const endInput = root.querySelector('[data-drp-end]');
        const autoSubmit = root.dataset.autoSubmit === '1';
        const placeholder = root.dataset.placeholder || 'Pilih tanggal / rentang';

        let tempStart = startInput.value || '';
        let tempEnd = endInput.value || '';
        let viewDate = parseIso(tempStart || tempEnd) || new Date();
        viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth(), 1);

        function updateTriggerUI() {
            const s = startInput.value || '';
            const e = endInput.value || '';
            const hasVal = !!(s || e);
            let text = placeholder;
            if (s && e && s !== e) text = `${formatShort(s)} – ${formatShort(e)}`;
            else if (s || e) text = formatShort(s || e);

            if (labelEl) labelEl.textContent = text;
            if (clearInline) {
                clearInline.classList.toggle('hidden', !hasVal);
                clearInline.classList.toggle('inline-flex', hasVal);
            }
            if (chevron) {
                chevron.classList.toggle('hidden', hasVal);
                chevron.classList.toggle('block', !hasVal);
            }
            trigger.classList.toggle('border-[#f97316]', hasVal);
            trigger.classList.toggle('bg-orange-50/40', hasVal);
            trigger.classList.toggle('text-[#131b2e]', hasVal);
            trigger.classList.toggle('font-bold', hasVal);
            trigger.classList.toggle('border-stone-200', !hasVal);
            trigger.classList.toggle('bg-stone-50', !hasVal);
            trigger.classList.toggle('text-stone-600', !hasVal);
            trigger.classList.toggle('font-medium', !hasVal);
        }

        function updateHint() {
            if (!hintEl) return;
            if (tempStart && tempEnd && tempStart !== tempEnd) {
                hintEl.textContent = `${formatShort(tempStart)} – ${formatShort(tempEnd)}`;
            } else if (tempStart) {
                hintEl.textContent = `1 hari: ${formatShort(tempStart)} (atau pilih tanggal akhir)`;
            } else {
                hintEl.textContent = 'Klik 1 tanggal, atau pilih awal & akhir';
            }
        }

        function renderCalendar() {
            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();
            monthTitle.textContent = `${MONTHS_ID[month]} ${year}`;
            daysGrid.innerHTML = '';

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const todayIso = toIso(new Date());

            for (let i = 0; i < firstDay; i++) {
                daysGrid.appendChild(document.createElement('span'));
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const iso = toIso(new Date(year, month, day));
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(day);
                btn.dataset.iso = iso;

                const isStart = tempStart && iso === tempStart;
                const isEnd = tempEnd && iso === tempEnd;
                const inRange = tempStart && tempEnd && iso > tempStart && iso < tempEnd;
                const isToday = iso === todayIso;

                let cls = 'h-8 w-full flex items-center justify-center text-xs transition-colors cursor-pointer ';
                if (isStart || isEnd) {
                    cls += 'bg-[#f97316] text-white font-bold rounded-lg shadow-xs ';
                } else if (inRange) {
                    cls += 'bg-orange-100 text-orange-900 font-semibold rounded-none ';
                } else {
                    cls += 'text-stone-700 hover:bg-orange-50 hover:text-[#f97316] rounded-lg ';
                    if (isToday) cls += 'ring-1 ring-[#f97316]/60 font-bold ';
                }
                btn.className = cls;

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (!tempStart || (tempStart && tempEnd)) {
                        tempStart = iso;
                        tempEnd = '';
                    } else if (iso === tempStart) {
                        tempEnd = iso;
                    } else if (iso < tempStart) {
                        tempEnd = tempStart;
                        tempStart = iso;
                    } else {
                        tempEnd = iso;
                    }
                    renderCalendar();
                    updateHint();
                });

                daysGrid.appendChild(btn);
            }
            updateHint();
        }

        function positionDesktopPopover() {
            if (window.innerWidth < 640) {
                popover.style.top = '';
                popover.style.left = '';
                popover.style.right = '';
                return;
            }
            const margin = 12;
            const gap = 8;
            const triggerRect = trigger.getBoundingClientRect();
            const popRect = popover.getBoundingClientRect();
            const popW = popRect.width || 304;
            const popH = popRect.height || 360;

            let left = triggerRect.left;
            if (left + popW > window.innerWidth - margin) {
                left = triggerRect.right - popW;
            }
            left = Math.max(margin, Math.min(left, window.innerWidth - popW - margin));

            let top = triggerRect.bottom + gap;
            if (top + popH > window.innerHeight - margin && triggerRect.top - gap - popH >= margin) {
                top = triggerRect.top - popH - gap;
            } else {
                top = Math.max(margin, Math.min(top, window.innerHeight - popH - margin));
            }

            popover.style.left = `${Math.round(left)}px`;
            popover.style.top = `${Math.round(top)}px`;
            popover.style.right = 'auto';
        }

        function ensurePortaled() {
            if (backdrop && backdrop.parentNode !== document.body) {
                document.body.appendChild(backdrop);
            }
            if (popover.parentNode !== document.body) {
                document.body.appendChild(popover);
            }
        }

        function open() {
            if (openPickerInstance && openPickerInstance !== api) {
                openPickerInstance.close();
            }
            ensurePortaled();
            tempStart = startInput.value || '';
            tempEnd = endInput.value || '';
            const base = parseIso(tempStart || tempEnd) || new Date();
            viewDate = new Date(base.getFullYear(), base.getMonth(), 1);
            renderCalendar();

            popover.classList.remove('hidden');
            if (backdrop) backdrop.classList.remove('hidden');
            trigger.setAttribute('aria-expanded', 'true');
            positionDesktopPopover();
            openPickerInstance = api;
        }

        function close() {
            popover.classList.add('hidden');
            if (backdrop) backdrop.classList.add('hidden');
            trigger.setAttribute('aria-expanded', 'false');
            if (openPickerInstance === api) openPickerInstance = null;
        }

        function commitAndSubmit(s, e) {
            startInput.value = s;
            endInput.value = e;
            updateTriggerUI();
            close();
            if (autoSubmit && root.closest('form')) {
                const form = root.closest('form');
                const legacySingle = form.querySelector('input[name="booking_date"]');
                if (legacySingle) legacySingle.remove();
                const presetInput = form.querySelector('input[name="date_preset"]');
                if (presetInput) presetInput.remove();
                form.submit();
            }
        }

        const api = { root, popover, close, reposition: positionDesktopPopover };

        trigger.addEventListener('click', (e) => {
            if (e.target.closest('[data-drp-clear-inline]')) return;
            if (popover.classList.contains('hidden')) open();
            else close();
        });

        if (clearInline) {
            clearInline.addEventListener('click', (e) => {
                e.stopPropagation();
                commitAndSubmit('', '');
            });
            clearInline.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    e.stopPropagation();
                    commitAndSubmit('', '');
                }
            });
        }

        popover.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        if (backdrop) backdrop.addEventListener('click', close);
        popover.querySelector('[data-drp-prev]').addEventListener('click', () => {
            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() - 1, 1);
            renderCalendar();
            positionDesktopPopover();
        });
        popover.querySelector('[data-drp-next]').addEventListener('click', () => {
            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() + 1, 1);
            renderCalendar();
            positionDesktopPopover();
        });
        popover.querySelector('[data-drp-cancel]').addEventListener('click', close);
        popover.querySelector('[data-drp-apply]').addEventListener('click', () => {
            const finalStart = tempStart;
            const finalEnd = tempEnd || tempStart;
            commitAndSubmit(finalStart, finalEnd);
        });

        popover.querySelectorAll('[data-drp-preset]').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.drpPreset;
                const now = new Date();
                if (type === 'clear') {
                    tempStart = '';
                    tempEnd = '';
                } else if (type === 'today') {
                    tempStart = toIso(now);
                    tempEnd = tempStart;
                } else if (type === '7d') {
                    const past = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6);
                    tempStart = toIso(past);
                    tempEnd = toIso(now);
                } else if (type === 'month') {
                    tempStart = toIso(new Date(now.getFullYear(), now.getMonth(), 1));
                    tempEnd = toIso(new Date(now.getFullYear(), now.getMonth() + 1, 0));
                }
                const target = parseIso(tempStart) || now;
                viewDate = new Date(target.getFullYear(), target.getMonth(), 1);
                renderCalendar();
            });
        });

        updateTriggerUI();
    }

    function initAllDateRangePickers() {
        document.querySelectorAll('[data-drp]').forEach(initDateRangePicker);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAllDateRangePickers);
    } else {
        initAllDateRangePickers();
    }

    document.addEventListener('click', (e) => {
        if (!e.target || !e.target.isConnected) return;
        if (openPickerInstance && !openPickerInstance.root.contains(e.target) && !openPickerInstance.popover.contains(e.target)) {
            openPickerInstance.close();
        }
    });

    window.addEventListener('resize', () => {
        if (openPickerInstance) openPickerInstance.reposition();
    });

    window.addEventListener('scroll', () => {
        if (openPickerInstance) openPickerInstance.reposition();
    }, true);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && openPickerInstance) {
            openPickerInstance.close();
        }
    });
})();
</script>
@endonce
