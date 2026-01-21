<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    table: String,
    columns: Array,
    records: Array,
    dbError: String,
});
</script>

<template>
    <Head :title="`Tabela: ${table}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-1">
                        <Link :href="route('dashboard')" class="hover:text-primary-500 transition-colors">Dashboard</Link>
                        <span>/</span>
                        <span class="font-bold text-gray-700 dark:text-gray-300">{{ table }}</span>
                    </div>
                    <h2 class="text-3xl font-black dark:text-white text-gray-900 tracking-tight">Visualizando Dados</h2>
                </div>
            </div>
        </template>

        <div class="py-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            
            <!-- Error State -->
            <div v-if="dbError" class="p-6 bg-red-500/10 border border-red-500/20 rounded-2xl flex items-center space-x-4 text-red-500 mb-8">
                <div class="p-3 bg-red-500/20 rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Erro ao acessar dados</h3>
                    <p class="text-sm opacity-80">{{ dbError }}</p>
                </div>
            </div>

            <div v-else class="glass-card overflow-hidden">
                <div class="p-6 border-b border-gray-500/10 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-lg dark:text-white text-gray-900">{{ table }}</h3>
                        <p class="text-xs text-gray-500 uppercase tracking-widest font-bold mt-1">Exibindo primeiros 100 registros</p>
                    </div>
                    <div class="px-3 py-1 bg-primary-500/10 text-primary-500 rounded-lg text-xs font-black uppercase tracking-widest border border-primary-500/20">
                        {{ records.length }} Registros
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-gray-500/5 uppercase tracking-wider text-xs font-bold text-gray-500">
                            <tr>
                                <th v-for="col in columns" :key="col" class="px-6 py-4 border-b border-gray-500/10">
                                    {{ col }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-500/10">
                            <tr v-for="(row, idx) in records" :key="idx" class="hover:bg-primary-500/5 transition-colors">
                                <td v-for="col in columns" :key="col" class="px-6 py-4 dark:text-gray-300 text-gray-700 font-mono text-xs">
                                    {{ row[col] }}
                                </td>
                            </tr>
                            <tr v-if="records.length === 0">
                                <td :colspan="columns.length" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 mb-3 text-gray-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                        <span class="font-medium">Tabela vazia</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
