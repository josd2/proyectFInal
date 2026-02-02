<?php

use Livewire\Component;
use App\Models\Documento;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    public $nombre;
    public $version;
    public $docDir;
    public $pdfUrl;

    public function mount($documento)
    {
        $this->nombre = $documento['nombre'];
        $this->version = $documento['version'] ?? 'V1.0';
        $this->docDir = $documento['docDir'];
        
        $this->pdfUrl = asset('storage/' . $this->docDir);
    }

    public function descargarDocumento()
    {
        if (Storage::disk('public')->exists($this->docDir)) {
            return Storage::disk('public')->download($this->docDir, $this->nombre . '.pdf');
        }
        session()->flash('error', 'Archivo no encontrado.');
    }
};
?>

<div class="max-w-6xl mx-auto p-4 lg:p-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div>
            <nav class="text-xs text-indigo-600 font-bold uppercase tracking-wider mb-1">Visor de Documentos</nav>
            <h1 class="text-2xl font-black text-gray-900 dark:text-white leading-tight">
                {{ $nombre }}
            </h1>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 mt-2">
                Versión: {{ $version }}
            </span>
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <a href="{{ asset('storage/' . $docDir) }}" target="_blank" 
            class="flex-1 flex justify-center items-center gap-1 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-100 transition-all">
            Ver PDF
        </a>
            <button wire:click="descargarDocumento" 
                class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 dark:shadow-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Descargar PDF
            </button>
        </div>
    </div>

    <div class="bg-gray-200 dark:bg-gray-900 rounded-2xl overflow-hidden shadow-inner border border-gray-200 dark:border-gray-700 relative" style="height: 80vh;">
        <iframe 
            src="{{ $pdfUrl }}#toolbar=0" 
            class="w-full h-full border-none"
            title="Vista previa del documento">
        </iframe>
        
        </div>

    <p class="mt-4 text-center text-sm text-gray-500">
        Si el documento no carga, asegúrate de tener habilitado el visor de PDF en tu navegador.
    </p>
</div>