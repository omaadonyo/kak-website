@props([
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'model' => null,
    'change' => null,
])

<div
    x-data="{
        open: false,
        selected: @js($selected),
        options: @js($options),
        placeholder: @js($placeholder),
        init() {
            $watch('selected', val => {
                if (val && !this.options.find(o => o.value === val || o === val)) {
                    this.selected = this.options.length > 0 ? (this.options[0].value ?? this.options[0]) : null;
                }
            });
        },
        select(value) {
            this.selected = value;
            this.open = false;
            @if($model)
                $wire.set('{{ $model }}', value);
            @endif
        },
        get displayText() {
            if (!this.selected) return this.placeholder;
            const opt = this.options.find(o => (o.value ?? o) === this.selected);
            return opt ? (opt.label ?? opt) : this.placeholder;
        }
    }"
    x-on:click.away="open = false"
    x-on:keydown.escape="open = false"
    class="custom-select"
>
    <button type="button"
            x-on:click="open = !open"
            class="custom-select-trigger"
            :class="open ? 'border-fire ring-1 ring-fire' : ''">
        <span class="truncate" x-text="displayText"></span>
        <flux:icon name="chevron-down" class="size-4 shrink-0 text-zinc-400 transition" ::class="open ? 'rotate-180' : ''" />
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="custom-select-dropdown max-h-60 overflow-y-auto"
         style="display: none;">
        <template x-for="(opt, idx) in options" :key="idx">
            <button type="button"
                    x-on:click="select(opt.value ?? opt)"
                    class="custom-select-option"
                    :data-selected="(opt.value ?? opt) === selected">
                <span x-text="opt.label ?? opt"></span>
                <template x-if="(opt.value ?? opt) === selected">
                    <flux:icon name="check" class="size-4 ml-auto text-fire shrink-0" />
                </template>
            </button>
        </template>
        <template x-if="options.length === 0">
            <div class="px-3 py-2 text-sm text-zinc-400">No options available</div>
        </template>
    </div>

    {{ $slot ?? '' }}
</div>
