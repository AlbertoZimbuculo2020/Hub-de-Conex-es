<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    logs: String
});
</script>

<template>
    <Head title="Logs do Sistema" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-black dark:text-white text-gray-900 tracking-tight">Logs do Sistema</h2>
                    <p class="text-gray-500 font-medium mt-1">Monitore eventos e erros em tempo real.</p>
                </div>
            </div>
        </template>

        <div class="mt-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="glass-card overflow-hidden">
                <div class="p-4 bg-gray-500/5 border-b border-gray-500/10 flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-widest text-gray-500">Saída de Terminal (Últimas 100 linhas)</span>
                    <div class="flex space-x-2">
                        <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-500/50"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-500/50"></div>
                    </div>
                </div>
                <div class="p-6 overflow-x-auto">
                    <pre class="font-mono text-sm text-gray-400 leading-relaxed whitespace-pre-wrap">{{ logs }}</pre>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
