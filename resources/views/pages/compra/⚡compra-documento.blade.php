<?php

use Livewire\Component;
use App\models\Documento;
use App\models\Compra;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithFileUploads;

    public Documento $documento;
    public $nombre;
    public $precio;
    public $comprobante;
    public $qr;
    public $descripcion;
    public $iddocumento;
    public $idUsuario;

    public function mount(Documento $documento){
        $this->documento = $documento;
        $this->nombre = $documento->nombre; 
        $this->precio = $documento->precio; 
        $this->descripcion = $documento->descripcion; 
    }

    public function comprar(){
        $this->CrearCompra();
    }
   
    public function generarQR(){
        $data = [
            'Ticket' => uniqid('TRX-'), 
            'Doc'    => $this->nombre,
            'Monto'  => $this->precio . ' BOB', 
            'User'   => auth()->user()->name,
            'Fecha'  => now()->format('d-m-Y H:i')
        ];

        $qrContent = "PAGO-DOC: " . $data['Doc'] . " | REF: " . $data['Ticket'] . " | CLIENTE: " . $data['User'];

        $options = new QROptions([
            'version'    => 5,
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel'   => QRCode::ECC_L,
            'addQuietzone' => true,
        ]);

        return (new QRCode($options))->render($qrContent);
    }
    
    public function CrearCompra(){
        $this->validate([
            'comprobante' => 'required|image|max:2048',
        ]);
        
        $datosCompra['user_id']= Auth::user()->id;
        $datosCompra['documento_id']= $this->documento->id;
        $datosCompra['qrDir']= $this->guardarQR();
        $datosCompra['comprobanteDir']= $this->guardarComprobante();
        $datosCompra['total']= $this->documento->precio;
        $datosCompra['pagado']= $this->documento->precio;

        Compra::create($datosCompra);
        return redirect()->route('documentos');
    }
    public function guardarComprobante(){
        return $this->comprobante->store('comrobantes', 'public');
    }
    public function guardarQR(){
        $qrData = $this->generarQR();
        if (str_contains($qrData, ',')) {
            $qrData = explode(',', $qrData)[1];
        }
        $nombreArchivo = 'qrs/qr_' . time() . '_' . Str::random(5) . '.svg';
        Storage::disk('public')->put($nombreArchivo, base64_decode($qrData));
        return $nombreArchivo;
    }
};
?>
<div class="max-w-5xl mx-auto p-4 lg:p-10">
    <div class="mb-6">
        <a href="{{ route('documentos') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-indigo-600 transition-all group">
            <div class="p-2 rounded-full bg-white shadow-sm group-hover:shadow-md transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </div>
            <span class="font-bold text-sm uppercase tracking-wider">Volver al catálogo</span>
        </a>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            
            <div class="p-8 lg:p-12 bg-gray-50 dark:bg-gray-900/50">
                <div class="mb-8">
                    <span class="text-indigo-600 font-bold text-xs uppercase tracking-widest">Finalizar Adquisición</span>
                    <h1 class="text-3xl font-black text-gray-900 dark:text-white mt-2 leading-tight">
                        {{ $nombre }}
                    </h1>
                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-4xl font-black text-indigo-600">${{ number_format($precio, 2) }}</span>
                        <span class="text-sm text-gray-500 uppercase font-medium">Pago único</span>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 uppercase mb-2">Descripción</h3>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $descripcion ?: 'Este estándar incluye todos los lineamientos necesarios para la certificación oficial.' }}
                        </p>
                    </div>

                    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800">
                        <h4 class="text-indigo-700 dark:text-indigo-400 font-bold text-sm mb-1">Estado de la solicitud:</h4>
                        <div class="flex items-center gap-2 text-indigo-600 dark:text-indigo-300">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                            </span>
                            <span class="text-sm font-semibold uppercase tracking-wide">Esperando Comprobante</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 lg:p-12 bg-white dark:bg-gray-800">
                <form wire:submit.prevent="comprar" class="space-y-8">
                    <div class="text-center">
                        <div class="inline-block p-4 bg-white rounded-3xl shadow-lg border border-gray-100 mb-4 transition-transform hover:scale-105">
                            <div class="w-48 h-48 mx-auto flex items-center justify-center">
                                 <img src="{{ $this->generarQR() }}" alt="Código QR de Pago" class="w-full h-full">
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Escanee el QR de Pago</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Realice la transferencia y suba su comprobante debajo.</p>
                    </div>

                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-sm font-bold text-gray-700 dark:text-gray-300 ml-1">Subir comprobante (Imagen)</span>
                            <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-2xl hover:border-indigo-400 transition-colors relative">
                                <div class="space-y-1 text-center">
                                    @if ($comprobante)
                                        <img src="{{ $comprobante->temporaryUrl() }}" class="mx-auto h-32 w-32 object-cover rounded-lg shadow-md mb-2">
                                        <p class="text-xs text-indigo-600 font-bold uppercase">Archivo Cargado</p>
                                    @else
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                            <span class="text-indigo-600 font-bold hover:underline cursor-pointer">Seleccionar archivo</span>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG hasta 2MB</p>
                                    @endif
                                    <input type="file" wire:model="comprobante" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                </div>
                            </div>
                        </label>
                        @error('comprobante') 
                            <p class="text-xs text-red-500 font-bold mt-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-lg shadow-xl shadow-indigo-200 dark:shadow-none transition-all flex justify-center items-center gap-3 active:scale-95">
                        <span wire:loading.remove wire:target="comprar">ENVIAR PAGO</span>
                        <span wire:loading wire:target="comprar" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            PROCESANDO...
                        </span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>