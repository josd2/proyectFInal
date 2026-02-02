<?php

use Livewire\Component;
use App\Models\Documento;
use App\Models\User;
use App\Models\Compra;
use Illuminate\Support\Facades\Cache;

new class extends Component
{

    public $compra = null;
    public $nombreDocumento;
    public $nombreUsuario;

    public function mount($item){
        $this->compra = $item;
        $this->nombreDocumento = Documento::find($item['documento_id'])?->nombre ?? 'Documento no encontrado';
        $this->nombreUsuario = User::find($item['user_id'])?->name ?? 'Usuario no encontrado';
    }

    public function procesar($nuevoEstado){
        Cache::flush();
        $actualizarCompra = Compra::find($this->compra['id']);
        if ($actualizarCompra) {
            $actualizarCompra->update(['estado' => $nuevoEstado]);
        }
        $this->dispatch('CloseModal');
    }
};
?>

<div class="text-center">
    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 dark:bg-indigo-900/30 mb-4">
        <svg class="h-8 w-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>

    <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase italic tracking-tighter mb-1">
        Validar Transacción
    </h3>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 font-medium">
        Estás revisando la solicitud de <span class="text-indigo-600 font-bold">{{ $nombreUsuario }}</span>
    </p>

    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-2xl p-4 mb-8 border border-gray-100 dark:border-gray-700">
        <span class="text-[10px] uppercase font-black text-gray-400 tracking-widest block mb-1">Documento solicitado:</span>
        <span class="text-lg font-bold text-gray-800 dark:text-gray-200 leading-tight block">
            {{ $nombreDocumento }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <button wire:click="procesar('activo')"
                class="flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-600 text-white font-black uppercase italic tracking-tighter rounded-2xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 dark:shadow-none active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Aprobar Acceso
        </button>

        <button wire:click="procesar('desactivo')"
                class="flex items-center justify-center gap-2 px-6 py-3.5 bg-white dark:bg-gray-800 border-2 border-rose-100 dark:border-rose-900/30 text-rose-600 font-black uppercase italic tracking-tighter rounded-2xl hover:bg-rose-50 dark:hover:bg-rose-900/20 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Rechazar
        </button>
    </div>

    <button wire:click="$dispatch('CloseModal')" class="mt-6 text-xs font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest transition-colors">
        Cancelar y volver
    </button>
</div>