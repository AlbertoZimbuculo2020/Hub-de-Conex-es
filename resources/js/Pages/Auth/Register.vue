<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Registro - Negomil" />
    <div class="min-h-screen bg-gray-100 dark:bg-[#050505] overflow-hidden font-sans selection:bg-primary-500 selection:text-white">
        <!-- Background Orbs -->
        <div class="fixed top-[-10%] right-[-10%] w-[45%] h-[45%] bg-indigo-600/10 dark:bg-indigo-600/15 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="fixed bottom-[-10%] left-[-10%] w-[35%] h-[35%] bg-primary-600/10 dark:bg-primary-600/15 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Card Container -->
        <div class="flex items-center justify-center min-h-screen px-6 py-12 relative z-10">
            <div class="glass-card w-full max-w-md p-8 backdrop-blur-2xl bg-white/80 dark:bg-white/5">
                <div class="text-center mb-8">
                    <img src="/logo_negomil.png" alt="Negomil" class="mx-auto h-12 w-auto mb-4" />
                    <h1 class="text-3xl font-black text-gray-900 dark:text-white">Crie sua Conta</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Junte‑se à rede de dados inteligente</p>
                </div>
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nome Completo</label>
                        <input v-model="form.name" type="text" required class="glass-input w-full" placeholder="Alberto Zimbuculo" />
                        <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">E‑mail Corporativo</label>
                        <input v-model="form.email" type="email" required class="glass-input w-full" placeholder="exemplo@empresa.com" />
                        <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Senha de Acesso</label>
                        <input v-model="form.password" type="password" required class="glass-input w-full" placeholder="Mínimo 8 caracteres" />
                        <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Confirmar Senha</label>
                        <input v-model="form.password_confirmation" type="password" required class="glass-input w-full" placeholder="Repita a senha" />
                        <div v-if="form.errors.password_confirmation" class="text-red-500 text-xs mt-1">{{ form.errors.password_confirmation }}</div>
                    </div>
                    <button type="submit" :disabled="form.processing" class="btn-primary w-full flex items-center justify-center space-x-2">
                        <span v-if="form.processing" class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                        <span>{{ form.processing ? 'Processando...' : 'Criar minha Conta' }}</span>
                    </button>
                </form>
                <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    Já possui acesso? <Link :href="route('login')" class="text-primary-500 hover:text-primary-400 font-bold ml-1">Fazer Login</Link>
                </div>
            </div>
        </div>
        <footer class="text-center text-xs text-gray-400 dark:text-gray-600 py-8">
            Negomil Platform © 2026
        </footer>
    </div>
</template>
