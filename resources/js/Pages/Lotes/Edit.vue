<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import { CheckIcon, XMarkIcon } from "@heroicons/vue/24/solid";

// 1. Definir las props que vienen del controlador
const props = defineProps({ lote: Object });

// Formulario para editar lote
const form = useForm({
    nombre: props.lote.nombre,
    direccion: props.lote.direccion,
    identificador_unico: props.lote.identificador_unico,
});

// Función para enviar el formulario de actualización
const submit = () => {
    form.put(route("lotes.update", props.lote.id));
};
</script>

<template>
    <Head title="Editar Lote" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold">Editar Lote: {{ lote.nombre }}</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="block font-medium">Nombre</label>
                            <input
                                v-model="form.nombre"
                                type="text"
                                class="w-full border rounded p-2"
                                :class="{
                                    'border-red-500': form.errors.nombre,
                                }"
                            />
                            <div
                                v-if="form.errors.nombre"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.nombre }}
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium">Dirección</label>
                            <input
                                v-model="form.direccion"
                                type="text"
                                class="w-full border rounded p-2"
                                :class="{
                                    'border-red-500': form.errors.direccion,
                                }"
                            />
                            <div
                                v-if="form.errors.direccion"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.direccion }}
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium">ID Único</label>
                            <input
                                v-model="form.identificador_unico"
                                type="text"
                                class="w-full border rounded p-2"
                                :class="{
                                    'border-red-500':
                                        form.errors.identificador_unico,
                                }"
                            />
                            <div
                                v-if="form.errors.identificador_unico"
                                class="text-red-500 text-sm mt-1"
                            >
                                {{ form.errors.identificador_unico }}
                            </div>
                        </div>

                        <div class="flex gap-2 pt-4 flex-wrap">
                            <!-- ACTUALIZAR -->
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50 transition shadow hover:scale-105"
                            >
                                <CheckIcon
                                    v-if="!form.processing"
                                    class="w-5 h-5"
                                />

                                <svg
                                    v-else
                                    class="animate-spin h-5 w-5"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="white"
                                        stroke-width="4"
                                        fill="none"
                                    />
                                </svg>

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
                                :href="route('lotes.index')"
                                class="flex items-center gap-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition shadow hover:scale-105"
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
