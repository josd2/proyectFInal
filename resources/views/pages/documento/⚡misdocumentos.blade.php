<?php

use Livewire\Component;
use App\models\Documento;
use App\models\Categoria;
use App\models\accesos_logs;
use App\models\Compra;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    public $search = '';
    public $categoriaFiltro = '';
    public $modal = false;
    public $seleccion = null ;
    public $deletemodal = false;
    public $onlyUser = false;

    
    #[Computed]
    public function documentos()
    {
        return Documento::query()
            ->where('nombre', 'like', "%{$this->search}%")
            ->where('categoria', 'like', "%{$this->categoriaFiltro}%")
            ->whereHas('compras', function($query) {
                $query->where('user_id', auth()->id())
                      ->where('estado', 'activo');
            })
            ->paginate(12);
    }

    public function infoCompra($documentoId)
    {
        return Compra::where('documento_id', $documentoId)
            ->where('user_id', auth()->id())
            ->where('estado', 'activo')
            ->latest()
            ->first();
    }
    #[computed]
    public function categorias(){
        $datos = Categoria::all();
        return $datos;
    }

    public function descargarDocumento($docDir){
        if (Storage::disk('public')->exists($docDir)) {
            return Storage::disk('public')->download($docDir);
        }


        session()->flash('error', 'El archivo original no se encuentra en el servidor.');
    }
    #[On('CloseModal')]
    public function closeModal(){
        $this->modal = !$this->modal;
        $this->modal?:$this->seleccion = null;
        
    }

    public function seleccionarItem($item)
    {
        $this->seleccion = $item;
        accesos_logs::create([
            'user_id'      => Auth::id(),
            'documento_id' => $item['id'],
            'ip_address'   => request()->ip(),
        ]);
        Documento::where('id', $item['id'])
            ->increment('visualizaciones');
        $this->closeModal();
    }

};
?>
<div class="doc-list container mx-auto p-4">
    @if($this->modal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b dark:border-gray-700">
                <h3 class="text-xl font-bold dark:text-white">
                    {{ $seleccion ? 'Visor Documento' : 'Crear Nuevo Documento' }}
                </h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                @livewire('pages::documento.verpdf', ['documento' => $this->seleccion])
            </div>
        </div>
    </div>
    @endif
    <div class="flex flex-col md:flex-row gap-4 mb-8 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex-1 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <input type="text" wire:model.live="search" placeholder="Buscar norma o documento..." 
                class="w-full pl-10 pr-4 py-2.5 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-white transition-all">
        </div>

        <div class="w-full md:w-64">
            <select wire:model.live="categoriaFiltro" 
                class="w-full px-4 py-2.5 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-white transition-all">
                <option value="">Todas las categorías</option>
                @foreach($this->categorias as $cat)
                    <option value="{{ $cat->nombre }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Mis Documentos</h1>
        <p class="text-gray-500 dark:text-gray-400">Descargar o Ver Documentos.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($this->documentos as $doc)
            @php 
                $compra = $this->infoCompra($doc->id);
            @endphp
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-blue-50 text-blue-600 rounded">
                            {{ $doc->categoria }}
                        </span>
                        <span class="text-xs text-gray-400 italic">
                            Adquirido el: {{ $compra->created_at->format('d/m/Y') }}
                        </span>
                    </div>

                    <h3 class="font-bold text-gray-800 dark:text-white mb-4">
                        {{ $doc->nombre }}
                    </h3>

                    <div class="flex items-center gap-2 text-green-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                        <span class="text-xs font-bold uppercase">Acceso Activo</span>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-gray-900/30 border-t border-gray-100 dark:border-gray-700 flex gap-2">
                    <a wire:click="seleccionarItem({{ $doc }})"  target="_blank" 
                       class="flex-1 flex justify-center items-center gap-1 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-100 transition-all">
                        Ver PDF
                    </a>
                    <button wire:click="descargarDocumento('{{ $doc->docDir }}')" 
                       class="flex-1 flex justify-center items-center gap-1 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 shadow-sm transition-all">
                        Descargar
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <p class="text-gray-500">No tienes documentos activos para descargar.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-8">
        {{ $this->documentos->links() }}
    </div>
</div>