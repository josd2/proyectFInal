<?php

use Livewire\Component;
use App\models\User;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component
{
    use WithPagination;

    public $modal = false;
    public $seleccion = null;
    public $estado = false;
    public $rol = false;
    public $search = '';

    public function updatingSearch() { $this->resetPage(); }

    #[Computed]
    public function usuarios(){
        return User::where('name', 'like', "%{$this->search}%")
            ->orWhere('email', 'like', "%{$this->search}%")
            ->paginate(10);
    }

    #[On('CloseModal')]
    public function closeModal(){
        $this->modal = false;
        $this->seleccion = null;
        $this->estado = false;
        $this->rol = false;
    }
    
    public function verHistorial($item){
        $this->seleccion = $item;
        $this->modal = true;
    }

    public function cambiarEstado($item){
        $this->seleccion = $item;
        $this->estado = true;
        $this->modal = true;
    }   

    public function cambiarRol($item){
        $this->seleccion = $item;
        $this->rol = true;
        $this->modal = true;
    }
};
?>

<div class="p-6 bg-gray-50 dark:bg-gray-950 min-h-screen">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h2 class="text-3xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">Comunidad <span class="text-indigo-600 font-black">Elite</span></h2>
            <p class="text-sm text-gray-500 font-medium">Gestiona los permisos y accesos de tus miembros.</p>
        </div>

        <div class="relative w-full md:w-96">
            <input wire:model.live="search" type="text" placeholder="Buscar por nombre o correo..." 
                class="w-full pl-12 pr-4 py-3 bg-white dark:bg-gray-900 border-none rounded-2xl shadow-sm focus:ring-2 focus:ring-indigo-500 dark:text-gray-200 transition-all">
            <svg class="w-5 h-5 absolute left-4 top-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 shadow-2xl rounded-[2.5rem] overflow-hidden border border-gray-100 dark:border-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-gray-800/50 text-gray-400 text-[10px] uppercase tracking-[0.2em] font-black border-b border-gray-100 dark:border-gray-800">
                        <th class="px-8 py-5">Usuario</th>
                        <th class="px-6 py-5">Rol Actual</th>
                        <th class="px-6 py-5 text-center">Estado</th>
                        <th class="px-8 py-5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($this->usuarios as $item)
                        <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black shadow-lg shadow-indigo-200 dark:shadow-none">
                                        {{ substr($item->name, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800 dark:text-gray-100 text-base">{{ $item->name }}</span>
                                        <span class="text-xs text-gray-400 font-medium">{{ $item->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <button wire:click="cambiarRol({{$item}})" 
                                    class="group flex items-center gap-2 px-4 py-1.5 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 rounded-xl text-xs font-black uppercase tracking-tighter hover:bg-indigo-600 hover:text-white transition-all">
                                    {{ $item->rol }}
                                    <svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </button>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $item->estado == 'activo' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                    {{ $item->estado }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-end items-center gap-2">
                                    <button wire:click="verHistorial({{$item}})" 
                                        class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-xl transition-all" title="Ver Historial">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </button>
                                    <button wire:click="cambiarEstado({{$item}})" 
                                        class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30 rounded-xl transition-all" title="Dar de baja">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-gray-400 font-bold uppercase italic tracking-widest">No se encontraron miembros</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 bg-gray-50 dark:bg-gray-800/30 border-t border-gray-100 dark:border-gray-800">
            {{ $this->usuarios->links() }}
        </div>
    </div>

    @if($modal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-950/80 backdrop-blur-md" wire:click="closeModal"></div>
        <div class="relative bg-white dark:bg-gray-900 rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden border border-white/10">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">
                        {{ $estado ? 'Modificar Estado' : ($rol ? 'Asignar Rol' : 'Historial de Usuario') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="min-h-[200px]">
                    @if($estado)
                        @livewire('pages::usuario.cambiar-estado', ['item' => $seleccion])
                    @elseif($rol)
                        @livewire('pages::usuario.cambiar-rol', ['item' => $seleccion])
                    @else
                        @livewire('pages::usuario.historial', ['item' => $seleccion])
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>