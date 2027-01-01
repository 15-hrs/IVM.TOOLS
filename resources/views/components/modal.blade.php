@props(['name', 'title'])
<div x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <button type="button" class="button button-outline" x-on:click="open = true">{{ $trigger }}</button>
    <div x-cloak x-show="open" class="modal-backdrop" x-on:click.self="open = false">
        <section class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="{{ $name }}-title">
            <div class="modal-heading"><h2 id="{{ $name }}-title">{{ $title }}</h2><button class="icon-button" type="button" x-on:click="open = false" aria-label="Close dialog">×</button></div>
            {{ $slot }}
        </section>
    </div>
</div>
