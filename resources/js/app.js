import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

// Livewire ships with Alpine out of the box. Importing both from the same
// bundle (instead of a second npm copy of Alpine) is what makes $wire,
// $wire.entangle() and all x-on/x-show handlers work.
window.Alpine = Alpine;

Livewire.start();
