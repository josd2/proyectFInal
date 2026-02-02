<?php

use Livewire\Component;
use App\models\Documento;
use App\models\Categoria;
use App\models\Compra;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    public $search = '';
    public $categoriaFiltro = '';
    public $modal = false;
    public $seleccion ;
    public $deletemodal = false;

    #[computed]
    public function documentos(){
        $datos = Documento::where('nombre', 'like', "%{$this->search}%")
            ->where('categoria', 'like', "%{$this->categoriaFiltro}%")
            ->paginate(20);
        return $datos;
    }
    #[computed]
    public function categorias(){
        $datos = Categoria::all();
        return $datos;
    }

    #[On('CloseModal')]
    public function closeModal(){
        $this->modal = !$this->modal;
        $this->modal?:$this->seleccion = null;
        $this->modal?:$this->deletemodal = false;
        
    }

    public function deleteItem($item){
        $this->deletemodal=true;
        $this->seleccion = $item;
        $this->closeModal();
    }
    public function seleccionarItem($item){
        $this->seleccion = $item;
        $this->closeModal();
    }
    public function compraItem($item){
        return redirect()->route('compra-documento', [$item['id']]);
    }
    public function comprado($item){
        return Compra::where('documento_id', $item['id'])
        ->where('user_id', Auth::id())
        ->orderByDesc('created_at')
        ->value('estado');
    }

    public function verDocumento($item)
    {
        $url = asset('storage/' . $item['docDir']);

        return redirect($url);
    }
};
?>

<div class="doc-list-gestion container mx-auto p-4">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Gestión de Documentos</h1>
            <p class="text-sm text-gray-500">Administra el catálogo, precios y estados del sistema.</p>
        </div>
        
        <button wire:click="closeModal" 
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-semibold transition-all shadow-lg shadow-indigo-200 dark:shadow-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Nuevo Documento
        </button>
    </div>

    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <div class="flex-1 relative">
            <input type="text" wire:model.live="search" placeholder="Buscar por nombre..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <span class="absolute left-3 top-2.5 text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
        </div>
        <select wire:model.live="categoriaFiltro" class="w-full md:w-64 px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
            <option value="">Todas las Categorías</option>
            @foreach($this->categorias as $cat)
                <option value="{{ $cat->nombre }}">{{ $cat->nombre }}</option>
            @endforeach
        </select>
    </div>

    @if($this->modal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b dark:border-gray-700">
                <h3 class="text-xl font-bold dark:text-white">
                    {{ $deletemodal ? 'Confirmar Eliminación' : ($seleccion ? 'Editar Documento' : 'Crear Nuevo Documento') }}
                </h3>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                @if(!$deletemodal)
                    @livewire('pages::documento.create', ['item' => $this->seleccion], key('create-'.($seleccion['id'] ?? 'new')))
                @else
                    @livewire('pages::documento.delete', ['item' => $this->seleccion], key('delete-'.$seleccion['id']))
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($this->documentos as $item)
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded uppercase">
                        {{ $item->categoria }}
                    </span>
                    <span class="font-mono font-bold text-gray-700 dark:text-gray-300">
                        ${{ number_format($item->precio, 2) }}
                    </span>
                </div>
                
                <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-4 h-12 line-clamp-2">
                    {{ $item->nombre }}
                </h2>

                <div class="grid grid-cols-2 gap-3 pt-4 border-t dark:border-gray-700">
                    <button wire:click="seleccionarItem({{$item}})" 
                        class="flex items-center justify-center gap-2 py-2 px-4 bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-xl transition-colors font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Editar
                    </button>

                    <button wire:click="deleteItem({{$item}})" 
                        class="flex items-center justify-center gap-2 py-2 px-4 bg-red-50 text-red-700 hover:bg-red-100 rounded-xl transition-colors font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Borrar
                    </button>
                    
                    <button wire:click="verDocumento({{$item}})" 
                        class="col-span-2 flex items-center justify-center gap-2 py-2 px-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 rounded-xl transition-colors text-sm">
                        Ver vista previa de compra
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <p class="text-gray-500">No hay documentos para mostrar con esos filtros.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{$this->documentos->links()}}
    </div>
</div>