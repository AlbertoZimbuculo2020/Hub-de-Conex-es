<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    logs: Array,
    hasLogs: Boolean
});

const getLevelColor = (level) => {
    const colors = {
        'emergency': 'bg-red-500/20 text-red-500 border-red-500/30',
        'alert': 'bg-red-500/20 text-red-500 border-red-500/30',
        'critical': 'bg-red-500/20 text-red-500 border-red-500/30',
        'error': 'bg-red-500/10 text-red-400 border-red-500/20',
        'warning': 'bg-amber-500/10 text-amber-500 border-amber-500/20',
        'notice': 'bg-amber-500/10 text-amber-400 border-amber-500/20',
        'info': 'bg-primary-500/10 text-primary-500 border-primary-500/20',
        'debug': 'bg-gray-500/10 text-gray-400 border-gray-500/20',
    };
    return colors[level] || colors['info'];
};

const getLevelIcon = (level) => {
    if (['emergency', 'alert', 'critical', 'error'].includes(level)) {
        return 'error';
    } else if (['warning', 'notice'].includes(level)) {
        return 'warning';
    }
    return 'info';
};
</script>

<template>
    <Head title="Histórico de Eventos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-black dark:text-white text-gray-900 tracking-tight">Histórico de Eventos</h2>
                    <p class="text-gray-500 font-medium mt-1">Acompanhe o que está acontecendo no sistema.</p>
                </div>
                <Link :href="route('dashboard')" class="btn-secondary text-sm px-5 py-2.5">
                    ← Voltar ao Painel
                </Link>
            </div>
        </template>

        <div class="mt-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <!-- Legenda -->
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <span class="text-xs text-gray-500 font-medium">Erro / Crítico</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                    <span class="text-xs text-gray-500 font-medium">Aviso</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-primary-500"></div>
                    <span class="text-xs text-gray-500 font-medium">Informação</span>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-gray-500"></div>
                    <span class="text-xs text-gray-500 font-medium">Debug</span>
                </div>
            </div>

            <div v-if="hasLogs && logs.length > 0" class="space-y-3">
                <div 
                    v-for="(log, index) in logs" 
                    :key="index"
                    class="glass-card p-5 flex flex-col md:flex-row md:items-center gap-4 hover:border-primary-500/20 transition-all"
                >
                    <!-- Ícone e Nível -->
                    <div class="flex items-center space-x-4 md:w-40 flex-shrink-0">
                        <div :class="[getLevelColor(log.level), 'p-2.5 rounded-xl border']">
                            <!-- Ícone Erro -->
                            <svg v-if="getLevelIcon(log.level) === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <!-- Ícone Aviso -->
                            <svg v-else-if="getLevelIcon(log.level) === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <!-- Ícone Info -->
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <span :class="[getLevelColor(log.level).split(' ')[1], 'font-bold text-sm']">{{ log.levelPt }}</span>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-0.5">{{ log.datetime }}</p>
                        </div>
                    </div>

                    <!-- Mensagem -->
                    <div class="flex-1">
                        <p class="dark:text-white text-gray-900 font-medium leading-relaxed">{{ log.message }}</p>
                    </div>
                </div>
            </div>

            <!-- Estado Vazio -->
            <div v-else class="glass-card py-20 text-center">
                <div class="mx-auto w-20 h-20 bg-emerald-500/5 rounded-full flex items-center justify-center mb-6 border border-emerald-500/10">
                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black dark:text-white text-gray-900 mb-2">Tudo Funcionando!</h3>
                <p class="text-gray-500 max-w-sm mx-auto font-medium">Nenhum evento foi registrado recentemente. O sistema está operando normalmente.</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
