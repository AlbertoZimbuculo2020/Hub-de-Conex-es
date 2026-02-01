<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    user: Object,
    hasToken: Boolean,
    token_generated: Boolean,
    generated_token: String,
    success_message: String,
});

const generatedToken = ref(null);
const showToken = ref(false);
const isGenerating = ref(false);

// Monitorar mudanças no flash (dados temporários do Inertia)
import { watch, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const flash = computed(() => page.props.flash);

watch(() => flash.value?.token_generated, (newVal) => {
    if (newVal && flash.value?.generated_token) {
        generatedToken.value = flash.value.generated_token;
        showToken.value = true;
    }
}, { immediate: true });

const generateToken = async () => {
    if (!confirm('Tem certeza que deseja gerar um novo token? O token anterior será invalidado.')) {
        return;
    }

    isGenerating.value = true;

    router.post(route('api.generate-token'), {}, {
        preserveScroll: true,
        onFinish: () => {
            isGenerating.value = false;
        }
    });
};

const copyToken = () => {
    if (generatedToken.value) {
        navigator.clipboard.writeText(generatedToken.value);
        alert('Token copiado para a área de transferência!');
    }
};

const hubUrl = window.location.origin;
</script>

<template>
    <Head title="Integração API" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="text-3xl font-black dark:text-white text-gray-900 tracking-tight">Integração com Sistemas Externos</h2>
                    <p class="text-gray-500 font-medium mt-1">Configure a conexão do Hub com o Sistema Negomil e outros sistemas.</p>
                </div>
            </div>
        </template>

        <div class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <!-- Informações da Integração -->
            <div class="glass-card p-8">
                <div class="flex items-start space-x-4 mb-6">
                    <div class="p-4 bg-primary-500/10 rounded-xl">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold dark:text-white text-gray-900 mb-2">Token de Acesso à API</h3>
                        <p class="text-sm text-gray-500">
                            O token permite que sistemas externos (como o Sistema Negomil) consultem suas credenciais de banco de dados armazenadas no Hub.
                        </p>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Status Atual -->
                    <div class="p-4 bg-gray-500/5 border border-gray-500/10 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status do Token</p>
                                <p class="text-lg font-black dark:text-white text-gray-900">
                                    {{ hasToken ? 'Token Ativo' : 'Nenhum Token Gerado' }}
                                </p>
                            </div>
                            <div :class="hasToken ? 'bg-green-500/20 text-green-500' : 'bg-amber-500/20 text-amber-500'" class="px-4 py-2 rounded-lg">
                                <span class="text-xs font-black uppercase">{{ hasToken ? '✓ Configurado' : '⚠ Pendente' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Botão Gerar Token -->
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-bold dark:text-white text-gray-900 mb-1">
                                {{ hasToken ? 'Regenerar Token de Acesso' : 'Gerar Token de Acesso' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ hasToken ? 'Atenção: Ao regenerar o token, o anterior será invalidado.' : 'Crie um token para permitir a integração.' }}
                            </p>
                        </div>
                        <button 
                            @click="generateToken" 
                            :disabled="isGenerating"
                            class="btn-primary px-6 py-3 text-sm"
                        >
                            {{ isGenerating ? 'Gerando...' : (hasToken ? '🔄 Regenerar Token' : '✨ Gerar Token') }}
                        </button>
                    </div>

                    <!-- Exibir Token Gerado -->
                    <div v-if="showToken && generatedToken" class="p-6 bg-green-500/10 border-2 border-green-500/30 rounded-2xl space-y-4">
                        <div class="flex items-center space-x-3 mb-4">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h4 class="text-lg font-black text-green-500">Token Gerado com Sucesso!</h4>
                        </div>
                        
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Seu Token de API</p>
                            <div class="flex items-center space-x-2">
                                <div class="flex-1 p-3 bg-gray-900/50 border border-gray-700 rounded-lg font-mono text-xs text-green-400 break-all">
                                    {{ generatedToken }}
                                </div>
                                <button @click="copyToken" class="btn-secondary px-4 py-3 text-xs">
                                    📋 Copiar
                                </button>
                            </div>
                        </div>

                        <div class="p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl">
                            <p class="text-xs font-bold text-amber-600 dark:text-amber-500">
                                🔒 <strong>IMPORTANTE:</strong> Guarde este token em local seguro. Por motivos de segurança, ele não será exibido novamente.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instruções de Configuração -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold dark:text-white text-gray-900 mb-6 flex items-center space-x-3">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Como Configurar no Sistema Negomil</span>
                </h3>

                <div class="space-y-6">
                    <div class="p-4 bg-gray-500/5 border-l-4 border-primary-500 rounded-lg">
                        <p class="text-sm font-bold dark:text-white text-gray-900 mb-2">1️⃣ No Sistema Negomil, configure as variáveis:</p>
                        <div class="font-mono text-xs bg-gray-900/50 p-4 rounded-lg text-gray-300 space-y-1">
                            <p><span class="text-green-400">HUB_URL</span>=<span class="text-yellow-400">{{ hubUrl }}</span></p>
                            <p><span class="text-green-400">HUB_USER_ID</span>=<span class="text-yellow-400">{{ user.id }}</span></p>
                            <p><span class="text-green-400">HUB_API_TOKEN</span>=<span class="text-yellow-400">[SEU_TOKEN_AQUI]</span></p>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-500/5 border-l-4 border-primary-500 rounded-lg">
                        <p class="text-sm font-bold dark:text-white text-gray-900 mb-2">2️⃣ No login do Sistema Negomil, clique em:</p>
                        <div class="flex items-center space-x-2 mt-2">
                            <div class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm">
                                <span class="text-blue-600 mr-2">⚙️</span>
                                <span class="text-blue-900 font-bold">Configurar Servidor Local</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-500/5 border-l-4 border-emerald-500 rounded-lg">
                        <p class="text-sm font-bold dark:text-white text-gray-900 mb-2">3️⃣ Configure suas credenciais de banco de dados aqui no Hub</p>
                        <p class="text-xs text-gray-500">O Sistema Negomil usará automaticamente a conexão ativa configurada.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
