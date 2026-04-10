<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, router, usePage, Link } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import Swal from "sweetalert2";
import { PencilIcon, TrashIcon } from "@heroicons/vue/24/solid";

// 1. CORRECCIÓN: 'lotes' debe ser Object (para paginación) y añadimos 'filters'
const props = defineProps({
    lotes: Object,
    filters: Object,
});

// 2. CORRECCIÓN: Usamos 'usePage' para acceder a los props de la página, incluyendo 'flash'
const page = usePage();

// 3. Lógica de búsqueda
const search = ref(props.filters?.search || "");
watch(search, (value) => {
    router.get(
        route("lotes.index"),
        { search: value },
        {
            preserveState: true,
            replace: true,
        },
    );
});

// Formulario para crear nuevo lote
const form = useForm({
    nombre: "",
    direccion: "",
    identificador_unico: "",
});

// Función para enviar el formulario de creación
const submit = () => {
    form.post(route("lotes.store"), {
        onSuccess: () => form.reset(),
    });
};

// Función para eliminar lote con confirmación
const eliminarLote = (id) => {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Si el lote tiene vendedores, no se podrá eliminar.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#4f46e5",
        cancelButtonColor: "#ef4444",
        confirmButtonText: "Sí, eliminar",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route("lotes.destroy", id), { preserveScroll: true });
        }
    });
};
// 4. Manejo de mensajes flash para mostrar alertas de éxito o error
watch(
    () => page.props.flash,
    (flash) => {
        if (!flash) return;
        if (flash.success) {
            Swal.fire({
                icon: "success",
                title: "¡Hecho!",
                text: flash.success,
                timer: 3000,
                showConfirmButton: false,
            });
        }
        if (flash.error) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: flash.error,
                confirmButtonColor: "#ef4444",
            });
        }
    },
    { deep: true, immediate: true },
);
</script>

<template>
    <Head title="Gestión de Lotes" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Gestión de Lotes
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <h3 class="text-lg font-bold mb-4">Registrar Nuevo Lote</h3>
                    <form
                        @submit.prevent="submit"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4"
                    >
                        <input
                            v-model="form.nombre"
                            type="text"
                            placeholder="Nombre"
                            class="border rounded p-2"
                            required
                        />
                        <input
                            v-model="form.direccion"
                            type="text"
                            placeholder="Dirección"
                            class="border rounded p-2"
                            required
                        />
                        <input
                            v-model="form.identificador_unico"
                            type="text"
                            placeholder="ID Único"
                            class="border rounded p-2"
                            required
                        />
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ form.processing ? "Guardando..." : "Guardar" }}
                        </button>
                    </form>
                </div>

                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Listado de Lotes</h3>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Buscar..."
                            class="border rounded p-2 w-64"
                        />
                    </div>

                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left text-sm uppercase">
                                <th class="p-3">ID Único</th>
                                <th class="p-3">Nombre</th>
                                <th class="p-3">Dirección</th>
                                <th class="p-3 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="lote in lotes.data"
                                :key="lote.id"
                                class="border-b hover:bg-gray-50"
                            >
                                <td class="p-3 font-mono text-sm">
                                    {{ lote.identificador_unico }}
                                </td>
                                <td class="p-3 font-semibold">
                                    {{ lote.nombre }}
                                </td>
                                <td class="p-3 text-gray-600">
                                    {{ lote.direccion }}
                                </td>
                                <td class="p-3">
                                    <div
                                        class="flex justify-center gap-2 flex-wrap"
                                    >
                                        <!-- EDITAR -->
                                        <Link
                                            :href="route('lotes.edit', lote.id)"
                                            class="flex items-center gap-1 bg-yellow-500 text-white px-3 py-2 rounded text-sm hover:bg-yellow-600 transition"
                                        >
                                            <PencilIcon class="w-4 h-4" />
                                            <span class="hidden sm:inline"
                                                >Editar</span
                                            >
                                        </Link>

                                        <!-- ELIMINAR -->
                                        <button
                                            @click="eliminarLote(lote.id)"
                                            class="flex items-center gap-1 bg-red-500 text-white px-3 py-2 rounded text-sm hover:bg-red-600 transition"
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

                    <div
                        class="mt-6 flex justify-between items-center bg-gray-50 p-4 rounded"
                    >
                        <div class="text-sm text-gray-600">
                            Mostrando {{ lotes.from }} - {{ lotes.to }} de
                            {{ lotes.total }}
                        </div>
                        <div class="flex gap-1">
                            <template v-for="(link, k) in lotes.links" :key="k">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    class="px-3 py-1 border rounded text-sm"
                                    :class="{
                                        'bg-indigo-600 text-white': link.active,
                                        'bg-white': !link.active,
                                    }"
                                    v-html="link.label"
                                />
                                <span
                                    v-else
                                    class="px-3 py-1 border rounded text-sm text-gray-400"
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
