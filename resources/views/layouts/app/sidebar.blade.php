<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    {{-- Cambiamos a zinc-950 para el fondo base y usamos flex para que no se encime --}}
    <body class="min-h-screen bg-zinc-50 dark:bg-zinc-950 antialiased flex">
        
        {{-- SIDEBAR: Mantenemos el diseño original pero con bordes definidos --}}
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
            <flux:sidebar.header class="mt-2">
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Plataforma')" class="grid gap-0.5">
                    <flux:sidebar.item icon="squares-2x2" :href="auth()->user()->rol === 'administrador' ? route('dashboardAdmin') : route('dashboard')" :current="request()->routeIs('dashboard*')" wire:navigate>
                        {{ __('Inicio') }}
                    </flux:sidebar.item>
                    
                    <flux:sidebar.item icon="book-open" :href="route('documentos')" :current="request()->routeIs('documentos')" wire:navigate>
                        {{ __('Catálogo') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="folder" :href="route('misdocumentos')" :current="request()->routeIs('misdocumentos')" wire:navigate>
                        {{ __('Mis documentos') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="credit-card" :href="route('usuariohistorial')" :current="request()->routeIs('usuariohistorial')" wire:navigate>
                        {{ __('Historial de pagos') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            @if(auth()->user()->rol == 'administrador')
            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Administración')" class="grid gap-0.5 mt-4">
                    <flux:sidebar.item icon="users" :href="route('usuarios')" :current="request()->routeIs('usuarios')" wire:navigate>
                        {{ __('Usuarios') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="clock" :href="route('compras')" :current="request()->routeIs('compras')" wire:navigate>
                        {{ __('Pagos Pendientes') }}
                    </flux:sidebar.item>
                    
                    <flux:sidebar.item icon="document-text" :href="route('documentos-gestion')" :current="request()->routeIs('documentos-gestion')" wire:navigate>
                        {{ __('Gestión de Docs') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="shield-check" :href="route('accesos')" :current="request()->routeIs('accesos')" wire:navigate class="dark:text-rose-400">
                        {{ __('Auditoría 5.4') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>
            @endif

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        {{-- CONTENIDO PRINCIPAL: Aquí es donde evitamos que se "rompa" --}}
        <div class="flex-1 flex flex-col min-w-0">
            
            {{-- Header para móvil (solo se ve en pantallas pequeñas) --}}
            <flux:header class="lg:hidden border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 px-4">
                <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                <flux:spacer />
                <x-desktop-user-menu :name="auth()->user()->name" />
            </flux:header>

            {{-- El Slot con un fondo sutilmente diferente para dar profundidad --}}
            <main class="flex-1 p-4 md:p-8 lg:p-10 bg-zinc-50 dark:bg-zinc-950/50 overflow-y-auto">
                <div class="mx-auto max-w-7xl">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @fluxScripts
    </body>
</html>