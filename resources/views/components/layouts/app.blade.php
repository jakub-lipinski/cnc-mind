<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        @persist('toast')
            <flux:toast />
        @endpersist
    </flux:main>
</x-layouts.app.sidebar>
