<?php

use Livewire\Component;
use App\Models\Documento;
use Livewire\Attributes\Computed;
use App\Models\Categoria;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    use WithFileUploads;
    public $documento = null;
    public $nombre = '';
    public $categoria = '';
    public $precio = 0;
    public $estado = 'disponible';
    public $descripcion = '';
    public $docDir = '';
    public $documentoArchivo;

    public function mount($item){
        $this->documento = $item;
        if($item){
            $this->nombre      = $item['nombre'];
            $this->categoria   = $item['categoria'];
            $this->precio      = $item['precio'];
            $this->estado      = $item['estado'];
            $this->descripcion = $item['descripcion'];
            $this->docDir      = $item['docDir']; 
        }
    }

    public function save(){
        $reglas = [
            'nombre' => 'required|min:3',
            'categoria' => 'required',
            'precio' => 'required|numeric',
            'estado' => 'required',
            'descripcion' => 'required',
        ];
        if(!$this->documento) {
            $reglas['documentoArchivo'] = 'required|mimes:pdf|max:10240';
        }

        $validado = $this->validate($reglas);

        if ($this->documentoArchivo) {
            $validado['docDir'] = $this->documentoArchivo->store('documentos', 'public');
        }

        if($this->documento){
            Documento::find($this->documento['id'])->update($validado);
        }else{
            Documento::create($validado);  
        }

        $this->dispatch('CloseModal');
    }

    #[Computed]
    public function categorias(){
        return Cache::remember('lista_categorias_global', 86400, function () {
            return Categoria::all();
        });
    }

    
    public function updatedDocumentoArchivo()
    {
        $this->validate([
            'documentoArchivo' => 'mimes:pdf|max:10240',
        ]);
    }
};
?>

<div class="doc-create bg-white dark:bg-gray-800 rounded-xl">
    <div class="p-6 border-b dark:border-gray-700">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ $documento ? 'Editar: ' . $nombre : 'Crear Nuevo Documento' }}
        </h1>
    </div>

    <form wire:submit.prevent="save" class="p-6 space-y-5">
        
        <div class="preview-container">
            @if ($documentoArchivo) 
                <div class="mb-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-100 dark:border-blue-800">
                    <p class="text-sm font-medium text-blue-700 dark:text-blue-300 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Nueva carga detectada: {{ $documentoArchivo->getClientOriginalName() }}
                    </p>
                    
                </div>
            @elseif ($docDir)
                <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-600">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Archivo actual guardado:</p>
                    <iframe src="{{ asset('storage/' . $docDir) }}" width="100%" height="300px" class="rounded border"></iframe>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="col-span-full">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Documento PDF</label>
                <div class="relative">
                    <input type="file" wire:model="documentoArchivo" 
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border rounded-lg dark:border-gray-600 p-1">
                </div>
                @error('documentoArchivo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="col-span-full md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre del Documento</label>
                <input type="text" wire:model="nombre" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500">
                @error('nombre') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="col-span-full md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoría</label>
                <select wire:model="categoria" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Seleccione...</option>
                    @foreach($this->categorias as $cat)
                        <option value="{{ $cat->nombre }}">{{ $cat->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Precio ($)</label>
                <input type="number" step="0.01" wire:model="precio" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @error('precio') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                <select wire:model="estado" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="disponible">Disponible</option>
                    <option value="mantenimiento">Mantenimiento</option>
                    <option value="oculto">Oculto</option>
                </select>
            </div>

            <div class="col-span-full">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descripción</label>
                <textarea wire:model="descripcion" rows="3" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
            </div>
        </div>

        <div class="pt-4 border-t dark:border-gray-700 flex justify-end gap-3">
            <button type="button" wire:click="$dispatch('CloseModal')" class="px-6 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Cancelar</button>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-md">
                {{ $documento ? 'Guardar Cambios' : 'Crear Documento' }}
            </button>
        </div>
    </form>
</div>