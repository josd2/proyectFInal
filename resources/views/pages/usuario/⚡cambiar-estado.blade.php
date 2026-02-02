<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public $usuario = null;
    public $nombre;
    public $correo;
    public $estado;
    public function mount($item){
        $this->usuario = $item;
        $this->nombre = $item['name'];
        $this->correo = $item['email'];
        $this->estado = $item['estado'];
    }
    public function cambiarEstado($confirmar){
        if($confirmar){
            $nuevoEstado = ($this->estado == 'activo') ? 'dado de baja' : 'activo';
            User::find($this->usuario['id'])->update(['estado' => $nuevoEstado]);
        }
        $this->dispatch('CloseModal');
    }
};
?>

<div class="text-center p-2">
    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-2xl mb-4 {{ $estado == 'activo' ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-600' : 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600' }}">
        @if($estado == 'activo')
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
        @else
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        @endif
    </div>

    <h2 class="text-xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter leading-none">{{ $nombre }}</h2>
    <p class="text-sm text-gray-500 mb-6 font-medium">{{ $correo }}</p>

    <div class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-2xl mb-6 border border-gray-100 dark:border-gray-700">
        <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Acción requerida:</p>
        <p class="text-lg font-bold {{ $estado == 'activo' ? 'text-rose-600' : 'text-emerald-600' }}">
            {{ $estado == 'activo' ? '¿Dar de baja al usuario?' : '¿Reactivar esta cuenta?' }}
        </p>
    </div>

    <div class="flex gap-3">
        <button wire:click="cambiarEstado(true)"
                class="flex-1 py-3 px-6 rounded-xl font-black uppercase italic tracking-tighter transition-all active:scale-95 {{ $estado == 'activo' ? 'bg-rose-600 text-white hover:bg-rose-700 shadow-lg shadow-rose-200 dark:shadow-none' : 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-lg shadow-emerald-200 dark:shadow-none' }}">
            Confirmar
        </button>
        
        <button wire:click="cambiarEstado(false)"
                class="flex-1 py-3 px-6 bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 font-black uppercase italic tracking-tighter rounded-xl hover:bg-gray-200 dark:hover:bg-gray-700 transition-all">
            Cancelar
        </button>
    </div>
</div>