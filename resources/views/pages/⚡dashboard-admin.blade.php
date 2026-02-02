<?php

use Livewire\Component;
use App\Models\User;
use App\Models\Compra;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $usuariosTotales;
    public $documentosVendidos;
    public $pagosPendientes;
    public $totalDocumentos;

    public function mount()
    {
        // Consultas directas a la base de datos
        $this->usuariosTotales = User::count();
        $this->documentosVendidos = Compra::count();
        $this->pagosPendientes = Compra::where('estado', 'pendiente')->count();
        $this->totalDocumentos = Documento::count();
    }
};
?>

<div class="p-6 lg:p-10 bg-slate-50 dark:bg-gray-900 min-h-screen">
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-4xl font-black text-gray-900 dark:text-white tracking-tight italic">
                DASHBOARD <span class="text-red-900">ADMIN</span>
            </h1>
            <p class="text-gray-500 font-medium">Resumen operativo de la plataforma</p>
        </div>
        <div class="flex items-center gap-3 bg-white dark:bg-gray-800 p-2 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="pr-4">
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Administrador</p>
                <p class="text-sm font-bold text-gray-700 dark:text-gray-200">{{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="relative group overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 transition-all hover:shadow-xl hover:-translate-y-1">
            <a href="{{ route('usuarios') }}">
            <div class="flex items-center justify-between relative z-10">
                
                <div>
                    <p class="text-xs font-black text-indigo-500 uppercase tracking-tighter">Usuarios Totales</p>
                    <h3 class="text-4xl font-black text-gray-900 dark:text-white mt-1">{{ $usuariosTotales }}</h3>
                </div>
                <div class="p-3 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl text-indigo-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            </a>
            <div class="mt-4 text-xs font-bold text-gray-400 uppercase tracking-widest relative z-10">Comunidad Activa</div>
            <div class="absolute -right-4 -bottom-4 text-indigo-100 dark:text-gray-700/20 transform rotate-12 group-hover:scale-110 transition-transform">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
            </div>
        </div>
        <a href="{{ route('documentos') }}">
        <div class="relative group overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 transition-all hover:shadow-xl hover:-translate-y-1">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-black text-emerald-500 uppercase tracking-tighter">Doc. Vendidos</p>
                    <h3 class="text-4xl font-black text-gray-900 dark:text-white mt-1">{{ $documentosVendidos }}</h3>
                </div>
                <div class="p-3 bg-emerald-50 dark:bg-emerald-900/30 rounded-2xl text-emerald-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 relative z-10">
                <div class="flex -space-x-2">
                    <div class="w-6 h-6 rounded-full border-2 border-white bg-gray-200"></div>
                    <div class="w-6 h-6 rounded-full border-2 border-white bg-gray-300"></div>
                </div>
                <span class="text-xs font-bold text-gray-400 uppercase">Nuevas transacciones</span>
            </div>
        </div>
        </a>
        <a href="{{ route('compras') }}">
        <div class="relative group overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 transition-all hover:shadow-xl hover:-translate-y-1">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-black text-amber-500 uppercase tracking-tighter">Por Verificar</p>
                    <h3 class="text-4xl font-black text-gray-900 dark:text-white mt-1">{{ $pagosPendientes }}</h3>
                </div>
                <div class="p-3 bg-amber-50 dark:bg-amber-900/30 rounded-2xl text-amber-600">
                    <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200 uppercase tracking-tighter">Atención Urgente</span>
            </div>
        </div>
        </a>
        <a href="{{ route('documentos') }}">
        <div class="relative group overflow-hidden bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 transition-all hover:shadow-xl hover:-translate-y-1">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-xs font-black text-fuchsia-500 uppercase tracking-tighter">Total Archivos</p>
                    <h3 class="text-4xl font-black text-gray-900 dark:text-white mt-1">{{ $totalDocumentos }}</h3>
                </div>
                <div class="p-3 bg-fuchsia-50 dark:bg-fuchsia-900/30 rounded-2xl text-fuchsia-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-xs font-bold text-gray-400 uppercase tracking-widest">En inventario</div>
        </div>
        </a>
    </div>

    <!--
    <div class="mt-10 bg-indigo-900 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl shadow-indigo-200 dark:shadow-none relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <h2 class="text-3xl font-black mb-4 uppercase italic tracking-tight">Gestión Inmediata</h2>
            <p class="text-indigo-200 text-lg mb-8 leading-relaxed">
                Desde aquí puedes supervisar el crecimiento de tu comunidad y validar los pagos que están entrando al sistema en tiempo real.
            </p>
            <div class="flex flex-wrap gap-4">
                <button class="px-8 py-4 bg-white text-indigo-900 rounded-2xl font-black uppercase text-sm tracking-wider hover:bg-indigo-50 transition-all active:scale-95 shadow-lg">
                    Validar Pagos
                </button>
                <button class="px-8 py-4 bg-indigo-700 text-white border border-indigo-500 rounded-2xl font-black uppercase text-sm tracking-wider hover:bg-indigo-600 transition-all active:scale-95">
                    Exportar Datos
                </button>
            </div>
        </div>
        <div class="absolute top-0 right-0 p-10 opacity-10 pointer-events-none">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path></svg>
        </div>
    </div>
-->
</div>