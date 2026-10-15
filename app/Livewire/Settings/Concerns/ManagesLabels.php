<?php

namespace App\Livewire\Settings\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\Rule;

/**
 * Shared add / rename / delete behaviour for shop-owned label tables
 * (categories, units, payment methods, expense categories).
 *
 * Deletion is blocked while any usage exists. Historical snapshots keep
 * working because renames never touch transaction records.
 */
trait ManagesLabels
{
    public string $newName = '';

    public $editingId = null;

    public string $editName = '';

    abstract protected function labels(): HasMany;

    protected function usageCount($record): int
    {
        return 0;
    }

    public function add()
    {
        $shop = auth()->user()->shop;

        $this->validate([
            'newName' => [
                'required', 'string', 'max:255',
                Rule::unique($this->labels()->getModel()->getTable(), 'name')->where('shop_id', $shop->id),
            ],
        ], [], ['newName' => 'name']);

        $this->labels()->create(['name' => trim($this->newName)]);
        $this->reset('newName');
    }

    public function startEdit(int $id)
    {
        $record = $this->labels()->findOrFail($id);
        $this->editingId = $record->id;
        $this->editName = $record->name;
    }

    public function cancelEdit()
    {
        $this->reset('editingId', 'editName');
    }

    public function saveEdit()
    {
        $shop = auth()->user()->shop;
        $record = $this->labels()->findOrFail($this->editingId);

        $this->validate([
            'editName' => [
                'required', 'string', 'max:255',
                Rule::unique($record->getTable(), 'name')->where('shop_id', $shop->id)->ignore($record->id),
            ],
        ], [], ['editName' => 'name']);

        $record->update(['name' => trim($this->editName)]);
        $this->reset('editingId', 'editName');
    }

    public function remove(int $id)
    {
        $record = $this->labels()->findOrFail($id);

        if ($this->usageCount($record) > 0) {
            session()->flash('error', 'This entry cannot be deleted because it is used by existing records.');

            return;
        }

        $record->delete();
        session()->flash('success', 'Deleted.');
    }
}
