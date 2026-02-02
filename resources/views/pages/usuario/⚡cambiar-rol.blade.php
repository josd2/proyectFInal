<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public $usuario = null;
    public $nombre;
    public $correo;
    public $rolActual;
    public function mount($item){
        $this->usuario = $item;
        $this->nombre = $item['name'];
        $this->correo = $item['email'];
        $this->rolActual = $item['rol'];
    }
    public function cambiarRol($nuevoRol){
        User::where('id', $this->usuario['id'])->update(['rol' => $nuevoRol]);
        $this->dispatch('CloseModal');
    }
};
?>

<div class="text-center">
    <div class="flex flex-col items-center mb-6">
        <div class="w-16 h-16 rounded-2xl bg-indigo-600 flex items-center justify-center text-white text-2xl font-black mb-3 shadow-xl">
            {{ substr($nombre, 0, 1) }}
        </div>
        <h2 class="text-xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">{{ $nombre }}</h2>
        <span class="text-xs text-gray-400 font-bold tracking-widest uppercase">{{ $correo }}</span>
    </div>

    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Seleccionar Nivel de Acceso</p>

    <div class="grid grid-cols-1 gap-3">
        <button wire:click="cambiarRol('administrador')"
            class="flex items-center justify-between p-4 rounded-2xl border-2 transition-all active:scale-[0.98] 
            {{ $rolActual == 'administrador' ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-900/20' : 'border-gray-100 dark:border-gray-800 hover:border-indigo-200' }}">
            <div class="flex items-center gap-4">
                <div class="p-2 bg-indigo-600 text-white rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div class="text-left">
                    <p class="font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">Administrador</p>
                    <p class="text-xs text-gray-500">Gestión total del sistema</p>
                </div>
            </div>
            @if($rolActual == 'administrador')
                <div class="w-3 h-3 bg-indigo-600 rounded-full shadow-[0_0_10px_rgba(79,70,229,0.6)]"></div>
            @endif
        </button>

        <button wire:click="cambiarRol('usuario')"
            class="flex items-center justify-between p-4 rounded-2xl border-2 transition-all active:scale-[0.98]
            {{ $rolActual == 'usuario' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-100 dark:border-gray-800 hover:border-blue-200' }}">
            <div class="flex items-center gap-4">
                <div class="p-2 bg-blue-500 text-white rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div class="text-left">
                    <p class="font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">Usuario</p>
                    <p class="text-xs text-gray-500">Acceso a documentos y perfil</p>
                </div>
            </div>
            @if($rolActual == 'usuario')
                <div class="w-3 h-3 bg-blue-500 rounded-full shadow-[0_0_10px_rgba(59,130,246,0.6)]"></div>
            @endif
        </button>
    </div>

    <button wire:click="$dispatch('CloseModal')" class="mt-6 text-[10px] font-black text-gray-400 hover:text-gray-600 uppercase tracking-[0.2em] transition-colors">
        Cancelar sin cambios
    </button>
</div>