<div x-data="{ items: [] }"
     @toast.window="const id = Date.now(); items.push({ id, text: $event.detail }); setTimeout(() => items = items.filter(i => i.id !== id), 3500)"
     class="fixed bottom-4 right-4 z-[60] space-y-2 w-80">
    <template x-for="item in items" :key="item.id">
        <div x-transition class="rounded-lg bg-stone-900 text-white text-sm px-4 py-3 shadow-lg flex gap-2">
            <svg class="h-5 w-5 text-brand-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg>
            <span x-text="item.text"></span>
        </div>
    </template>
</div>
