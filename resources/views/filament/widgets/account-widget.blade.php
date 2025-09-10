<x-filament-widgets::widget class="fi-account-widget">
    <div class="flex items-center gap-x-3">
        <div class="flex-1">
            <h2 class="grid flex-1 text-base font-semibold leading-6 text-gray-950 dark:text-white">
                {{ __('filament-panels::widgets/account-widget.welcome', ['user' => $user->name]) }}
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ $user->email }}
            </p>
        </div>

        @if ($user instanceof \Filament\Models\Contracts\HasAvatar)
            <x-filament-panels::avatar.user :user="$user" class="h-10 w-10" />
        @endif
    </div>
</x-filament-widgets::widget>
