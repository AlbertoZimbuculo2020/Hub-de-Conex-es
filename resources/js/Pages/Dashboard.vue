<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    activeConnection: Object,
    connections: Array,
    tables: Array,
    dbError: String,
    dbSize: Number,
    dbSizeFormatted: String,
    activeConnectionsCount: Number,
    totalConnectionsCount: Number,
});

const searchQuery = ref('');
const tableSearchQuery = ref('');

// Filtro de conexões
const filteredConnections = computed(() => {
    if (!searchQuery.value) return props.connections;
    const query = searchQuery.value.toLowerCase();
    return props.connections.filter(c => 
        c.connection_name.toLowerCase().includes(query) || 
        c.database.toLowerCase().includes(query) ||
        c.host.toLowerCase().includes(query)
    );
});

// Filtro de tabelas
const filteredTables = computed(() => {
    if (!tableSearchQuery.value) return props.tables;
    const query = tableSearchQuery.value.toLowerCase();
    return props.tables.filter(t => t.name.toLowerCase().includes(query));
});

const activateConnection = (id) => {
    router.patch(route('connections.activate', id), {}, {
        preserveScroll: true
    });
};

const viewTable = (tableName) => {
    router.get(route('tables.show', tableName));
};

const stats = [
    { 
        name: 'Conexão Atual', 
        value: props.activeConnection ? props.activeConnection.connection_name : 'Nenhuma', 
        icon: 'database', 
        color: props.activeConnection ? 'text-emerald-500' : 'text-gray-500' 
    },
    { 
        name: 'Armazenamento', 
        value: props.dbSizeFormatted || '0 B', 
        icon: 'storage', 
        color: 'text-amber-500' 
    },
    { 
        name: 'Tabelas Locais', 
        value: props.tables?.length.toString() || '0', 
        icon: 'table', 
        color: 'text-primary-500' 
    },
    { 
        name: 'Status', 
        value: props.dbError ? 'Erro' : (props.activeConnection ? 'Online' : 'Offline'), 
        icon: 'lightning', 
        color: props.dbError ? 'text-red-500' : (props.activeConnection ? 'text-emerald-500' : 'text-amber-500') 
    },
];
</script>

<template>
    <Head title="Dashboard Principal" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-3xl font-black dark:text-white text-gray-900 tracking-tight">Centro de Comando</h2>
                    <p class="text-gray-500 font-medium mt-1">Gerencie e explore suas pontes de dados em um só lugar.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <Link :href="route('api-integration.index')" class="btn-secondary text-sm px-5 py-2.5 flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        <span>Integração API</span>
                    </Link>
                    <Link :href="route('logs.index')" class="btn-secondary text-sm px-5 py-2.5">Sistema de Logs</Link>
                    <Link :href="route('connections.index')" class="btn-primary text-sm px-5 py-2.5">Configurar Pontes</Link>
                </div>
            </div>
        </template>

        <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div v-for="stat in stats" :key="stat.name" class="glass-card p-6 flex items-center justify-between group hover:border-primary-500/30 transition-all duration-500">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">{{ stat.name }}</p>
                        <p class="text-2xl font-black dark:text-white text-gray-900">{{ stat.value }}</p>
                    </div>
                    <div :class="['p-4 rounded-2xl bg-primary-500/5 group-hover:scale-110 transition-transform duration-500', stat.color]">
                        <svg v-if="stat.icon === 'database'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 1.1.9 2 2 2h12a2 2 0 002-2V7M4 7c0-1.1.9-2 2-2h12a2 2 0 012 2M4 7l8-4 8 4M4 17l8 4 8-4m-8-10v10" /></svg>
                        <svg v-if="stat.icon === 'storage'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                        <svg v-if="stat.icon === 'table'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                        <svg v-if="stat.icon === 'lightning'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Seletor Lateral de Conexões -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="glass-card p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-bold dark:text-white text-gray-900 tracking-tight">Minhas Conexões</h3>
                            <span class="text-[10px] font-black bg-primary-500/10 text-primary-500 px-2 py-1 rounded-lg uppercase italic">{{ connections.length }} Total</span>
                        </div>

                        <!-- Busca de Conexões -->
                        <div class="relative mb-6">
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Filtrar por nome ou host..." 
                                class="glass-input w-full text-sm pl-10"
                            />
                            <svg class="w-4 h-4 absolute left-3 top-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </div>

                        <div class="space-y-3 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                            <div 
                                v-for="conn in filteredConnections" 
                                :key="conn.id"
                                @click="activateConnection(conn.id)"
                                :class="[
                                    conn.is_active ? 'border-primary-500/40 bg-primary-500/5' : 'border-gray-500/10 hover:border-primary-500/20 hover:bg-white/5',
                                    'p-4 rounded-xl border cursor-pointer transition-all group relative'
                                ]"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="truncate mr-4">
                                        <h4 :class="[conn.is_active ? 'text-primary-500' : 'dark:text-white text-gray-900', 'font-bold text-sm truncate']">{{ conn.connection_name }}</h4>
                                        <p class="text-[10px] text-gray-500 font-mono mt-1 truncate">{{ conn.host }} | {{ conn.database }}</p>
                                    </div>
                                    <div v-if="conn.is_active" class="flex-shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-primary-500 animate-pulse"></div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="filteredConnections.length === 0" class="py-10 text-center opacity-50">
                                <p class="text-sm text-gray-500">Nenhuma conexão encontrada.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Explorador de Tabelas Principal -->
                <div class="lg:col-span-8">
                    <div class="glass-card p-8 min-h-[600px]">
                        <div v-if="activeConnection">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="text-xl font-black dark:text-white text-gray-900">{{ activeConnection.connection_name }}</h3>
                                        <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-500 rounded text-[10px] font-black uppercase tracking-widest border border-emerald-500/20">Ativo</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">Esquema: <span class="font-mono">{{ activeConnection.database }}</span> em {{ activeConnection.host }}</p>
                                </div>
                                
                                <!-- Busca de Tabelas -->
                                <div class="relative w-full md:w-64">
                                    <input 
                                        v-model="tableSearchQuery"
                                        type="text" 
                                        placeholder="Pesquisar tabela..." 
                                        class="glass-input w-full text-xs pl-9 py-2"
                                    />
                                    <svg class="w-3.5 h-3.5 absolute left-3 top-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                            </div>

                            <!-- Alert Error -->
                            <div v-if="dbError" class="p-4 bg-red-500/10 border border-red-500/20 rounded-2xl flex items-center space-x-3 text-red-500 mb-8">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span class="font-bold text-sm">{{ dbError }}</span>
                            </div>

                            <div v-if="filteredTables.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                <div @click="viewTable(table.name)" v-for="table in filteredTables" :key="table.name" class="p-5 bg-gray-500/5 border border-gray-500/10 rounded-2xl hover:border-primary-500/30 transition-all group cursor-pointer shadow-sm hover:shadow-primary-500/5">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="p-2 bg-primary-500/10 rounded-lg group-hover:bg-primary-500/20 transition-colors">
                                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-[10px] text-amber-500 font-black uppercase tracking-tighter">{{ table.sizeFormatted }}</span>
                                            <span class="text-[10px] text-gray-500 font-black uppercase tracking-tighter">{{ table.count }} Rows</span>
                                        </div>
                                    </div>
                                    <h4 class="font-bold dark:text-white text-gray-900 group-hover:text-primary-500 transition-colors truncate text-sm uppercase">{{ table.name }}</h4>
                                </div>
                            </div>

                            <div v-else-if="tables.length > 0" class="py-20 text-center border-2 border-dashed border-gray-500/10 rounded-3xl">
                                <p class="text-gray-500 font-medium">Nenhuma tabela corresponde à sua pesquisa.</p>
                            </div>

                            <div v-else class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-gray-500/10 rounded-3xl">
                                <div class="p-6 bg-white/5 rounded-full mb-4">
                                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                                </div>
                                <h4 class="text-lg font-bold dark:text-white text-gray-900">Banco de Dados Vazio</h4>
                                <p class="text-sm text-gray-500 max-w-xs mx-auto mt-1">Nenhuma tabela foi encontrada no esquema selecionado.</p>
                            </div>
                        </div>

                        <!-- Estado Sem Conexão -->
                        <div v-else class="flex flex-col items-center justify-center py-32 text-center">
                            <div class="p-8 bg-primary-500/5 rounded-full mb-6 border border-primary-500/10 animate-pulse">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <h4 class="text-2xl font-black dark:text-white text-gray-900">Pronto para Conectar</h4>
                            <p class="text-sm text-gray-500 max-w-xs mx-auto mt-2">Selecione uma conexão na lista lateral ou crie uma nova para começar a explorar seus dados.</p>
                            <Link :href="route('connections.index')" class="btn-primary mt-8 px-8">Criar Nova Ponte</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: rgba(59, 130, 246, 0.2); /* hex de primary-500 aproximado */
    border-radius: 9999px;
}
</style>
