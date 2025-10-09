<div class="flex flex-row items-center justify-between w-full">
    <div class="flex flex-row items-center justify-center gap-2">
        <x-filament::button onclick="window.location='/transactions'"
            class="px-2 w-12 h-12 bg-primary text-white rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 9V5.25A2.25 2.25 0 0 1 13.5 3h4.5A2.25 2.25 0 0 1 20.25 5.25v13.5A2.25 2.25 0 0 1 18 21h-4.5a2.25 2.25 0 0 1-2.25-2.25V15m-8.25-3h12.75m0 0-3-3m3 3-3 3" />
            </svg>
        </x-filament::button>
        <x-filament::button id="full-screen"
            class="px-2 w-12 h-12 bg-primary text-white items-center flex rounded-lg">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
            </svg>
        </x-filament::button>
    </div>

</div>