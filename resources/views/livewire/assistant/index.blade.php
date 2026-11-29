<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">AI Record Assistant</h1>
            <p class="text-text-secondary mt-1">Attach a supplier bill, describe it, then review before anything is saved.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-secondary">Back to Dashboard</a>
    </div>

    @if (! $assistantEnabled)
        <div class="rounded-lg border border-warning bg-warning-bg px-4 py-3 text-sm text-warning">
            The AI Record Assistant is currently disabled. Ask the shop owner to set <code>ASSISTANT_ENABLED=true</code> in <code>.env</code>.
        </div>
    @endif

    @if ($assistantEnabled && ! $geminiConfigured)
        <div class="rounded-lg border border-warning bg-warning-bg px-4 py-3 text-sm text-warning">
            AI is not configured yet. Add <code>GEMINI_API_KEY</code> to your <code>.env</code> and clear the config cache with <code>php artisan config:clear</code>.
        </div>
    @endif

    @if ($errorMessage !== '')
        <div class="rounded-lg border border-danger bg-danger-bg px-4 py-3 text-sm text-danger">{{ $errorMessage }}</div>
    @endif

    {{-- ============ CHAT ============ --}}
    @if ($step === 'chat')
        <div class="bg-surface border border-border rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                </div>
                <div>
                    <p class="text-base font-semibold text-text-primary">Purchase bill assistant</p>
                    <p class="text-xs text-text-muted">Gemini Vision reads the bill · you confirm the purchase</p>
                </div>
            </div>

            <div class="p-5 space-y-4 min-h-[300px] max-h-[52vh] overflow-y-auto">
                @if ($conversation === [])
                    <div class="text-center py-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-primary-vlight flex items-center justify-center">
                            <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                        </div>
                        <p class="text-base font-semibold text-text-primary mt-3">Snap a supplier bill and I'll prepare a purchase draft.</p>
                        <p class="text-sm text-text-secondary mt-1">Nothing is saved until you review and confirm.</p>
                    </div>
                @endif

                @foreach ($conversation as $index => $entry)
                    @if ($entry['role'] === 'user')
                        <div wire:key="message-{{ $index }}" class="flex justify-end">
                            <div class="max-w-[85%] sm:max-w-[70%] bg-primary-vlight border border-primary/20 rounded-2xl rounded-br-md px-4 py-3">
                                <p class="text-sm text-text-primary whitespace-pre-line">{{ $entry['text'] }}</p>
                                @if (! empty($entry['files']))
                                    <div class="flex flex-wrap gap-1.5 mt-2">
                                        @foreach ($entry['files'] as $fileIndex => $file)
                                            <span wire:key="file-{{ $index }}-{{ $fileIndex }}" class="inline-flex items-center gap-1 px-2 py-1 bg-surface border border-border rounded-md text-xs text-text-secondary">{{ $file }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div wire:key="message-{{ $index }}" class="flex justify-start">
                            <div class="max-w-[85%] sm:max-w-[70%] bg-surface-2 border border-border rounded-2xl rounded-bl-md px-4 py-3 shadow-sm">
                                <p class="text-sm text-text-primary whitespace-pre-line">{{ $entry['text'] }}</p>
                                @if (! empty($entry['draft_id']))
                                    <button type="button" wire:click="openDraft({{ $entry['draft_id'] }})" class="btn-primary mt-3 px-3 py-1.5 text-xs">Review purchase draft</button>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach

                <div wire:loading wire:target="send" class="text-sm text-text-muted">Reading the bill… this can take a few seconds.</div>
            </div>

            <form wire:submit="send" class="border-t border-border p-4">
                @error('uploads') <p class="text-sm text-danger mb-2">{{ $message }}</p> @enderror
                @error('uploads.*') <p class="text-sm text-danger mb-2">{{ $message }}</p> @enderror

                @if ($uploads !== [])
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach ($uploads as $index => $upload)
                            <span wire:key="upload-{{ $index }}" class="inline-flex items-center gap-2 px-2 py-1 bg-surface-2 border border-border rounded-md text-xs text-text-secondary">
                                {{ $upload->getClientOriginalName() }}
                                <button type="button" wire:click="removeUpload({{ $index }})" class="text-danger hover:underline" aria-label="Remove attachment">&times;</button>
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="flex items-end gap-2">
                    <label for="assistant-files" class="w-10 h-10 shrink-0 rounded-lg border border-border flex items-center justify-center text-xl text-text-secondary hover:border-primary hover:text-primary cursor-pointer" title="Attach bill photos" aria-label="Attach bill photos">+</label>
                    <input id="assistant-files" type="file" wire:model="uploads" multiple accept="image/*" class="hidden">
                    <textarea wire:model="message" rows="1" placeholder="Describe this bill (optional)…" class="flex-1 px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    <button type="submit" class="btn-primary px-4 py-2" wire:loading.attr="disabled">Send</button>
                </div>
                <p class="text-xs text-text-muted mt-2">JPG, PNG, WebP or HEIC images · up to {{ round((int) config('assistant.upload.max_kb') / 1024) }} MB each · maximum {{ (int) config('assistant.upload.max_files') }} images.</p>
            </form>
        </div>

        @if ($drafts->isNotEmpty())
            <div class="bg-surface border border-border rounded-xl p-5">
                <h2 class="text-sm font-semibold text-text-primary mb-3">Recent drafts</h2>
                <div class="space-y-2">
                    @foreach ($drafts as $draft)
                        <div wire:key="draft-{{ $draft->id }}" class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-text-secondary truncate">{{ $draft->source_filename ?: 'Bill' }} <span class="text-text-muted">· {{ $draft->created_at->diffForHumans() }}</span></span>
                            <span class="badge-{{ $draft->status === 'saved' ? 'success' : ($draft->status === 'failed' ? 'danger' : 'info') }}">{{ ucfirst($draft->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    {{-- ============ REVIEW ============ --}}
    @if ($step === 'review')
        <form wire:submit="confirmDraft" class="bg-surface border border-border rounded-xl p-5 sm:p-6 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-text-primary">Review extracted purchase</h2>
                    <p class="text-sm text-text-secondary mt-1">AI extracted data — please check every field before saving.</p>
                </div>
                @if (($draftMeta['confidence'] ?? 0) < 0.7)
                    <span class="badge-warning">Low confidence — check carefully</span>
                @else
                    <span class="badge-info">Extracted draft</span>
                @endif
            </div>

            @error('supplier_id') <p class="text-sm text-danger">{{ $message }}</p> @enderror
            @error('lines') <p class="text-sm text-danger">{{ $message }}</p> @enderror
            @error('lines.*.product_id') <p class="text-sm text-danger">{{ $message }}</p> @enderror
            @error('payment_method_id') <p class="text-sm text-danger">{{ $message }}</p> @enderror

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Supplier</label>
                    <select wire:model="supplier_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                        <option value="">— Choose supplier —</option>
                        @foreach ($suppliers as $supplier)
                            <option wire:key="supplier-{{ $supplier->id }}" value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Bill number</label>
                    <input type="text" wire:model="bill_number" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Bill date</label>
                    <input type="date" wire:model="bill_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                    @error('bill_date') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Due date (if not paid fully)</label>
                    <input type="date" wire:model="due_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                    @error('due_date') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold text-text-primary">Items</h3>
                    <button type="button" wire:click="addLine" class="text-sm text-primary hover:underline">+ Add row</button>
                </div>
                <div class="space-y-3">
                    @foreach ($lines as $index => $line)
                        @php($product = $products->firstWhere('id', $line['product_id']))
                        <div wire:key="line-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-end p-3 rounded-lg bg-surface-2/60 border border-border">
                            <div class="sm:col-span-4">
                                <label class="block text-xs text-text-secondary mb-1">Product @if(! $line['matched'])<span class="text-warning">(not matched)</span>@endif</label>
                                <select wire:model="lines.{{ $index }}.product_id" class="w-full px-2 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                                    <option value="">— Choose product —</option>
                                    @foreach ($products as $option)
                                        <option wire:key="product-{{ $index }}-{{ $option->id }}" value="{{ $option->id }}">{{ $option->name }} ({{ $option->item_code }})</option>
                                    @endforeach
                                </select>
                                @if ($line['name'] !== '')
                                    <p class="text-xs text-text-muted mt-1">Bill said: {{ $line['name'] }}</p>
                                @endif
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-text-secondary mb-1">Qty</label>
                                <input type="number" step="any" min="0" wire:model="lines.{{ $index }}.qty" class="w-full px-2 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-text-secondary mb-1">Unit</label>
                                <select wire:model="lines.{{ $index }}.unit_id" class="w-full px-2 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                                    @if ($product)
                                        <option value="{{ $product->primary_unit_id }}">{{ $product->primaryUnit->name }}</option>
                                        @if ($product->secondary_unit_id)
                                            <option value="{{ $product->secondary_unit_id }}">{{ $product->secondaryUnit?->name }}</option>
                                        @endif
                                    @else
                                        <option value="">—</option>
                                    @endif
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-text-secondary mb-1">Unit price</label>
                                <input type="number" step="any" min="0" wire:model="lines.{{ $index }}.unit_price" class="w-full px-2 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                            </div>
                            <div class="sm:col-span-1 text-sm text-text-primary tabular-nums">
                                {{ number_format((float) $line['qty'] * (float) $line['unit_price'], 2) }}
                            </div>
                            <div class="sm:col-span-1">
                                <button type="button" wire:click="removeLine({{ $index }})" class="w-full px-2 py-2 text-sm text-danger hover:bg-danger-bg rounded-lg" aria-label="Remove item">&times;</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Amount already paid (optional)</label>
                    <input type="number" step="any" min="0" wire:model="paid_amount" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Payment method</label>
                    <select wire:model="payment_method_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary">
                        <option value="">— Choose method —</option>
                        @foreach ($paymentMethods as $method)
                            <option wire:key="method-{{ $method->id }}" value="{{ $method->id }}">{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Note</label>
                <textarea wire:model="note" rows="2" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary"></textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
                <p class="text-xs text-text-muted">This will be saved with the normal purchase workflow. Stock and supplier dues will update.</p>
                <div class="flex gap-2">
                    <button type="button" wire:click="discardDraft" class="btn-secondary">Discard</button>
                    <button type="submit" class="btn-primary" wire:loading.attr="disabled">Confirm and save purchase</button>
                </div>
            </div>
        </form>
    @endif

    {{-- ============ SUCCESS ============ --}}
    @if ($step === 'success')
        <div class="bg-surface border border-border rounded-xl p-8 text-center space-y-4">
            <div class="w-14 h-14 mx-auto rounded-full bg-success-bg flex items-center justify-center">
                <svg class="w-7 h-7 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-text-primary">Purchase saved</h2>
                <p class="text-sm text-text-secondary mt-1">Reference {{ $savedReference }} was created and stock was updated.</p>
            </div>
            <div class="flex justify-center gap-2">
                <a href="{{ route('purchases.index') }}" class="btn-secondary">View purchases</a>
                <button type="button" wire:click="startNew" class="btn-primary">Read another bill</button>
            </div>
        </div>
    @endif
</div>
