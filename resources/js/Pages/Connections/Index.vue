<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    connections: Array,
});

const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref(null);
const testingConnection = ref(false);
const testMessage = ref({ type: '', text: '' });

const form = useForm({
    connection_name: '',
    driver: 'mysql',
    host: '127.0.0.1',
    port: '3306',
    database: '',
    username: '',
    password: '',
});

const openModal = (connection = null) => {
    if (connection) {
        isEditing.value = true;
        editingId.value = connection.id;
        form.connection_name = connection.connection_name;
        form.driver = connection.driver;
        form.host = connection.host;
        form.port = connection.port;
        form.database = connection.database;
        form.username = connection.username;
        form.password = ''; 
    } else {
        isEditing.value = false;
        editingId.value = null;
        form.reset();
    }
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
    testMessage.value = { type: '', text: '' };
};

const submit = () => {
    if (isEditing.value) {
        form.patch(route('connections.update', editingId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('connections.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const activateConnection = (id) => {
    router.patch(route('connections.activate', id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            // Sucesso! O AuthenticatedLayout mostrará a mensagem
        }
    });
};

const testConnection = async () => {
    if (!form.connection_name && !isEditing.value) {
        testMessage.value = { type: 'error', text: 'Preencha os dados básicos antes de testar.' };
        return;
    }
    
    testingConnection.value = true;
    testMessage.value = { type: '', text: '' };
    
    try {
        const response = await axios.post(route('connections.test'), form.data());
        testMessage.value = { type: 'success', text: 'Conexão estabelecida com sucesso!' };
    } catch (error) {
        testMessage.value = { 
            type: 'error', 
            text: 'Erro ao conectar no banco local. Verifique os dados ou contacte a empresa para fornecer as credenciais do banco de dados .' 
        };
    } finally {
        testingConnection.value = false;
    }
};

const deleteConnection = (id) => {
    if (confirm('Tem certeza que deseja remover esta conexão?')) {
        router.delete(route('connections.destroy', id), {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <Head title="Conexões Locais" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-black dark:text-white text-gray-900 tracking-tight">Hub de Conexões</h1>
                    <p class="text-gray-500 font-medium mt-1">Gerencie as pontes entre a nuvem e seus servidores locais.</p>
                </div>
                <button @click="openModal()" class="btn-primary flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                    <span>Nova Conexão</span>
                </button>
            </div>
        </template>

        <div class="mt-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <!-- Grid Connections -->
            <div v-if="connections.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="conn in connections" :key="conn.id" 
                    :class="[conn.is_active ? 'border-primary-500/50 ring-1 ring-primary-500/20' : 'border-gray-500/10', 'glass-card p-6 group transition-all duration-500 relative overflow-hidden']">
                    
                    <div class="flex items-center justify-between mb-6">
                        <div :class="[conn.is_active ? 'bg-primary-500/20 text-primary-500' : 'bg-gray-500/10 text-gray-500', 'p-3 rounded-2xl transition-colors']">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 1.1.9 2 2 2h12a2 2 0 002-2V7M4 7c0-1.1.9-2 2-2h12a2 2 0 012 2M4 7l8-4 8 4M4 17l8 4 8-4m-8-10v10" />
                            </svg>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button v-if="!conn.is_active" @click="activateConnection(conn.id)" class="px-3 py-1 bg-white/5 hover:bg-primary-500/10 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/5 transition-all text-gray-400 hover:text-primary-500">
                                Ativar Agora
                            </button>
                            <span v-else class="bg-primary-500/10 text-primary-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-primary-500/20 shadow-lg shadow-primary-500/10">
                                Conexão Ativa
                            </span>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold dark:text-white text-gray-900 mb-1 transition-colors">{{ conn.connection_name }}</h3>
                    <p class="text-sm font-mono text-gray-500 break-all">{{ conn.username }}@{{ conn.host }}:{{ conn.port }}</p>

                    <div class="mt-6 pt-6 border-t border-gray-500/10 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Base de Dados</span>
                            <span class="text-xs font-bold dark:text-gray-300 text-gray-700 italic">{{ conn.database }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button @click="openModal(conn)" class="p-2 hover:bg-primary-500/10 rounded-lg text-gray-500 hover:text-primary-500 transition-all" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002-2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </button>
                            <button @click="deleteConnection(conn.id)" class="p-2 hover:bg-red-500/10 rounded-lg text-gray-500 hover:text-red-500 transition-all" title="Remover">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="glass-card py-20 text-center">
                <div class="mx-auto w-20 h-20 bg-primary-500/5 rounded-full flex items-center justify-center mb-6 border border-primary-500/10 group animate-pulse">
                    <svg class="w-10 h-10 text-gray-400 group-hover:text-primary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black dark:text-white text-gray-900 mb-2">Ponte não estabelecida</h3>
                <p class="text-gray-500 max-w-sm mx-auto font-medium">Você ainda não conectou nenhum servidor local.</p>
                <button @click="openModal()" class="btn-primary mt-8">Configurar Agora</button>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="isModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm">
            <div class="glass-card w-full max-w-2xl overflow-hidden animate-in zoom-in-95 duration-300 bg-white dark:bg-[#0a0a0a]">
                <div class="p-8 border-b border-gray-500/10 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-black dark:text-white text-gray-900 tracking-tight">
                            {{ isEditing ? 'Editar Conexão' : 'Vincular Servidor' }}
                        </h2>
                        <p class="text-xs text-gray-500 uppercase font-black tracking-widest mt-1">Configurações de infraestrutura</p>
                    </div>
                    <button @click="closeModal" class="text-gray-500 hover:text-primary-500 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Apelido da Unidade</label>
                            <input v-model="form.connection_name" type="text" class="glass-input w-full" placeholder="Ex: Filial Angola" required />
                            <p v-if="form.errors.connection_name" class="text-xs text-red-500">{{ form.errors.connection_name }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Tecnologia</label>
                            <select v-model="form.driver" class="glass-input w-full">
                                <option value="mysql">MySQL / MariaDB</option>
                                <option value="pgsql">PostgreSQL</option>
                                <option value="sqlsrv">SQL Server</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Host / IP</label>
                            <input v-model="form.host" type="text" class="glass-input w-full" required />
                            <p v-if="form.errors.host" class="text-xs text-red-500">{{ form.errors.host }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Porta</label>
                            <input v-model="form.port" type="text" class="glass-input w-full" required />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Banco de Dados</label>
                        <input v-model="form.database" type="text" class="glass-input w-full" required />
                        <p v-if="form.errors.database" class="text-xs text-red-500">{{ form.errors.database }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Usuário</label>
                            <input v-model="form.username" type="text" class="glass-input w-full" required />
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">Senha (Opcional)</label>
                            <input v-model="form.password" type="password" class="glass-input w-full" placeholder="••••••••" />
                            <p v-if="isEditing" class="text-[10px] text-amber-500 font-bold uppercase">Deixe em branco para manter a atual</p>
                        </div>
                    </div>

                    <div v-if="testMessage.text" :class="[testMessage.type === 'success' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : 'bg-red-500/10 text-red-500 border-red-500/20', 'p-4 rounded-xl text-sm font-bold border']">
                        {{ testMessage.text }}
                    </div>

                    <div class="pt-4 bg-gray-500/5 border-t border-gray-500/10 flex flex-col md:flex-row gap-4 items-center justify-between -mx-8 -mb-8 px-8 py-8">
                        <button type="button" @click="testConnection" :disabled="testingConnection" class="btn-secondary w-full md:w-auto text-sm">
                            {{ testingConnection ? 'Autenticando...' : 'Testar Conexão' }}
                        </button>
                        <div class="flex gap-4 w-full md:w-auto">
                            <button type="button" @click="closeModal" class="px-6 py-3 font-bold text-gray-500 hover:text-primary-500 transition-colors text-sm">Cancelar</button>
                            <button type="submit" :disabled="form.processing" class="btn-primary w-full md:w-auto text-sm">
                                {{ isEditing ? 'Atualizar Dados' : 'Salvar Conexão' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
