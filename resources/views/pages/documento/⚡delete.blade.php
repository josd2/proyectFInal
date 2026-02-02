<?php

use Livewire\Component;
use App\Models\Documento;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    public $documento = null;
    public function mount($item){
        $this->documento = $item;
    }
    public function confirmar(){
        $doc = Documento::find($this->documento['id']);
        if ($doc) {
            if (Storage::disk('local')->exists($doc->docDir)) {
                Storage::disk('local')->delete($doc->docDir);
            }
            $doc->delete();
        }
        $this->dispatch('CloseModal');
        $this->dispatch('refreshList'); 
    }
    public function cancelar(){
        $this->dispatch('CloseModal');
    }
};
?>

<div class="p-2 text-center">
    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-100 dark:bg-rose-900/30 mb-6 animate-pulse">
        <svg class="h-10 w-10 text-red-600 dark:text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>

    <h2 class="text-2xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">
        ¿Eliminar Documento?
    </h2>
    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-6">
        Esta acción es permanente y no se podrá recuperar el archivo.
    </p>

    <div class="relative overflow-hidden bg-gray-900 rounded-2xl p-6 mb-8 shadow-2xl group">
        <div class="absolute -right-4 -top-4 text-white/5 group-hover:scale-110 transition-transform">
            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        
        <span class="relative z-10 text-[10px] uppercase font-black text-rose-500 tracking-[0.2em] block mb-2">Confirmar borrado de:</span>
        <h1 class="relative z-10 text-xl font-bold text-white tracking-tight">
            {{ $documento['nombre'] }}
        </h1>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button wire:click="confirmar"
                class="flex-1 flex items-center justify-center gap-2 px-6 py-4 bg-red-600 text-white font-black uppercase italic tracking-tighter rounded-2xl hover:bg-red-700 transition-all active:scale-95 shadow-lg shadow-red-200 dark:shadow-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Sí, Eliminar ahora
        </button>

        <button wire:click="cancelar"
                class="flex-1 px-6 py-4 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-black uppercase italic tracking-tighter rounded-2xl hover:bg-gray-200 dark:hover:bg-gray-700 transition-all active:scale-95">
            No, Cancelar
        </button>
    </div>
</div>