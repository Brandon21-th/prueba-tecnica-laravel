<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link, router, usePage } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import Swal from "sweetalert2";
import {
    PencilIcon,
    TrashIcon,
    ArrowUpTrayIcon,
} from "@heroicons/vue/24/solid";

// 1. Definir las props que vienen del controlador
const props = defineProps({
    vendedores: Object, // Cambiado de Array a Object por la paginación
    lotes: Array,
    filters: Object,
});

// Campo de búsqueda
const search = ref(props.filters?.search || "");
const page = usePage();

// Detecta cambios en el campo de búsqueda y actualiza la URL con el nuevo filtro
watch(search, (value) => {
    router.get(
        route("vendedores.index"),
        { search: value },
        {
            preserveState: true,
            replace: true,
        },
    );
});

// Formulario para importar vendedores
const importForm = useForm({
    lote_id: "",
});

//Función para importar vendedores desde la API externa
const importar = () => {
    importForm.post(route("vendedores.importar"), {
        onSuccess: () => {
            Swal.fire(
                "¡Éxito!",
                "Vendedores importados correctamente",
                "success",
            );
        },
    });
};

// Función para eliminar un vendedor con confirmación
const eliminarVendedor = (id) => {
    Swal.fire({
        title: "¿Eliminar vendedor?",
        text: "Esta acción no se puede revertir",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#ef4444",
        confirmButtonText: "Sí, eliminar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route("vendedores.destroy", id), {
                preserveScroll: true,
            });
        }
    });
};

// Detecta cuando EL backend envía un mensaje de "success" o "error"
watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            Swal.fire({
                icon: "success",
                title: "¡Hecho!",
                text: flash.success,
                timer: 2000,
                showConfirmButton: false,
            });
        }
        if (flash?.error) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: flash.error,
                confirmButtonColor: "#ef4444",
            });
        }
    },
    { deep: true, immediate: true }
);
</script>
<template>
    <Head title="Vendedores" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Gestión de Vendedores
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div
                    class="bg-white p-6 shadow sm:rounded-lg border-l-4 border-green-500"
                >
                    <h3 class="text-lg font-bold mb-4 text-green-700">
                        Importar Vendedores desde API
                    </h3>
                    <form
                        @submit.prevent="importar"
                        class="flex flex-col md:flex-row gap-4"
                    >
                        <select
                            v-model="importForm.lote_id"
                            class="border rounded p-2 flex-grow"
                            required
                        >
                            <option value="">
                                Seleccione un Lote para asignar...
                            </option>
                            <option
                                v-for="lote in lotes"
                                :key="lote.id"
                                :value="lote.id"
                            >
                                {{ lote.nombre }}
                            </option>
                        </select>
                        <button
                            type="submit"
                            :disabled="importForm.processing"
                            class="flex items-center justify-center gap-2 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 disabled:opacity-50 font-bold transition shadow hover:scale-105"
                        >
                            <ArrowUpTrayIcon
                                v-if="!importForm.processing"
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
                                    importForm.processing
                                        ? "Importando..."
                                        : "Importar Usuarios"
                                }}
                            </span>
                        </button>
                    </form>
                </div>

                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <div
                        class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6"
                    >
                        <h3 class="text-lg font-bold">
                            Directorio de Personal
                        </h3>
                        <div class="relative">
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Buscar vendedor o lote..."
                                class="border rounded-lg p-2 w-64 pl-10 focus:ring-2 focus:ring-green-500 outline-none"
                            />
                            <span class="absolute left-3 top-2.5 text-gray-400">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-gray-100 text-left text-xs uppercase font-semibold text-gray-600 tracking-wider"
                                >
                                    <th class="p-4">Nombre</th>
                                    <th class="p-4">Email</th>
                                    <th class="p-4">Lote Asignado</th>
                                    <th class="p-4 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr
                                    v-for="vendedor in vendedores.data"
                                    :key="vendedor.id"
                                    class="hover:bg-gray-50 transition"
                                >
                                    <td class="p-4 font-medium text-gray-900">
                                        {{ vendedor.nombre }}
                                    </td>
                                    <td class="p-4 text-gray-600">
                                        {{ vendedor.email }}
                                    </td>
                                    <td class="p-4">
                                        <span
                                            v-if="vendedor.lote"
                                            class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold"
                                        >
                                            {{ vendedor.lote.nombre }}
                                        </span>
                                        <span
                                            v-else
                                            class="text-gray-400 italic text-sm"
                                            >Sin asignar</span
                                        >
                                    </td>
                                    <td class="p-4">
                                        <div
                                            class="flex justify-center gap-2 flex-wrap"
                                        >
                                            <!-- EDITAR -->
                                            <Link
                                                :href="
                                                    route(
                                                        'vendedores.edit',
                                                        vendedor.id,
                                                    )
                                                "
                                                class="flex items-center gap-1 bg-yellow-500 text-white px-3 py-2 rounded text-sm hover:bg-yellow-600 transition"
                                                title="Editar vendedor"
                                            >
                                                <PencilIcon class="w-4 h-4" />
                                                <span class="hidden sm:inline"
                                                    >Editar</span
                                                >
                                            </Link>

                                            <!-- ELIMINAR -->
                                            <button
                                                @click="
                                                    eliminarVendedor(
                                                        vendedor.id,
                                                    )
                                                "
                                                class="flex items-center gap-1 bg-red-500 text-white px-3 py-2 rounded text-sm hover:bg-red-600 transition"
                                                title="Eliminar vendedor"
                                            >
                                                <TrashIcon class="w-4 h-4" />
                                                <span class="hidden sm:inline"
                                                    >Eliminar</span
                                                >
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div
                        class="mt-6 flex flex-col md:flex-row justify-between items-center bg-gray-50 p-4 rounded-lg border border-gray-100"
                    >
                        <div class="text-sm text-gray-700 mb-4 md:mb-0">
                            Mostrando
                            <span class="font-bold">{{
                                vendedores.from || 0
                            }}</span>
                            a
                            <span class="font-bold">{{
                                vendedores.to || 0
                            }}</span>
                            de
                            <span class="font-bold">{{
                                vendedores.total
                            }}</span>
                            vendedores
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <template
                                v-for="(link, k) in vendedores.links"
                                :key="k"
                            >
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    class="px-3 py-1 border rounded-md text-sm transition"
                                    :class="{
                                        'bg-green-600 text-white border-green-600':
                                            link.active,
                                        'bg-white text-gray-700 hover:bg-gray-100':
                                            !link.active,
                                    }"
                                    v-html="link.label"
                                />
                                <span
                                    v-else
                                    class="px-3 py-1 border rounded-md text-sm text-gray-400 bg-white"
                                    v-html="link.label"
                                ></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
