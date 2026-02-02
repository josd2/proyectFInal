<?php

use Livewire\Component;
use App\models\User;
use App\models\Compra;
use App\models\Documento;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $usuarioid = null;
    public $nombre;
    public $correo;
    public $estado;
    public function mount($item = null){
        $user = $item ? (object)$item : Auth::user();
        
        $this->usuarioid = $user->id ?? $user['id'];
        $this->nombre = $user->name ?? $user['name'];
        $this->correo = $user->email ?? $user['email'];
        $this->estado = $user->estado ?? $user['estado'];
    }

    #[Computed]
    public function compras(){
        return Compra::with('documento')
            ->where('user_id', $this->usuarioid)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }
};
?>


<div class="space-y-6">
    <div class="flex items-center justify-between border-b dark:border-gray-800 pb-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter">{{ $nombre }}</h3>
                <p class="text-xs text-gray-400 font-bold tracking-widest">{{ $correo }} • <span class="text-indigo-500">{{ $estado }}</span></p>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        @forelse($this->compras as $item)
            <div class="group bg-gray-50 dark:bg-gray-800/40 border border-gray-100 dark:border-gray-700 rounded-3xl p-5 transition-all hover:bg-white dark:hover:bg-gray-800 hover:shadow-xl hover:shadow-indigo-500/5">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">Orden #{{ $item->id }}</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-tighter {{ $item->estado == 'activo' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                {{ $item->estado }}
                            </span>
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 text-lg leading-tight">
                            {{ $item->documento?->nombre ?? 'Documento Eliminado' }}
                        </h4>
                        <p class="text-xs text-gray-400 font-medium">{{ $item->created_at->format('d M, Y • H:i') }}</p>
                    </div>

                    <div class="flex items-center gap-6 w-full md:w-auto justify-between md:justify-end border-t md:border-none pt-4 md:pt-0">
                        <div class="text-right">
                            <span class="block text-xs font-black text-gray-400 uppercase tracking-widest">Inversión</span>
                            <span class="text-xl font-black text-gray-900 dark:text-white">${{ number_format($item->total, 2) }}</span>
                        </div>

                        <div class="flex gap-2">
                            @foreach(['qrDir' => 'QR', 'comprobanteDir' => 'Voucher'] as $field => $label)
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = true" class="flex flex-col items-center group/btn">
                                        <img src="{{ asset('storage/' . $item->$field) }}" class="w-10 h-10 rounded-xl object-cover border-2 border-white dark:border-gray-700 shadow-sm group-hover/btn:ring-2 ring-indigo-500 transition-all">
                                        <span class="text-[8px] font-black uppercase mt-1 text-gray-400 group-hover/btn:text-indigo-500">{{ $label }}</span>
                                    </button>

                                    <div x-show="open" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4" @keydown.escape.window="open = false">
                                        <button @click="open = false" class="absolute top-6 right-6 text-white bg-white/10 p-2 rounded-full backdrop-blur-md hover:bg-white/20 transition-all">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                        <img src="{{ asset('storage/' . $item->$field) }}" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl border-4 border-white">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-12 text-center border-2 border-dashed border-gray-100 dark:border-gray-800 rounded-[2rem]">
                <p class="text-gray-400 font-black uppercase italic tracking-tighter">No hay registros de compras</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $this->compras->links() }}
    </div>
</div>