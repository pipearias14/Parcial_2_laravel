<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({ category: Object });

const form = useForm({
    name: props.category.name,
    description: props.category.description,
    discount_percentage: props.category.discount_percentage,
    is_active: Boolean(props.category.is_active),
});

const submit = () => form.put(route('web.categories.update', props.category.id));
</script>

<template>
    <AppLayout title="Editar Categoría">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h2 class="text-lg font-bold mb-4">Editar Categoría</h2>
                    <form @submit.prevent="submit">
                        <div class="mb-4">
                            <label class="block text-gray-700">Nombre</label>
                            <input v-model="form.name" type="text" class="w-full border-gray-300 rounded-md shadow-sm">
                            <div v-if="form.errors.name" class="text-red-500 text-xs">{{ form.errors.name }}</div>
                        </div>
                        
                        <!-- ... Resto de campos igual que en Create.vue ... -->
                        <div class="mb-4">
                            <label class="block text-gray-700">Descripción</label>
                            <textarea v-model="form.description" class="w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Descuento (%)</label>
                            <input v-model="form.discount_percentage" type="number" step="0.01" class="w-full border-gray-300 rounded-md shadow-sm">
                             <div v-if="form.errors.discount_percentage" class="text-red-500 text-xs">{{ form.errors.discount_percentage }}</div>
                        </div>

                        <div class="mb-4 flex items-center">
                            <input v-model="form.is_active" type="checkbox" class="rounded text-indigo-600">
                            <span class="ml-2">Activo</span>
                        </div>

                        <div class="flex justify-end gap-2">
                            <Link :href="route('web.categories.index')" class="px-4 py-2 bg-gray-300 rounded">Cancelar</Link>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded" :disabled="form.processing">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>