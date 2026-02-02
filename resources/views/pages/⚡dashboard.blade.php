<?php

use Livewire\Component;
use App\Models\Compra;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $misCompras;
    public $documentosRecientes;
    public $conteoCompras;

    public function mount()
    {
        $userId = Auth::id();

        // 1. Obtener las últimas 3 compras del usuario con la info del documento
        $this->misCompras = Compra::where('user_id', $userId)
            ->with('documento')
            ->latest()
            ->take(3)
            ->get();

        // 2. Sugerir 3 documentos nuevos que NO haya comprado aún
        $documentosCompradosIds = Compra::where('user_id', $userId)->pluck('documento_id');
        $this->documentosRecientes = Documento::whereNotIn('id', $documentosCompradosIds)
            ->latest()
            ->take(3)
            ->get();

        // 3. Total de documentos adquiridos
        $this->conteoCompras = Compra::where('user_id', $userId)
            ->where('estado', 'aprobado')
            ->count();
    }
};
?>

<div class="p-6 lg:p-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">
            ¡HOLA, <span class="text-indigo-600 uppercase">{{ explode(' ', Auth::user()->name)[0] }}</span>! 👋
        </h1>
        <p class="text-gray-500 font-medium">Este es el resumen de tu biblioteca digital.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-indigo-600 rounded-[2rem] p-8 text-white shadow-xl shadow-indigo-200 dark:shadow-none relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-indigo-100 font-bold uppercase text-xs tracking-widest mb-1">Tu Colección</p>
                    <h2 class="text-4xl font-black mb-4">{{ $conteoCompras }} Documentos</h2>
                    <p class="text-indigo-100 text-sm mb-6 max-w-md">Has adquirido estos materiales para tu crecimiento profesional. ¡Sigue así!</p>
                    <a href="#mis-documentos" class="inline-block px-6 py-3 bg-white text-indigo-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-50 transition-all">Ver mi biblioteca</a>
                </div>
                <svg class="absolute right-0 bottom-0 w-48 h-48 text-white opacity-10 translate-x-10 translate-y-10" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.435.292-3.483.804V15.033A8.969 8.969 0 015.5 14c1.569 0 3.022.402 4.272 1.104l.228.127.228-.127A8.962 8.962 0 0114.5 14c1.471 0 2.834.398 4 1.083V4.93c-1.048-.512-2.228-.804-3.483-.804a7.965 7.965 0 00-3.5.804l-.25.132-.25-.132z"></path></svg>
            </div>

            <div>
                <h3 class="text-xl font-black text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                    ADQUISICIONES RECIENTES
                </h3>
                <div class="space-y-4">
                    @forelse($misCompras as $compra)
                        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-100 dark:border-gray-700 flex items-center justify-between hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 dark:text-gray-200">{{ $compra->documento->nombre }}</h4>
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-tighter">{{ $compra->created_at->format('d M, Y') }}</p>
                                </div>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $compra->estado == 'aprobado' ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-600' }}">
                                {{ $compra->estado }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-10 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                            <p class="text-gray-400 font-medium">Aún no has realizado compras.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="font-black text-gray-800 dark:text-white uppercase tracking-tighter mb-4">Explorar Catálogo</h3>
                <div class="space-y-4">
                    @foreach($documentosRecientes as $doc)
                        <div class="group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-lg flex-shrink-0 group-hover:bg-indigo-100 transition-colors"></div>
                                <div class="overflow-hidden">
                                    <p class="text-sm font-bold text-gray-700 dark:text-gray-300 truncate">{{ $doc->nombre }}</p>
                                    <p class="text-xs text-indigo-600 font-bold">${{ number_format($doc->precio, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <hr class="my-6 border-gray-100 dark:border-gray-700">
                <a href="{{ route('documentos') }}" class="block text-center text-xs font-black text-indigo-600 uppercase tracking-widest hover:underline">Ver todo el catálogo</a>
            </div>

            <div class="bg-emerald-50 dark:bg-emerald-900/20 p-6 rounded-[2rem] border border-emerald-100 dark:border-emerald-800">
                <h4 class="text-emerald-800 dark:text-emerald-400 font-black uppercase text-xs tracking-widest mb-2">¿Necesitas ayuda?</h4>
                <p class="text-emerald-700 dark:text-emerald-300 text-xs mb-4 leading-relaxed">Si tienes problemas con una descarga o un pago, contacta a soporte.</p>
                <button class="w-full py-3 bg-emerald-600 text-white rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-emerald-200 dark:shadow-none transition-transform active:scale-95">Contactar Soporte</button>
            </div>
        </div>

    </div>
</div>