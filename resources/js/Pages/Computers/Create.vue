<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({ categories: Array }); // Recibimos las categorías

const form = useForm({
    computer_brand: '',
    computer_model: '',
    computer_price: '',
    computer_ram_size: '',
    computer_is_laptop: false,
    category_id: '', // Campo para la categoría seleccionada
    barcode: '',
});

const submit = () => form.post(route('web.computers.store'));
</script>

<template>
    <AppLayout title="Nuevo PC">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
                <form @submit.prevent="submit" class="grid grid-cols-1 gap-4">
                    
                    <div>
                        <label>Marca</label>
                        <input v-model="form.computer_brand" type="text" class="w-full border-gray-300 rounded">
                        <div v-if="form.errors.computer_brand" class="text-red-500 text-sm">{{ form.errors.computer_brand }}</div>
                    </div>

                    <div>
                        <label>Modelo</label>
                        <input v-model="form.computer_model" type="text" class="w-full border-gray-300 rounded">
                    </div>

                    <div>
                        <label>Categoría</label>
                        <select v-model="form.category_id" class="w-full border-gray-300 rounded">
                            <option value="" disabled>Seleccione una...</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                        <div v-if="form.errors.category_id" class="text-red-500 text-sm">{{ form.errors.category_id }}</div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label>Precio</label>
                            <input v-model="form.computer_price" type="number" class="w-full border-gray-300 rounded">
                        </div>
                        <div>
                            <label>RAM (GB)</label>
                            <input v-model="form.computer_ram_size" type="number" class="w-full border-gray-300 rounded">
                        </div>
                    </div>

                    <div>
                        <label>Código de Barras</label>
                        <input v-model="form.barcode" type="text" class="w-full border-gray-300 rounded">
                    </div>

                    <div class="flex items-center">
                        <input v-model="form.computer_is_laptop" type="checkbox" class="text-indigo-600">
                        <span class="ml-2">Es Laptop?</span>
                    </div>

                    <div class="flex justify-end">
                         <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>