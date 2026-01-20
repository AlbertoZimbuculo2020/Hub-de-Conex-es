<script setup>
import { ref, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();
const user = page.props.auth.user;
const isDark = ref(true);

const showFlash = ref(false);

onMounted(() => {
    if (page.props.flash?.success || page.props.flash?.error) {
        showFlash.value = true;
        setTimeout(() => showFlash.value = false, 5000);
    }
    
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        isDark.value = savedTheme === 'dark';
    } else {
        isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    updateTheme();
});

const toggleTheme = () => {
    isDark.value = !isDark.value;
    localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
    updateTheme();
};

const updateTheme = () => {
    if (isDark.value) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
};
</script>

<template>
    <div class="min-h-screen bg-var-bg transition-colors duration-300 selection:bg-primary-500">
        <!-- Background Orbs -->
        <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>
        <div class="fixed bottom-[-10%] right-[-10%] w-[30%] h-[30%] bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none z-0"></div>

        <!-- Flash Messages -->
        <div v-if="showFlash && ($page.props.flash.success || $page.props.flash.error)" 
            class="fixed top-24 right-6 z-[100] animate-in slide-in-from-right duration-500">
            <div :class="[$page.props.flash.success ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-500' : 'bg-red-500/10 border-red-500/20 text-red-500', 'glass-card px-6 py-4 border flex items-center space-x-3 shadow-2xl']">
                <svg v-if="$page.props.flash.success" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="font-bold text-sm">{{ $page.props.flash.success || $page.props.flash.error }}</span>
                <button @click="showFlash = false" class="ml-4 hover:opacity-70 transition-opacity">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto">
                <div class="glass-card px-6 py-2 flex items-center justify-between shadow-2xl">
                    <div class="flex items-center space-x-8">
                        <!-- Logo Negomil -->
                        <Link :href="route('dashboard')" class="flex items-center group">
                            <img src="/logo_negomil.png" alt="Negomil Logo" class="h-10 md:h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-300">
                        </Link>

                        <!-- Nav Links -->
                        <div class="hidden md:flex items-center space-x-1">
                            <Link 
                                :href="route('dashboard')" 
                                :class="[route().current('dashboard') ? 'bg-primary-500/10 text-primary-500' : 'text-gray-500 hover:text-primary-500 hover:bg-primary-500/5', 'px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300']"
                            >
                                Dashboard
                            </Link>
                            <Link 
                                :href="route('connections.index')" 
                                :class="[route().current('connections.index') ? 'bg-primary-500/10 text-primary-500' : 'text-gray-500 hover:text-primary-500 hover:bg-primary-500/5', 'px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300']"
                            >
                                Conexões
                            </Link>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Theme Toggle -->
                        <button @click="toggleTheme" class="p-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-500 hover:text-primary-500 transition-all">
                            <svg v-if="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                        </button>

                        <div class="hidden sm:flex flex-col items-end mr-2">
                            <span class="text-sm font-bold leading-tight dark:text-white text-gray-900">{{ user.name }}</span>
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Administrador</span>
                        </div>
                        
                        <div class="relative group">
                            <button class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-700 to-gray-800 border border-white/10 flex items-center justify-center hover:border-primary-500/50 transition-all duration-300 overflow-hidden">
                                <span class="text-sm font-bold text-primary-400">{{ user.name.charAt(0) }}</span>
                            </button>
                            
                            <!-- Dropdown -->
                            <div class="absolute right-0 mt-2 w-48 glass-card opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right translate-y-2 group-hover:translate-y-0 p-2 z-50">
                                <Link :href="route('profile.edit')" class="block px-4 py-2 text-sm text-gray-500 hover:text-primary-500 hover:bg-primary-500/5 rounded-xl transition-colors font-bold">Seu Perfil</Link>
                                <div class="h-px bg-white/10 my-1 mx-2"></div>
                                <Link :href="route('logout')" method="post" as="button" class="w-full text-left block px-4 py-2 text-sm text-red-500 hover:bg-red-500/10 rounded-xl transition-colors font-bold">Sair do Sistema</Link>
                            </div>
                        </div>

                        <!-- Mobile Menu Button -->
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="md:hidden p-2 text-gray-400 hover:text-primary-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path v-if="!showingNavigationDropdown" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div v-if="showingNavigationDropdown" class="md:hidden mt-2 max-w-7xl mx-auto z-50">
                <div class="glass-card p-4 space-y-2 shadow-2xl">
                    <Link :href="route('dashboard')" class="block px-4 py-3 rounded-xl text-gray-500 hover:text-primary-500 hover:bg-primary-500/5 transition-all font-bold">Dashboard</Link>
                    <Link :href="route('connections.index')" class="block px-4 py-3 rounded-xl text-gray-500 hover:text-primary-500 hover:bg-primary-500/5 transition-all font-bold">Conexões</Link>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header v-if="$slots.header" class="pt-32 pb-6 px-6 relative z-10">
            <div class="max-w-7xl mx-auto">
                <slot name="header" />
            </div>
        </header>

        <!-- Page Content -->
        <main class="relative z-10 pt-4 pb-20 px-6">
            <div class="max-w-7xl mx-auto">
                <slot />
            </div>
        </main>
    </div>
</template>
