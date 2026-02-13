<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-indigo-50 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-md flex-col gap-6">
                <!-- Logo and Brand -->
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 font-medium" wire:navigate>
                    <x-logo/>
                    <x-logo-text/>
                </a>

                <!-- Auth Card -->
                <div class="flex flex-col gap-6">
                    <div class="rounded-2xl border border-purple-100 bg-white shadow-xl shadow-purple-100/50 backdrop-blur-sm">
                        <div class="px-8 py-10">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
