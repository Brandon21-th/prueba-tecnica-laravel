<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { ref, onUnmounted } from 'vue';

// 1. Definir las props que vienen del controlador
const props = defineProps({
    countLotes: Number,
    countVendedores: Number
});

// Obtener el usuario autenticado desde las props de la página
const user = usePage().props.auth.user;
const isLoading = ref(false);

// Escuchar los eventos de inicio y fin de navegación para mostrar el spinner de carga
const removeStartEventListener = router.on('start', () => isLoading.value = true);
const removeFinishEventListener = router.on('finish', () => isLoading.value = false);

// Limpiar los event listeners al desmontar el componente para evitar fugas de memoria
onUnmounted(() => {
    removeStartEventListener();
    removeFinishEventListener();
});
</script>

<template>
    <Head title="Panel de Control" />

    <div v-if="isLoading" class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-80">
        <svg class="w-16 h-16 text-blue-600 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </div>

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Panel de Control</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg border-l-4 border-indigo-500">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-2xl font-bold">¡Bienvenido, {{ user.name }}!</h3>
                        <p class="mt-1 text-gray-600">Desde aquí puedes gestionar las sucursales y el personal.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="relative overflow-hidden bg-blue-500 rounded-lg shadow-lg text-white transform transition duration-300 hover:scale-105 hover:shadow-xl">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-3xl font-bold mb-2">Lotes</h3>
                                    <div class="text-5xl font-black opacity-40">{{ countLotes }}</div>
                                    <p class="text-blue-100 text-lg">Gestión de sucursales operativas</p>
                                </div>
                                
                            </div>
                        </div>
                        <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4zm3 1h6v4H7V5zm1 1v2h4V6H8zm-1 6h2v2H7v-2zm4 0h2v2h-2v-2z"></path></svg>
                        </div>
                        <Link :href="route('lotes.index')" class="block w-full py-3 text-center bg-blue-600 hover:bg-blue-700 font-bold relative z-10 flex items-center justify-center">
                            Ir a Lotes 
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </Link>
                    </div>

                    <div class="relative overflow-hidden bg-green-500 rounded-lg shadow-lg text-white transform transition duration-300 hover:scale-105 hover:shadow-xl">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-3xl font-bold mb-2">Vendedores</h3>
                                     <div class="text-5xl font-black opacity-40">{{ countVendedores }}</div>
                                    <p class="text-green-100 text-lg">Directorio de personal importado</p>
                                </div>
                               
                            </div>
                        </div>
                        <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                        </div>
                        <Link :href="route('vendedores.index')" class="block w-full py-3 text-center bg-green-600 hover:bg-green-700 font-bold relative z-10 flex items-center justify-center">
                            Ir a Vendedores 
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </Link>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>