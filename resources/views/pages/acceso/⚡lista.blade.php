<?php

use Livewire\Component;
use App\Models\accesos_logs;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithPagination;

    #[Computed]
    public function logs()
    {
        return accesos_logs::with(['user', 'documento'])
            ->latest()
            ->paginate(15);
    }
};
?>

<div class="p-6 bg-white dark:bg-gray-950 rounded-[2.5rem] shadow-xl border border-gray-100 dark:border-gray-800">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-black text-gray-800 dark:text-white uppercase italic tracking-tighter flex items-center gap-2">
                <span class="p-2 bg-rose-600 rounded-lg shadow-lg shadow-rose-200 dark:shadow-none">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </span>
                Auditoría de Accesos
            </h2>
            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1 italic">Security Monitoring System</p>
        </div>
        <div class="hidden md:block text-right text-emerald-500">
            <span class="text-[10px] font-black uppercase tracking-widest animate-pulse flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                Sincronizado
            </span>
        </div>
    </div>

    <div class="overflow-hidden rounded-3xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/50 shadow-inner">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100 dark:border-gray-800 bg-white/50 dark:bg-gray-800/50">
                    <th class="px-6 py-4">Detalles del Usuario</th>
                    <th class="px-6 py-4">Documento Consultado</th>
                    <th class="px-6 py-4 text-center">Protocolo IP</th>
                    <th class="px-6 py-4 text-right">Fecha y Hora de Acceso</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($this->logs as $log)
                    <tr class="hover:bg-white dark:hover:bg-gray-800 transition-all group">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-800 to-black dark:from-indigo-600 dark:to-purple-700 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-gray-200 dark:shadow-none">
                                    {{ substr($log->user?->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-black text-gray-800 dark:text-gray-100 text-sm uppercase italic tracking-tighter leading-none mb-1">{{ $log->user?->name ?? 'N/A' }}</span>
                                    <span class="text-[10px] text-indigo-500 font-bold tracking-widest uppercase">ID-{{ $log->user_id }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-700 dark:text-gray-300 text-sm leading-tight mb-1">{{ $log->documento?->nombre ?? 'N/A' }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-[9px] font-black text-gray-400 rounded uppercase tracking-tighter border border-gray-200 dark:border-gray-700">Ref: {{ $log->documento_id }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-5 text-center">
                            <span class="font-mono text-xs px-3 py-1.5 bg-white dark:bg-gray-800 rounded-lg text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-gray-700 shadow-sm group-hover:border-indigo-300 transition-colors">
                                {{ $log->ip_address }}
                            </span>
                        </td>

                        <td class="px-6 py-5 text-right">
                            <div class="flex flex-col items-end justify-center leading-none">
                                <span class="text-lg md:text-xl font-black text-gray-900 dark:text-white uppercase italic tracking-tighter mb-1">
                                    {{ $log->created_at->format('d M, Y') }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-black text-rose-500 uppercase tracking-[0.2em] italic">Hora:</span>
                                    <span class="text-xs font-bold font-mono text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-800/50 px-2 py-0.5 rounded">
                                        {{ $log->created_at->format('H:i:s') }}
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-24 text-center opacity-40">
                            <p class="text-gray-500 font-black uppercase italic tracking-[0.3em]">No se han detectado accesos</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 px-4">
        {{ $this->logs->links() }}
    </div>
</div>