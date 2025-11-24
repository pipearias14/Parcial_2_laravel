<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({ 
    computer: Object,
    categories: Array 
});

// Inicializamos el formulario con los datos que vienen de la base de datos (props.computer)
const form = useForm({
    computer_brand: props.computer.computer_brand,
    computer_model: props.computer.computer_model,
    computer_price: props.computer.computer_price,
    computer_ram_size: props.computer.computer_ram_size,
    computer_is_laptop: Boolean(props.computer.computer_is_laptop), // Aseguramos que sea booleano para el checkbox
    barcode: props.computer.barcode,
    // IMPORTANTE: Cargamos el ID de la categoría actual
    category_id: props.computer.category_id || '',
});

const submit = () => form.put(route('web.computers.update', props.computer.id));
</script>

<template>
    <AppLayout title="Editar Computador">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Editar Computador: {{ computer.computer_brand }} {{ computer.computer_model }}</h2>
                
                <form @submit.prevent="submit" class="grid grid-cols-1 gap-4">
                    
                    <!-- Marca -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Marca</label>
                        <input v-model="form.computer_brand" type="text" class="w-full border-gray-300 rounded shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <div v-if="form.errors.computer_brand" class="text-red-500 text-sm mt-1">{{ form.errors.computer_brand }}</div>
                    </div>

                    <!-- Modelo -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Modelo</label>
                        <input v-model="form.computer_model" type="text" class="w-full border-gray-300 rounded shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <div v-if="form.errors.computer_model" class="text-red-500 text-sm mt-1">{{ form.errors.computer_model }}</div>
                    </div>

                    <!-- Categoría (Select) -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Categoría</label>
                        <!-- Usamos category_id porque es el estándar que definimos -->
                        <select v-model="form.category_id" class="w-full border-gray-300 rounded shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="" disabled>Seleccione una categoría...</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>
                        <div v-if="form.errors.category_id" class="text-red-500 text-sm mt-1">{{ form.errors.category_id }}</div>
                    </div>

                    <!-- Precio y RAM -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Precio</label>
                            <input v-model="form.computer_price" type="number" class="w-full border-gray-300 rounded shadow-sm">
                            <div v-if="form.errors.computer_price" class="text-red-500 text-sm mt-1">{{ form.errors.computer_price }}</div>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">RAM (GB)</label>
                            <input v-model="form.computer_ram_size" type="number" class="w-full border-gray-300 rounded shadow-sm">
                            <div v-if="form.errors.computer_ram_size" class="text-red-500 text-sm mt-1">{{ form.errors.computer_ram_size }}</div>
                        </div>
                    </div>

                    <!-- Código de Barras -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Código de Barras</label>
                        <input v-model="form.barcode" type="text" class="w-full border-gray-300 rounded shadow-sm">
                        <div v-if="form.errors.barcode" class="text-red-500 text-sm mt-1">{{ form.errors.barcode }}</div>
                    </div>

                    <!-- Laptop (Checkbox) -->
                    <div class="flex items-center mt-2">
                        <input v-model="form.computer_is_laptop" type="checkbox" class="rounded text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 h-5 w-5">
                        <span class="ml-2 text-gray-700">¿Es Laptop?</span>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex justify-end gap-2 mt-4">
                         <Link :href="route('web.computers.index')" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">Cancelar</Link>
                         <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition" :disabled="form.processing">
                            Actualizar Computador
                         </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>