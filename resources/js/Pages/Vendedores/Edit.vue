<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import { CheckIcon, XMarkIcon } from "@heroicons/vue/24/solid";

// 1. Definir las props que vienen del controlador
const props = defineProps({
    vendedor: Object,
    lotes: Array,
});

// Formulario para editar vendedor
const form = useForm({
    nombre: props.vendedor.nombre,
    email: props.vendedor.email,
    lote_id: props.vendedor.lote_id,
});

// Función para enviar el formulario de actualización
const submit = () => {
    form.put(route("vendedores.update", props.vendedor.id));
};
</script>

<template>
    <Head title="Editar Vendedor" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Editar Vendedor</h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label
                                class="block font-medium text-sm text-gray-700"
                                >Nombre</label
                            >
                            <input
                                v-model="form.nombre"
                                type="text"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required
                            />
                        </div>

                        <div>
                            <label
                                class="block font-medium text-sm text-gray-700"
                                >Email</label
                            >
                            <input
                                v-model="form.email"
                                type="email"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required
                            />
                        </div>

                        <div>
                            <label
                                class="block font-medium text-sm text-gray-700"
                                >Asignar Lote</label
                            >
                            <select
                                v-model="form.lote_id"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required
                            >
                                <option
                                    v-for="lote in lotes"
                                    :key="lote.id"
                                    :value="lote.id"
                                >
                                    {{ lote.nombre }}
                                </option>
                            </select>
                        </div>

                        <div
                            class="flex flex-col sm:flex-row justify-end gap-3 pt-4"
                        >
                        <!-- ACTUALIZAR -->
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex items-center justify-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50 transition shadow hover:scale-105"
                            >
                                <CheckIcon class="w-5 h-5" />
                                <span class="hidden sm:inline">
                                    {{
                                        form.processing
                                            ? "Actualizando..."
                                            : "Actualizar"
                                    }}
                                </span>
                            </button>
                            <!-- CANCELAR -->
                            <Link
                                :href="route('vendedores.index')"
                                class="flex items-center justify-center gap-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition shadow hover:scale-105"
                            >
                                <XMarkIcon class="w-5 h-5" />
                                <span class="hidden sm:inline">Cancelar</span>
                            </Link>

                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
