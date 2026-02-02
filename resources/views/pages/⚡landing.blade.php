<?php

use Livewire\Component;
use App\Models\Documento;

new class extends Component
{
    // Usamos una propiedad pública para que esté disponible en la vista sin render()
    public $documentosPreview;

    public function mount()
    {
        // Traemos 3 ejemplos reales de tu base de datos
        $this->documentosPreview = Documento::latest()->take(3)->get();
    }
};
?>

<div class="min-h-screen bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-sans antialiased">
    <header class="sticky top-0 z-50 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md border-b border-slate-100 dark:border-slate-800">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase italic">ISO<span class="text-indigo-600">Standard</span></span>
            </div>

            <nav class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-sm font-bold hover:text-indigo-600 transition-colors px-4 py-2">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="text-sm font-black bg-indigo-600 text-white px-6 py-2.5 rounded-xl hover:bg-indigo-700 transition-all shadow-md active:scale-95">Registrarse</a>
            </nav>
        </div>
    </header>

    <section class="relative pt-20 pb-32 overflow-hidden">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight leading-tight uppercase italic">
                Acceso digital a <span class="text-indigo-600 underline decoration-indigo-200">normas ISO</span> <br> y estándares.
            </h1>
            <p class="text-xl text-slate-500 max-w-2xl mx-auto mb-10 font-medium">
                La biblioteca técnica más completa para profesionales de la calidad y auditoría.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="px-10 py-5 bg-indigo-600 text-white rounded-2xl font-black text-lg shadow-2xl hover:bg-indigo-700 transition-all active:scale-95 uppercase italic tracking-tighter">Empezar ahora</a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50 dark:bg-slate-900/50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center">
                    <div class="w-16 h-16 bg-white dark:bg-slate-800 rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-6 text-indigo-600 border border-slate-100 dark:border-slate-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="font-black mb-2 uppercase italic tracking-tight">Acceso Seguro</h3>
                    <p class="text-slate-500 text-sm font-medium">Documentos encriptados y disponibles 24/7.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white dark:bg-slate-800 rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-6 text-indigo-600 border border-slate-100 dark:border-slate-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                    <h3 class="font-black mb-2 uppercase italic tracking-tight">Actualizados</h3>
                    <p class="text-slate-500 text-sm font-medium">Últimas versiones oficiales de cada norma.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-white dark:bg-slate-800 rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-6 text-indigo-600 border border-slate-100 dark:border-slate-700">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="font-black mb-2 uppercase italic tracking-tight">Compra Flexible</h3>
                    <p class="text-slate-500 text-sm font-medium">Adquiere normas individuales o paquetes completos.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black uppercase italic">Catálogo Destacado</h2>
            </div>

            <div class="max-w-3xl mx-auto space-y-4">
                @foreach($documentosPreview as $doc)
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-100 dark:border-slate-700 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="text-slate-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg leading-none">{{ $doc->nombre }}</h4>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $doc->categoria ?? 'Norma Técnica' }}</span>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-slate-100 dark:bg-slate-900 rounded-lg text-[10px] font-black text-slate-500 flex items-center gap-1 uppercase">
                        🔒 Acceso restringido
                    </span>
                </div>
                @endforeach

                <div class="text-center pt-8">
                    <a href="{{ route('register') }}" class="text-indigo-600 font-black hover:underline uppercase italic tracking-tighter">
                        Regístrate para ver el catálogo completo →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-50 dark:bg-slate-900 py-12 border-t border-slate-100 dark:border-slate-800">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                &copy; {{ date('Y') }} ISO Standard Digital.
            </div>
            <div class="flex gap-6">
                <a href="#" class="text-xs font-black text-slate-500 hover:text-indigo-600 uppercase">Términos</a>
                <a href="#" class="text-xs font-black text-slate-500 hover:text-indigo-600 uppercase">Privacidad</a>
                <a href="#" class="text-xs font-black text-slate-500 hover:text-indigo-600 uppercase">Contacto</a>
            </div>
        </div>
    </footer>
</div>