<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Negomil - Ponte de Dados Inteligente" />
    
    <div class="min-h-screen bg-var-bg text-var-text transition-colors duration-300 selection:bg-primary-500 selection:text-white overflow-x-hidden">
        <!-- Background Orbs -->
        <div class="fixed top-[-10%] left-[-10%] w-[50%] h-[50%] bg-primary-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="fixed bottom-[-10%] right-[-20%] w-[40%] h-[40%] bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Navigation -->
        <nav class="relative z-50 px-6 py-6 ring-1 ring-white/5 bg-white/5 backdrop-blur-xl">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center space-x-2 group">
                    <img src="/logo_negomil.png" alt="Negomil Logo" class="h-10 md:h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-300">
                </div>

                <div v-if="canLogin" class="flex items-center space-x-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="btn-primary text-sm px-6 py-2.5"
                    >
                        Acessar Painel
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-sm font-bold text-gray-500 hover:text-primary-500 transition-colors px-4 py-2"
                        >
                            Log in
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="btn-primary text-sm px-6 py-2.5"
                        >
                            Registrar-se
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="relative pt-20 pb-16 px-6 text-center lg:pt-32 lg:pb-32 overflow-hidden">
            <div class="max-w-4xl mx-auto relative z-10">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-primary-500/10 border border-primary-500/20 text-primary-500 text-[10px] font-black uppercase tracking-[0.2em] mb-8 animate-in fade-in zoom-in duration-700">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                    </span>
                    <span>Plataforma de Integração de Dados</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black tracking-tight dark:text-white text-gray-900 mb-8 animate-in slide-in-from-bottom-8 duration-700 delay-100">
                    Conecte sua infra <span class="bg-gradient-to-r from-primary-500 to-indigo-500 bg-clip-text text-transparent">local</span> ao mundo.
                </h1>
                
                <p class="text-xl text-gray-500 font-medium mb-12 max-w-2xl mx-auto leading-relaxed animate-in slide-in-from-bottom-8 duration-700 delay-200">
                    O <strong>Servidor Centralizado Negomil</strong> atua como uma ponte inteligente entre seus bancos de dados locais e sua gestão em nuvem. Monitore, explore e gerencie dados em tempo real.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-in slide-in-from-bottom-8 duration-700 delay-300">
                    <Link :href="route('register')" class="btn-primary w-full sm:w-auto px-10 py-4 text-lg group">
                        Começar Agora
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </Link>
                    <a href="#how-it-works" class="px-10 py-4 font-bold text-gray-500 hover:text-primary-500 transition-colors text-lg">
                        Como funciona?
                    </a>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-6xl aspect-square pointer-events-none -z-10 opacity-20">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full border border-primary-500/20 rounded-full animate-[spin_60s_linear_infinite]"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[80%] h-[80%] border border-indigo-500/10 rounded-full animate-[spin_40s_linear_infinite_reverse]"></div>
            </div>
        </header>

        <!-- Product Features -->
        <section class="py-24 px-6 relative z-10 bg-white/5 dark:bg-black/20 backdrop-blur-sm border-y border-white/5">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="glass-card p-10 hover:border-primary-500/40 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-primary-500/10 rounded-2xl flex items-center justify-center text-primary-500 mb-8 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 dark:text-white text-gray-900 group-hover:text-primary-500 transition-colors">Conectividade Híbrida</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Conecte servidores MySQL, PostgreSQL ou SQL Server locais diretamente à nossa plataforma central sem configurações complexas.</p>
                    </div>

                    <div class="glass-card p-10 hover:border-indigo-500/40 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-indigo-500/10 rounded-2xl flex items-center justify-center text-indigo-500 mb-8 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 dark:text-white text-gray-900 group-hover:text-indigo-500 transition-colors">Visualizador em Tempo Real</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Explore tabelas e metadados instantaneamente pelo navegador. Nada de instalar softwares pesados para checar seus dados locais.</p>
                    </div>

                    <div class="glass-card p-10 hover:border-emerald-500/40 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-500 mb-8 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 dark:text-white text-gray-900 group-hover:text-emerald-500 transition-colors">Monitoramento Seguro</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Logs detalhados de todas as interações. Você tem controle total sobre o que acontece na ponte entre sua infra e o hub central.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How it Works (Detailed) -->
        <section id="how-it-works" class="py-32 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-24">
                    <h2 class="text-4xl md:text-5xl font-black dark:text-white text-gray-900 mb-4">A Arquitetura Negomil</h2>
                    <p class="text-gray-500 font-medium max-w-xl mx-auto italic">Entenda como transformamos servidores isolados em uma rede de dados inteligente.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                    <div class="space-y-12">
                        <div class="flex items-start space-x-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-primary-500/10 border border-primary-500/20 flex items-center justify-center text-primary-500 font-black text-xl group-hover:bg-primary-500 group-hover:text-white transition-all">1</div>
                            <div>
                                <h4 class="text-xl font-bold dark:text-white text-gray-900 mb-2">Configure sua Conexão</h4>
                                <p class="text-gray-500 leading-relaxed font-medium">Informe o IP do seu servidor local, usuário e senha da base de dados. O sistema valida a autenticação instantaneamente.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-primary-500/10 border border-primary-500/20 flex items-center justify-center text-primary-500 font-black text-xl group-hover:bg-primary-500 group-hover:text-white transition-all">2</div>
                            <div>
                                <h4 class="text-xl font-bold dark:text-white text-gray-900 mb-2">Ative a Ponte Digital</h4>
                                <p class="text-gray-500 leading-relaxed font-medium">Nosso motor dinâmico estabelece uma conexão temporária segura sempre que você solicita acesso aos dados, garantindo privacidade e agilidade.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6 group">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-primary-500/10 border border-primary-500/20 flex items-center justify-center text-primary-500 font-black text-xl group-hover:bg-primary-500 group-hover:text-white transition-all">3</div>
                            <div>
                                <h4 class="text-xl font-bold dark:text-white text-gray-900 mb-2">Visualize e Tome Decisões</h4>
                                <p class="text-gray-500 leading-relaxed font-medium">No Dashboard da Negomil, você pesquisa tabelas, verifica contagem de registros e monitora a integridade dos seus dados em qualquer lugar do mundo.</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="glass-card p-2 transform rotate-3 hover:rotate-0 transition-transform duration-700 overflow-hidden group shadow-2xl">
                            <div class="bg-[#0a0a0a] rounded-2xl p-8 aspect-video flex flex-col justify-center items-center relative">
                                <!-- Visual representation of the server -->
                                <div class="w-24 h-24 bg-primary-500/20 rounded-full flex items-center justify-center mb-6 animate-pulse">
                                    <svg class="w-12 h-12 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                </div>
                                <div class="text-center">
                                    <div class="h-2 w-32 bg-white/10 rounded-full mx-auto mb-3 overflow-hidden">
                                        <div class="h-full bg-primary-500 w-[60%] animate-[shimmer_2s_infinite]"></div>
                                    </div>
                                    <span class="text-[10px] font-black uppercase text-gray-500 tracking-widest">Negomil Bridge: Online</span>
                                </div>

                                <!-- Floating UI Dots -->
                                <div class="absolute top-10 right-10 w-2 h-2 rounded-full bg-emerald-500 animate-ping"></div>
                                <div class="absolute bottom-10 left-10 w-2 h-2 rounded-full bg-primary-500"></div>
                            </div>
                        </div>
                        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="py-32 px-6">
            <div class="max-w-5xl mx-auto glass-card p-12 md:p-20 text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                
                <h2 class="text-4xl md:text-5xl font-black dark:text-white text-gray-900 mb-8 relative z-10">Simplifique sua Gestão de TI Hoje.</h2>
                <p class="text-lg text-gray-500 font-medium mb-12 max-w-xl mx-auto relative z-10 leading-relaxed italic">
                    "Traga a inteligência da nuvem para os dados que residem no coração da sua empresa."
                </p>
                <Link :href="route('register')" class="btn-primary px-12 py-5 text-xl relative z-10">
                    Criar Minha Conta Gratuitamente
                </Link>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-20 px-6 border-t border-white/5 opacity-80">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center space-x-4">
                    <img src="/logo_negomil.png" alt="Negomil Logo" class="h-8 w-auto grayscale opacity-50">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">© 2026 Negomil Platform. Todos os direitos reservados.</p>
                </div>
                
                <div class="flex items-center space-x-6">
                    <p class="text-[10px] font-black text-gray-600 uppercase tracking-widest leading-loose">
                        Powered by Laravel v{{ laravelVersion }} & PHP v{{ phpVersion }}<br>
                        Infra de Dados de Alta Disponibilidade
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(200%); }
}

@keyframes spin {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}
</style>
