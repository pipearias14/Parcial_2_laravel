
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({ computers:  Object, filters: Object });
const search = ref(props.filters.search || '');

watch(search, (val) => {
    router.get(route('web.computers.index'), { search: val }, { preserveState: true, replace: true });
});

const deleteComputer = (id) => {
    if(confirm('¿Borrar computador?')) router.delete(route('web.computers.destroy', id));
}
</script>

<template>
    <AppLayout title="Computadores">
        <template #header><h2 class="font-semibold text-xl text-gray-800">Computadores</h2></template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="$page.props.flash.message" class="mb-4 p-4 bg-green-100 text-green-700 border border-green-400 rounded">{{ $page.props.flash.message }}</div>
                <div class="bg-white shadow-xl sm:rounded-lg p-6">
                    <div class="flex justify-between mb-4">
                        <input v-model="search" placeholder="Buscar marca/modelo..." class="border-gray-300 rounded-md">
                        <Link :href="route('web.computers.create')" class="bg-indigo-600 text-white px-4 py-2 rounded">Crear</Link>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Marca/Modelo</th>
                                <th class="px-4 py-2 text-left">Precio</th>
                                <th class="px-4 py-2 text-left">Categoría</th>
                                <th class="px-4 py-2 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="pc in computers.data" :key="pc.id">
                                <td class="px-4 py-2">{{ pc.computer_brand }} - {{ pc.computer_model }}</td>
                                <td class="px-4 py-2">${{ pc.computer_price }}</td>
                                <td class="px-4 py-2">
                                    <span class="bg-gray-100 px-2 py-1 rounded">{{ pc.category ? pc.category.name : 'Sin Categoría' }}</span>
                                </td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    <Link :href="route('web.computers.edit', pc.id)" class="text-yellow-600">Editar</Link>
                                    <button @click="deleteComputer(pc.id)" class="text-red-600">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>