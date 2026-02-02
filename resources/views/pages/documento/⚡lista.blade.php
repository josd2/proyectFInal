<?php

use Livewire\Component;
use App\models\Documento;
use App\models\accesos_logs;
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
    public $onlyUser = false;

    #[computed]
    public function documentos(){
        $datos = Documento::where('nombre', 'like', "%{$this->search}%")
            ->where('categoria', 'like', "%{$this->categoriaFiltro}%")
            ->paginate(20);
        return $datos;
    }
    #[computed]
    public function categorias(){
        return Cache::remember('lista_categorias_global', 86400, function () {
            return Categoria::all();
        });
    }

    public function compraItem($item){
        return redirect()->route('compra-documento', [$item['id']]);
    }
    public function comprado($item){
        $key = 'estado_compra_' . auth()->id() . '_' . $item['id'];

        return Cache::remember($key, 600, function () use ($item) {
            return Compra::where('documento_id', $item['id'])
                ->where('user_id', auth()->id())
                ->orderByDesc('created_at')
                ->value('estado');
        });
    }
    public function verDocumento($item)
    {
        $url = asset('storage/' . $item['docDir']);
        accesos_logs::create([
            'user_id'      => Auth::id(),
            'documento_id' => $item['id'],
        ]);
        Documento::where('id', $item['id'])
            ->increment('visualizaciones');
        return redirect($url);
    }
};
?>

<div class="doc-list container mx-auto p-4">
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
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Catálogo de Documentos</h1>
        <p class="text-gray-500 dark:text-gray-400">Selecciona el estándar ISO que necesitas para tu organización.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($this->documentos as $item)
            @php 
                $status = $this->comprado($item); 
            @endphp
            <div class="doc-card flex flex-col bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                
                <div class="p-5 flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-2.5 py-1 text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">
                            {{ $item->categoria }}
                        </span>
                        <span class="text-lg font-bold text-gray-900 dark:text-white">
                            ${{ number_format($item->precio, 2) }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2 line-clamp-2">
                        {{ $item->nombre }}
                    </h3>

                    <div class="flex items-center text-sm mb-4">
                        @if($status == 'activo')
                            <span class="flex items-center text-green-600 dark:text-green-400 font-medium">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                                ✅ Comprado
                            </span>
                        @elseif($status == 'pendiente')
                            <span class="flex items-center text-amber-600 dark:text-amber-400 font-medium">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"></path></svg>
                                ⏳ Pendiente
                            </span>
                        @else
                            <span class="flex items-center text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"></path></svg>
                                🔒 No comprado
                            </span>
                        @endif
                    </div>
                    <span class="flex items-center text-gray-500 dark:text-gray-400">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"></path></svg>
                            {{$item->visualizaciones}} Visualizaciones
                    </span>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-100 dark:border-gray-700">
                    @if($status == 'activo')
                        <button wire:click="verDocumento({{ $item }})" class="w-full py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-xl font-semibold hover:bg-gray-900 transition-colors">
                            Ver documento
                        </button>
                    @elseif($status == 'pendiente')
                        <button  class="w-full py-2 bg-gray-800 dark:bg-gray-600 text-white rounded-xl font-semibold hover:bg-gray-900 transition-colors">
                            Compra Pendiente
                        </button>
                    @else
                        <button wire:click="compraItem({{ $item }})" class="w-full py-2 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 shadow-md shadow-blue-200 dark:shadow-none transition-all flex justify-center items-center gap-2">
                            <span>Comprar acceso</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500 dark:text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <p class="text-xl font-medium">No se encontraron documentos</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $this->documentos->links() }}
    </div>
</div>