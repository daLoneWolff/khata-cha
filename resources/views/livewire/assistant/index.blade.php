<div class="space-y-6" x-data="assistantDemo()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">AI Record Assistant <span class="badge-info ml-1">Demo</span></h1>
            <p class="text-text-secondary mt-1">Upload bills or records, describe what you want in plain words.</p>
        </div>
        <!-- <a href="{{ route('dashboard') }}" class="btn-secondary">Back to Dashboard</a> -->
    </div>

    <!-- ============ STEP: CHAT ============ -->
    <template x-if="step === 'chat'">
        <div class="bg-surface border border-border rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                </div>
                <div>
                    <p class="text-base font-semibold text-text-primary">AI Record Assistant</p>
                    <p class="text-xs text-text-muted flex items-center gap-1.5"><span class="inline-block w-2 h-2 rounded-full bg-success"></span>Online</p>
                </div>
            </div>

            <div class="p-5 space-y-4 min-h-[320px] max-h-[52vh] overflow-y-auto" x-ref="chatScroll">
                <template x-if="!messages.length">
                    <div class="text-center py-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-primary-vlight flex items-center justify-center">
                            <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                        </div>
                        <p class="text-base font-semibold text-text-primary mt-3">Snap a bill, describe it, done.</p>
                        <p class="text-sm text-text-secondary mt-1 mb-4">Try one of these to see the demo flow:</p>
                        <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-2">
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="sendSuggestion(s)" class="px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary hover:border-primary hover:text-primary transition-colors" x-text="s"></button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-for="(m, i) in messages" :key="i">
                    <div>
                        <template x-if="m.role === 'user'">
                            <div class="flex justify-end">
                                <div class="max-w-[85%] sm:max-w-[70%] bg-primary-vlight border border-primary/20 rounded-2xl rounded-br-md px-4 py-3">
                                    <p class="text-sm text-text-primary whitespace-pre-line" x-text="m.text"></p>
                                    <template x-if="m.files && m.files.length">
                                        <div class="flex flex-wrap gap-1.5 mt-2">
                                            <template x-for="f in m.files" :key="f">
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-surface border border-border rounded-md text-xs text-text-secondary">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20 7.5" /></svg>
                                                    <span x-text="f"></span>
                                                </span>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="m.role === 'assistant'">
                            <div class="flex justify-start">
                                <div class="max-w-[85%] sm:max-w-[70%] bg-surface border border-border rounded-2xl rounded-bl-md px-4 py-3 shadow-sm">
                                    <p class="text-sm text-text-primary whitespace-pre-line" x-text="m.text"></p>
                                    <template x-if="m.summary && m.summary.length">
                                        <ul class="mt-2 space-y-1 text-sm text-text-secondary">
                                            <template x-for="line in m.summary" :key="line">
                                                <li class="flex items-start gap-2"><span class="text-success mt-0.5">✓</span><span x-text="line"></span></li>
                                            </template>
                                        </ul>
                                    </template>
                                    <template x-if="m.action">
                                        <button type="button" @click="step = 'review'" class="btn-primary text-sm mt-3">Review purchase draft</button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="processing">
                    <div class="flex justify-start">
                        <div class="bg-surface border border-border rounded-2xl rounded-bl-md px-4 py-3 shadow-sm flex items-center gap-3">
                            <span class="flex gap-1">
                                <span class="w-2 h-2 rounded-full bg-primary animate-bounce" style="animation-delay: 0ms;"></span>
                                <span class="w-2 h-2 rounded-full bg-primary animate-bounce" style="animation-delay: 150ms;"></span>
                                <span class="w-2 h-2 rounded-full bg-primary animate-bounce" style="animation-delay: 300ms;"></span>
                            </span>
                            <span class="text-sm text-text-secondary" x-text="statusText"></span>
                        </div>
                    </div>
                </template>
            </div>

            <div class="px-4 py-3 border-t border-border bg-surface-2/40">
                <template x-if="pendingFiles.length">
                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <template x-for="(f, i) in pendingFiles" :key="f">
                            <span class="inline-flex items-center gap-1.5 pl-2 pr-1 py-1 bg-surface border border-border rounded-lg text-xs text-text-primary">
                                <span class="max-w-[140px] truncate" x-text="f"></span>
                                <button type="button" @click="pendingFiles.splice(i, 1)" class="p-0.5 rounded hover:bg-danger-bg text-text-muted hover:text-danger" :aria-label="'Remove ' + f">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </span>
                        </template>
                    </div>
                </template>
                <div class="flex items-center gap-2">
                    <button type="button" @click="$refs.fileInput.click()" class="p-2.5 rounded-lg border border-border bg-surface text-text-secondary hover:text-primary hover:border-primary transition-colors shrink-0" aria-label="Attach bills or records" title="Attach bills or records">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    </button>
                    <input type="file" x-ref="fileInput" class="hidden" accept="image/*,.pdf" multiple @change="addFiles($event)">
                    <input type="text" x-model="draft" @keydown.enter="send()" placeholder="Describe what to record..." class="flex-1 min-w-0 px-3 py-2.5 bg-surface border border-border rounded-lg text-sm text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    <button type="button" @click="send()" :disabled="!draft.trim() && !pendingFiles.length" class="btn-primary px-4 py-2.5 shrink-0 disabled:opacity-40" aria-label="Send message">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                    </button>
                </div>
                <p class="text-xs text-text-muted mt-1.5">Photos, PDFs, or handwritten pages — JPG, PNG, PDF. You can also snap a photo with your camera.</p>
            </div>
        </div>
    </template>

    <!-- ============ STEP: REVIEW ============ -->
    <template x-if="step === 'review'">
        <div class="space-y-6">
            <div class="bg-info-bg/60 border border-info/30 rounded-xl px-4 py-3 flex items-start gap-3">
                <svg class="w-5 h-5 text-info shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-sm text-text-primary"><span class="font-semibold">Sample extracted data from bill-inv1042.jpg</span> — please review every value before confirming. Nothing has been saved.</p>
            </div>

            <div class="bg-surface border border-border rounded-xl p-5">
                <h3 class="text-base font-semibold text-text-primary mb-4">Supplier</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-text-primary mb-1">Supplier <span class="text-danger">*</span></label>
                        <select x-model="supplier" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                            <option>ABC Distributors</option>
                            <option>Sharma Wholesale</option>
                            <option>Everest Trading</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-text-primary mb-1">Purchase Date</label>
                        <input type="date" x-model="docDate" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>
                <p class="text-xs text-text-muted mt-3">Source bill: <span class="font-medium text-text-secondary">INV-1042</span> (shown for reference only — bill numbers are not stored by purchases).</p>
            </div>

            <div class="bg-surface border border-border rounded-xl p-5">
                <h3 class="text-base font-semibold text-text-primary mb-1">Purchase Items</h3>
                <p class="text-sm text-text-secondary mb-4">Prices are prefilled from the bill — you may change them for this draft.</p>
                <template x-if="unknownCount > 0">
                    <div class="bg-warning-bg/60 border border-warning/30 rounded-lg px-4 py-2.5 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-warning shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <p class="text-sm text-text-primary"><span x-text="unknownCount"></span> item(s) are not in your catalog — map or remove them before confirming.</p>
                    </div>
                </template>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-surface-2">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                                <th class="px-4 py-2 w-16"><span class="sr-only">Remove</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <template x-for="(line, i) in lines" :key="i">
                                <tr>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-medium text-text-primary" x-text="line.name"></p>
                                        <template x-if="!line.known">
                                            <span class="badge-warning mt-1">Not in catalog</span>
                                        </template>
                                        <template x-if="line.known">
                                            <p class="text-xs text-text-muted" x-text="line.code"></p>
                                        </template>
                                    </td>
                                    <td class="px-4 py-3"><input type="number" x-model.number="line.qty" @input="recalc()" min="0" step="any" class="w-24 px-2 py-1 border border-border rounded-lg text-sm"></td>
                                    <td class="px-4 py-3"><input type="text" x-model="line.unit" class="w-20 px-2 py-1 border border-border rounded-lg text-sm"></td>
                                    <td class="px-4 py-3"><input type="number" x-model.number="line.price" @input="recalc()" min="0" step="any" class="w-28 px-2 py-1 border border-border rounded-lg text-sm"></td>
                                    <td class="px-4 py-3 text-sm text-text-primary font-medium whitespace-nowrap" x-text="fmt(line.qty * line.price)"></td>
                                    <td class="px-4 py-3"><button type="button" @click="lines.splice(i, 1); recalc()" class="text-danger hover:underline text-sm">Remove</button></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-surface border border-border rounded-xl p-5">
                <h3 class="text-base font-semibold text-text-primary mb-4">Draft Summary</h3>
                <div class="flex flex-col xl:flex-row gap-4">
                    <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                            <p class="text-xs text-text-muted">Total</p>
                            <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(total)"></p>
                        </div>
                        <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                            <p class="text-xs text-text-muted">Paid</p>
                            <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(paid)"></p>
                        </div>
                        <div class="rounded-lg bg-danger-bg/60 px-4 py-3">
                            <p class="text-xs text-text-muted">Outstanding</p>
                            <p class="text-base font-semibold text-danger tabular-nums mt-0.5" x-text="fmt(total - paid)"></p>
                        </div>
                        <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                            <p class="text-xs text-text-muted">Due Date</p>
                            <input type="date" x-model="dueDate" class="mt-0.5 w-full bg-transparent text-base font-semibold text-text-primary focus:outline-none">
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row xl:flex-col gap-2 xl:w-60 shrink-0 xl:justify-center">
                        <button type="button" @click="step = 'success'" class="btn-primary w-full text-center">Confirm demo record</button>
                        <button type="button" @click="step = 'chat'" class="btn-secondary w-full text-center">Back to assistant</button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- ============ STEP: SUCCESS ============ -->
    <template x-if="step === 'success'">
        <div class="bg-surface border border-border rounded-xl p-6 sm:p-8 text-center max-w-xl mx-auto">
            <div class="w-14 h-14 mx-auto rounded-full bg-success-bg flex items-center justify-center">
                <svg class="w-7 h-7 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <h2 class="text-xl font-bold text-text-primary mt-4">Demo purchase prepared successfully</h2>
            <p class="text-sm text-text-secondary mt-1">This is a UI demo — <span class="font-medium text-text-primary">no real record was saved</span>.</p>
            <div class="mt-5 rounded-lg bg-surface-2/70 px-4 py-3 text-left text-sm space-y-1">
                <p class="flex justify-between"><span class="text-text-secondary">Supplier</span><span class="font-medium text-text-primary" x-text="supplier"></span></p>
                <p class="flex justify-between"><span class="text-text-secondary">Items</span><span class="font-medium text-text-primary" x-text="lines.length + ' lines'"></span></p>
                <p class="flex justify-between"><span class="text-text-secondary">Total</span><span class="font-medium text-text-primary" x-text="fmt(total)"></span></p>
                <p class="flex justify-between"><span class="text-text-secondary">Source bill</span><span class="font-medium text-text-primary">INV-1042</span></p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 mt-6">
                <button type="button" @click="resetAll()" class="btn-secondary flex-1">Back to chat</button>
                <a href="{{ route('purchases.index') }}" class="btn-primary flex-1 text-center">View purchases</a>
            </div>
        </div>
    </template>
</div>

<script>
function assistantDemo() {
    return {
        step: 'chat',
        draft: '',
        pendingFiles: [],
        messages: [],
        processing: false,
        statusText: '',
        suggestions: [
            'Record this supplier bill as a purchase',
            'Add this expense from a receipt',
            'Settle dues from this ledger photo',
        ],
        supplier: 'ABC Distributors',
        docDate: '2026-10-06',
        dueDate: '2026-10-13',
        paid: 0,
        lines: [
            { name: 'Wai Wai Noodles', code: 'NOD-001', qty: 10, unit: 'BOX', price: 2000, known: true },
            { name: 'Basmati Rice 25kg', code: 'RIC-001', qty: 5, unit: 'BAG', price: 3200, known: true },
            { name: 'Everest Masala 500g', code: '', qty: 12, unit: 'PCS', price: 85, known: false },
        ],
        get total() { return this.lines.reduce(function (s, l) { return s + (Number(l.qty) || 0) * (Number(l.price) || 0); }, 0); },
        get unknownCount() { return this.lines.filter(function (l) { return !l.known; }).length; },
        fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN'); },
        recalc() {},
        addFiles(e) {
            const names = Array.from(e.target.files || []).map(function (f) { return f.name; });
            const self = this;
            names.forEach(function (n) { if (self.pendingFiles.indexOf(n) === -1) self.pendingFiles.push(n); });
            e.target.value = '';
        },
        scrollDown() {
            const self = this;
            setTimeout(function () { if (self.$refs.chatScroll) self.$refs.chatScroll.scrollTop = self.$refs.chatScroll.scrollHeight; }, 50);
        },
        sendSuggestion(s) { this.draft = s; this.send(); },
        send() {
            const text = this.draft.trim();
            if (!text && !this.pendingFiles.length) return;
            this.messages.push({ role: 'user', text: text || '(attached files only)', files: this.pendingFiles.slice() });
            const hadFiles = this.pendingFiles.length > 0;
            const wantsPurchase = /purchase|bill|supplier|stock/i.test(text);
            this.draft = '';
            this.pendingFiles = [];
            this.processing = true;
            this.statusText = hadFiles ? 'Reading bill-inv1042.jpg…' : 'Thinking…';
            const self = this;
            this.scrollDown();
            setTimeout(function () {
                self.statusText = 'Extracting items and totals…';
                self.scrollDown();
            }, 1100);
            setTimeout(function () {
                self.processing = false;
                if (hadFiles && (wantsPurchase || !text)) {
                    self.messages.push({
                        role: 'assistant',
                        text: 'I read bill INV-1042 from ABC Distributors dated 6 Oct 2026. Here is what I found — review it before anything is recorded:',
                        summary: [
                            '10 BOX Wai Wai Noodles — NPR 20,000',
                            '5 BAG Basmati Rice 25kg — NPR 16,000',
                            '12 PCS Everest Masala 500g — NPR 1,020 (not in your catalog)',
                            'Total NPR 37,020 · Unpaid, due 13 Oct 2026',
                        ],
                        action: true,
                    });
                } else if (wantsPurchase && !hadFiles) {
                    self.messages.push({
                        role: 'assistant',
                        text: 'I can prepare that purchase for you. Attach the supplier bill — a photo, scan, or PDF — and send it with your message.',
                        summary: [],
                        action: false,
                    });
                } else {
                    self.messages.push({
                        role: 'assistant',
                        text: 'This demo walks through supplier bills end to end. Attach a supplier bill and ask me to record it as a purchase to see the full flow.',
                        summary: [],
                        action: false,
                    });
                }
                self.scrollDown();
            }, 2300);
        },
        resetAll() {
            this.step = 'chat';
            this.messages = [];
            this.draft = '';
            this.pendingFiles = [];
            this.processing = false;
        },
    };
}
</script>

