<?php

use Livewire\Component;
use App\models\Documento;
use App\models\User;
use App\models\Compra;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    use WithPagination;

    public $modal = false;
    public $estadoFiltro = 'pendiente';
    public $seleccion = null;
    
    #[On('CloseModal')]
    public function closeModal(){
        $this->modal = false;
        $this->seleccion = null;
    }

    public function cambiarEstado($item){
        $this->seleccion = $item;
        $this->modal = true;
    }
    public function updatedEstadoFiltro() {
        $this->resetPage();
    }
    #[Computed]
    public function compras(){
        return Compra::with(['user', 'documento']) // Carga relaciones de golpe
            ->when($this->estadoFiltro, function($query) {
                $query->where('estado', $this->estadoFiltro);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }
    
};
?>

<div class="p-6 bg-gray-50 dark:bg-gray-950 min-h-screen">
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">Gestión de <span class="text-indigo-600">Compras</span></h2>
            <p class="text-sm text-gray-500 font-medium">Valida y gestiona los accesos de los clientes.</p>
        </div>

        <div class="flex items-center gap-3 bg-white dark:bg-gray-800 p-2 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 ring-1 ring-black/5">
            <span class="text-xs font-bold uppercase pl-2 text-gray-400">Filtrar:</span>
            <select wire:model.live="estadoFiltro" 
                class="bg-transparent text-sm font-bold outline-none border-none focus:ring-0 dark:text-white cursor-pointer pr-8">
                <option value="" class="dark:bg-gray-800 dark:text-white">Todos los estados</option>
                <option value="pendiente" class="dark:bg-gray-800 dark:text-white">⏳ Pendientes</option>
                <option value="activo" class="dark:bg-gray-800 dark:text-white">✅ Activos</option>
                <option value="desactivo" class="dark:bg-gray-800 dark:text-white">❌ Desactivados</option>
            </select>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 shadow-xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-400 text-[10px] uppercase tracking-widest font-black border-b border-gray-100 dark:border-gray-800">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Cliente / Documento</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4">Inversión</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4 text-center">Archivos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($this->compras as $item)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 text-xs font-bold text-gray-400">#{{ $item->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800 dark:text-gray-200">{{ $item->user?->name }}</span>
                                    <span class="text-xs text-indigo-500 font-medium uppercase italic tracking-tighter">{{ $item->documento?->nombre }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button wire:click="cambiarEstado({{$item}})" 
                                    class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tighter transition-all active:scale-95
                                    @if($item->estado == 'pendiente') bg-amber-100 text-amber-600 dark:bg-amber-900/30 @elseif($item->estado == 'activo') bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 @else bg-rose-100 text-rose-600 dark:bg-rose-900/30 @endif">
                                    {{ $item->estado }}
                                </button>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-gray-700 dark:text-gray-300">{{ number_format($item->total, 2) }} <small class="text-[10px]">USD</small></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-gray-400 font-medium">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @foreach(['qrDir', 'comprobanteDir'] as $field)
                                    <div x-data="{ open: false }" class="relative">
                                        <img src="{{ asset('storage/' . $item->$field) }}" @click="open = true" 
                                            class="w-10 h-10 rounded-lg cursor-pointer hover:scale-105 transition-all object-cover bg-gray-100 border border-gray-200 dark:border-gray-700">
                                        
                                        <div x-show="open" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 p-4" @keydown.escape.window="open = false">
                                            <button @click="open = false" class="absolute top-6 right-6 text-white hover:text-gray-300 transition-colors z-[110] bg-white/10 p-2 rounded-full backdrop-blur-md">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                            
                                            <img src="{{ asset('storage/' . $item->$field) }}" @click.away="open = false" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center text-gray-400 uppercase font-black italic">No hay registros</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/30 border-t border-gray-100 dark:border-gray-800">
            {{ $this->compras->links() }}
        </div>
    </div>

    @if($modal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
        <div class="relative bg-white dark:bg-gray-900 w-full max-w-lg rounded-[2.5rem] shadow-2xl p-8 border border-white/10">
            <button class="absolute top-6 right-6 text-gray-400 hover:text-gray-600" wire:click="closeModal">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            @livewire('pages::compra.validar', ['item' => $seleccion])
        </div>
    </div>
    @endif
</div>