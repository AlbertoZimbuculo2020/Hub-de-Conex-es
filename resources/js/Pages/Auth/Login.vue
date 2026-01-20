<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login - Negomil" />
    <div class="min-h-screen bg-gray-100 dark:bg-[#050505] overflow-hidden font-sans selection:bg-primary-500 selection:text-white">
        <!-- Background Orbs -->
        <div class="fixed top-[-10%] left-[-10%] w-[45%] h-[45%] bg-primary-600/10 dark:bg-primary-600/15 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="fixed bottom-[-10%] right-[-10%] w-[35%] h-[35%] bg-indigo-600/10 dark:bg-indigo-600/15 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Card Container -->
        <div class="flex items-center justify-center min-h-screen px-6 relative z-10">
            <div class="glass-card w-full max-w-md p-8 backdrop-blur-2xl bg-white/80 dark:bg-white/5">
                <div class="text-center mb-8">
                    <img src="/logo_negomil.png" alt="Negomil" class="mx-auto h-12 w-auto mb-4" />
                    <h1 class="text-3xl font-black text-gray-900 dark:text-white">Bem‑vindo de volta</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Acesse sua plataforma centralizada</p>
                </div>
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">E‑mail Corporativo</label>
                        <input v-model="form.email" type="email" required class="glass-input w-full" placeholder="admin@empresa.com" />
                        <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">Senha</label>
                            <Link v-if="canResetPassword" :href="route('password.request')" class="text-xs text-primary-500 hover:text-primary-400">Esqueceu?</Link>
                        </div>
                        <input v-model="form.password" type="password" required class="glass-input w-full" placeholder="••••••••" />
                        <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" v-model="form.remember" class="w-4 h-4 rounded border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 text-primary-600 focus:ring-primary-600" />
                        <span class="text-sm text-gray-600 dark:text-gray-400">Manter conectado</span>
                    </div>
                    <button type="submit" :disabled="form.processing" class="btn-primary w-full flex items-center justify-center space-x-2">
                        <span v-if="form.processing" class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                        <span>{{ form.processing ? 'Autenticando...' : 'Entrar no Sistema' }}</span>
                    </button>
                </form>
                <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    Ainda não tem conta? <Link :href="route('register')" class="text-primary-500 hover:text-primary-400 font-bold ml-1">Solicitar Acesso</Link>
                </div>
            </div>
        </div>
        <footer class="text-center text-xs text-gray-400 dark:text-gray-600 py-8">
            Negomil Platform © 2026
        </footer>
    </div>
</template>
