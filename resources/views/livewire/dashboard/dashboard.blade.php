<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary"><img src="{{ asset('images/Success.svg') }}" alt="" class="mr-2 inline-block h-12 w-12 align-middle">Hi, {{ explode(' ', (string) $userName)[0] }} !</h1>
        </div>
        <div class="flex items-center gap-2 text-sm text-text-muted">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            <span>{{ $todayLabel }}</span>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-3">
        <a href="{{ route('sales.create') }}" class="btn-primary px-2.5 py-1 text-xs" style="background-color: #047857;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Sale
        </a>
        <a href="{{ route('purchases.create') }}" class="btn-primary px-2.5 py-1 text-xs" style="background-color: #0059D6;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            New Purchase
        </a>
        
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="btn-primary px-2.5 py-1 text-xs" style="background-color: #16A34A;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Settle Payment
            </button>
            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 transform -translate-y-1" x-transition:enter-end="opacity-100 transform translate-y-0" class="absolute left-0 top-full mt-2 w-48 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-50" @click.outside="open = false">
                <a href="{{ route('customers.index') }}" class="block px-4 py-2 text-sm text-text-primary hover:bg-surface-2">Customer Payment</a>
                <a href="{{ route('suppliers.index') }}" class="block px-4 py-2 text-sm text-text-primary hover:bg-surface-2">Supplier Payment</a>
            </div>
        </div>
        <a href="{{ route('expenses.create') }}" class="btn-primary px-2.5 py-1 text-xs" style="background-color: #DC2626;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Add Expense
        </a>
        <a href="{{ route('assistant') }}" class="btn-primary px-2.5 py-1 text-xs" style="background-color: #01347B;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
            AI Assistant
            <span class="ml-0.5 rounded bg-surface/25 px-1 text-[10px] leading-4">Demo</span>
        </a>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-sm font-medium text-text-secondary uppercase tracking-wider">Balance : <span class="font-semibold tabular-nums {{ $stats['balance'] < 0 ? 'text-danger' : ($stats['balance'] > 0 ? 'text-success' : 'text-text-primary') }}">{{ $stats['balance'] < 0 ? '-' : '' }}NPR {{ number_format(abs($stats['balance']), 2) }}</span></p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface border border-border rounded-xl p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Today's Sales</p>
                    <p class="text-2xl font-bold text-success mt-1">NPR {{ number_format($stats['today_sales'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-success-bg rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
            </div>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Today's Receivables</p>
                    <p class="text-2xl font-bold text-info mt-1">NPR {{ number_format($stats['receivables'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-info-bg rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-info" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
            </div>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Today's Payables</p>
                    <p class="text-2xl font-bold text-warning mt-1">NPR {{ number_format($stats['payables'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-warning-bg rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
            </div>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-text-secondary">Today's Expenses</p>
                    <p class="text-2xl font-bold text-danger mt-1">NPR {{ number_format($stats['today_expenses'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-danger-bg rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings vs Cost -->
    <div class="relative bg-surface border border-border rounded-xl p-5" x-data="earningsCostChart(@js($chart))">
        <div x-show="!hasData" x-cloak class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-surface/85 text-center rounded-xl px-4">
            <div class="relative flex flex-col items-center justify-center px-8 py-10">
                <svg class="w-44 h-44 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" /></svg>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-lg font-semibold text-text-primary">Financial Overview</h3>
                <p class="text-sm text-text-secondary mt-0.5">
                    <span class="inline-block w-3 h-3 rounded-full mr-2 align-middle" style="background-color:#047857;"></span>Revenue (cash in)
                    <span class="inline-block w-3 h-3 rounded-full ml-4 mr-2 align-middle" style="background-color:#DC2626;"></span>Cost (cash out)
                </p>
            </div>
            <div class="relative">
                <button type="button" @click="rangeOpen = !rangeOpen" class="flex items-center gap-2 px-3 py-1.5 bg-surface border border-border rounded-lg text-sm font-medium text-text-primary hover:bg-surface-2 focus:outline-none focus:ring-2 focus:ring-primary">
                    <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span x-text="range"></span>
                    <svg class="w-4 h-4 text-text-muted transition-transform duration-200" :class="{ 'rotate-180': rangeOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="rangeOpen" x-cloak style="display: none;" @click.outside="rangeOpen = false" class="absolute right-0 top-full mt-1 w-40 bg-surface border border-border rounded-xl shadow-lg overflow-hidden z-20 py-1">
                    <template x-for="opt in ['Daily', 'Weekly', 'Monthly']" :key="opt">
                        <button type="button" @click="range = opt; rangeOpen = false; hoverIdx = -1" class="flex items-center justify-between w-full px-3 py-2 text-sm hover:bg-surface-2" :class="range === opt ? 'font-semibold text-primary' : 'text-text-primary'">
                            <span x-text="opt"></span>
                            <svg x-show="range === opt" class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>
        <div class="relative" wire:ignore @click.outside="hoverIdx = -1">
            <svg viewBox="0 0 720 250" class="w-full h-auto select-none" style="touch-action: manipulation;" @mousemove="hover($event)" @mouseleave="hoverIdx = -1" @touchstart.passive="touch($event)" @touchend="scheduleHide()">
                <defs>
                    <linearGradient id="earnGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#047857" stop-opacity="0.3" />
                        <stop offset="100%" stop-color="#047857" stop-opacity="0" />
                    </linearGradient>
                    <linearGradient id="costGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#DC2626" stop-opacity="0.25" />
                        <stop offset="100%" stop-color="#DC2626" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <g x-html="ticksSvg()"></g>
                <path :d="areaPath('cost')" fill="url(#costGrad)" />
                <path :d="areaPath('earn')" fill="url(#earnGrad)" />
                <path :d="linePath('cost')" fill="none" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path :d="linePath('earn')" fill="none" stroke="#047857" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <g x-html="labelsSvg()"></g>
                <g x-show="hoverIdx >= 0" x-cloak style="display: none;">
                    <line :x1="x(hoverIdx)" :x2="x(hoverIdx)" y1="8" :y2="H" stroke="#64748B" stroke-width="1" stroke-dasharray="4,4" opacity="0.6" />
                    <circle :cx="x(hoverIdx)" :cy="hoverIdx >= 0 ? y(pts.earn[hoverIdx].value) : 0" r="4.5" fill="#047857" stroke="#FFFFFF" stroke-width="2" />
                    <circle :cx="x(hoverIdx)" :cy="hoverIdx >= 0 ? y(pts.cost[hoverIdx].value) : 0" r="4" fill="#DC2626" stroke="#FFFFFF" stroke-width="2" />
                </g>
            </svg>
            <template x-if="hoverIdx >= 0">
                <div class="absolute z-10 pointer-events-none -translate-x-1/2 -translate-y-full bg-[#0F172A] text-white text-xs rounded-lg px-3 py-1.5 whitespace-nowrap" :style="'left: ' + Math.min(88, Math.max(12, x(hoverIdx) / W * 100)) + '%; top: ' + (y(pts.earn[hoverIdx].value) / 250 * 100) + '%;'">
                    <p class="font-semibold" x-text="dateLabel(hoverIdx)"></p>
                    <p><span style="color:#6EE7B7;">●</span> <span x-text="fmt(pts.earn[hoverIdx].value)"></span></p>
                    <p><span style="color:#FCA5A5;">●</span> <span x-text="fmt(pts.cost[hoverIdx].value)"></span></p>
                </div>
            </template>
        </div>
    </div>

    <script>
    function earningsCostChart(chart) {
        chart = chart || { labels: [], earn: [], cost: [] };
        const W = 720, H = 200, padL = 44, padR = 12;
        function mk(vals, labels) { return vals.map(function (v, i) { return { label: labels[i] || '', value: v }; }); }
        const fullEarn = mk(chart.earn, chart.labels), fullCost = mk(chart.cost, chart.labels);
        function smooth(pts, X, Y) {
            const p = pts.map(function (d, i) { return [X(i), Y(d.value)]; });
            let d = 'M ' + p[0][0] + ',' + p[0][1];
            for (let i = 0; i < p.length - 1; i++) {
                const p0 = p[Math.max(0, i - 1)], p1 = p[i], p2 = p[i + 1], p3 = p[Math.min(p.length - 1, i + 2)];
                const c1x = p1[0] + (p2[0] - p0[0]) / 6, c1y = p1[1] + (p2[1] - p0[1]) / 6;
                const c2x = p2[0] - (p3[0] - p1[0]) / 6, c2y = p2[1] - (p3[1] - p1[1]) / 6;
                d += ' C ' + c1x + ',' + c1y + ' ' + c2x + ',' + c2y + ' ' + p2[0] + ',' + p2[1];
            }
            return d;
        }
        return {
            W: W, H: H, padL: padL, padR: padR, range: 'Monthly', rangeOpen: false, hoverIdx: -1,
            get pts() {
                const days = { Daily: 7, Weekly: 14, Monthly: 30 };
                const n = days[this.range] || 30;
                return { earn: fullEarn.slice(-n), cost: fullCost.slice(-n) };
            },
            get max() {
                const all = this.pts.earn.concat(this.pts.cost).map(function (d) { return d.value; });
                const top = all.length ? Math.ceil(Math.max.apply(null, all) * 1.15 / 5000) * 5000 : 0;
                return top > 0 ? top : 1;
            },
            get ticks() {
                const m = this.max;
                return [0, 1, 2, 3].map(function (k) {
                    const v = Math.round(m * k / 3);
                    return { v: v, label: v >= 1000 ? (Math.round(v / 100) / 10) + 'k' : '' + v };
                });
            },
            get labelIdx() {
                const n = this.pts.earn.length;
                if (n <= 7) return this.pts.earn.map(function (_, i) { return i; });
                if (n <= 14) return this.pts.earn.map(function (_, i) { return i; }).filter(function (i) { return i % 2 === 0 || i === n - 1; });
                return [0, 6, 12, 18, 24, 29];
            },
            x(i) { const n = this.pts.earn.length; return padL + i * (W - padL - padR) / Math.max(1, n - 1); },
            y(v) { return H - (v / this.max) * (H - 12) - 4; },
            linePath(key) {
                const pts = this.pts[key];
                const self = this;
                return smooth(pts, function (i) { return self.x(i); }, function (v) { return self.y(v); });
            },
            areaPath(key) {
                const n = this.pts[key].length;
                return this.linePath(key) + ' L ' + this.x(n - 1) + ',' + H + ' L ' + this.x(0) + ',' + H + ' Z';
            },
            dateLabel(i) { return (this.pts.earn[i] && this.pts.earn[i].label) || ''; },
            get hasData() {
                return fullEarn.concat(fullCost).some(function (d) { return d.value > 0; });
            },
            esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); },
            ticksSvg() {
                let s = '';
                const self = this;
                this.ticks.forEach(function (t) {
                    s += '<line x1="' + self.padL + '" x2="' + (self.W - self.padR) + '" y1="' + self.y(t.v) + '" y2="' + self.y(t.v) + '" stroke="#E2E8F0" stroke-width="1" />'
                        + '<text x="' + (self.padL - 8) + '" y="' + (self.y(t.v) + 4) + '" text-anchor="end" font-size="11" fill="#94A3B8">' + self.esc(t.label) + '</text>';
                });
                return s;
            },
            labelsSvg() {
                let s = '';
                const self = this;
                this.labelIdx.forEach(function (d) {
                    s += '<text x="' + self.x(d) + '" y="222" text-anchor="middle" font-size="11" fill="#94A3B8">' + self.esc(self.dateLabel(d)) + '</text>';
                });
                return s;
            },
            hover(e) {
                const rect = e.currentTarget.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width * W;
                const n = this.pts.earn.length;
                let idx = Math.round((px - padL) / (W - padL - padR) * (n - 1));
                this.hoverIdx = Math.max(0, Math.min(n - 1, idx));
            },
            touch(e) {
                const t = e.touches && e.touches[0];
                if (!t) return;
                if (this.hideTimer) { clearTimeout(this.hideTimer); this.hideTimer = null; }
                const rect = e.currentTarget.getBoundingClientRect();
                const px = (t.clientX - rect.left) / rect.width * W;
                const n = this.pts.earn.length;
                let idx = Math.round((px - padL) / (W - padL - padR) * (n - 1));
                this.hoverIdx = Math.max(0, Math.min(n - 1, idx));
            },
            scheduleHide() {
                const self = this;
                if (this.hideTimer) clearTimeout(this.hideTimer);
                this.hideTimer = setTimeout(function () { self.hoverIdx = -1; }, 3000);
            },
            fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN'); },
        };
    }
    </script>

    <!-- Needs Attention -->
    <div class="bg-surface border border-border rounded-xl p-5" x-data="{ showAll: false }">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-text-primary">Needs Attention</h3>
            <button type="button" @click="showAll = !showAll" class="p-2 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Toggle all alerts">
                <svg class="w-5 h-5 transition-transform duration-200" :class="{ 'rotate-180': showAll }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('products.index') }}?status=out_of_stock" class="p-4 bg-danger-bg/50 border border-danger/20 rounded-lg hover:bg-danger-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-danger-bg text-danger rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Out of Stock</p>
                        <p class="text-2xl font-bold text-danger">{{ $needsAttention['out_of_stock'] }}</p>
                        <p class="text-xs text-text-muted">products</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('customers.index') }}?status=overdue" class="p-4 bg-danger-bg/50 border border-danger/20 rounded-lg hover:bg-danger-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-danger-bg text-danger rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Customer Overdue</p>
                        <p class="text-2xl font-bold text-danger">{{ $needsAttention['customer_overdue'] }}</p>
                        <p class="text-xs text-text-muted">customers</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('suppliers.index') }}?status=overdue" class="p-4 bg-danger-bg/50 border border-danger/20 rounded-lg hover:bg-danger-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-danger-bg text-danger rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Supplier Overdue</p>
                        <p class="text-2xl font-bold text-danger">{{ $needsAttention['supplier_overdue'] }}</p>
                        <p class="text-xs text-text-muted">suppliers</p>
                    </div>
                </div>
            </a>
        </div>
        <div x-show="showAll" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="{{ route('products.index') }}?status=low_stock" class="p-4 bg-warning-bg/50 border border-warning/20 rounded-lg hover:bg-warning-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-warning-bg text-warning rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Low Stock</p>
                        <p class="text-2xl font-bold text-warning">{{ $needsAttention['low_stock'] }}</p>
                        <p class="text-xs text-text-muted">products</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('customers.index') }}?status=due" class="p-4 bg-warning-bg/50 border border-warning/20 rounded-lg hover:bg-warning-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-warning-bg text-warning rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Customer Due</p>
                        <p class="text-2xl font-bold text-warning">{{ $needsAttention['customer_due'] }}</p>
                        <p class="text-xs text-text-muted">customers</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('suppliers.index') }}?status=due" class="p-4 bg-warning-bg/50 border border-warning/20 rounded-lg hover:bg-warning-bg transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-warning-bg text-warning rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-text-primary">Supplier Due</p>
                        <p class="text-2xl font-bold text-warning">{{ $needsAttention['supplier_due'] }}</p>
                        <p class="text-xs text-text-muted">suppliers</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-surface border border-border rounded-xl">
        <div class="p-4 border-b border-border flex items-center justify-between">
            <h3 class="text-lg font-semibold text-text-primary">Recent Transactions</h3>
            <a href="{{ route('logs') }}" class="text-sm text-primary hover:underline">View all</a>
        </div>
        <div class="divide-y divide-border">
            @php
                $typeIcons = [
                    'Sale' => ['icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'bg' => 'bg-success-bg text-success'],
                    'Purchase' => ['icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'bg' => 'bg-info-bg text-info'],
                    'Customer Payment' => ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-success-bg text-success'],
                    'Expense' => ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-danger-bg text-danger'],
                    'Stock Addition' => ['icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'bg' => 'bg-primary-light text-primary'],
                ];
                $typeColors = [
                    'Sale' => 'text-success',
                    'Purchase' => 'text-danger',
                    'Customer Payment' => 'text-success',
                    'Expense' => 'text-danger',
                    'Stock Addition' => 'text-primary',
                ];
            @endphp
            @foreach($recentTransactions as $txn)
                @php
                    $iconData = $typeIcons[$txn['type']] ?? ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-primary-light text-primary'];
                    $typeColor = $typeColors[$txn['type']] ?? 'text-primary';
                    $showNegative = in_array($txn['type'], ['Purchase', 'Expense']);
                @endphp
                <a href="{{ $txn['url'] ?? '#' }}" class="block p-4 hover:bg-surface-2 transition-colors flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $iconData['bg'] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconData['icon'] }}" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-text-primary">{{ $txn['type'] }}</p>
                            <p class="text-xs text-text-muted">{{ $txn['ref'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-text-primary {{ $typeColors[$txn['type']] ?? 'text-primary' }}">
                            {{ $showNegative ? '-' : '' }}NPR {{ number_format($txn['amount'], 2) }}
                        </p>
                        <p class="text-xs text-text-muted">{{ $txn['time'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
