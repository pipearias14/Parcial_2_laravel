<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ category: Object });
</script>

<template>
    <AppLayout title="Detalle Categoría">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    
                    <div class="mb-6 border-b pb-4">
                        <h2 class="text-2xl font-bold text-indigo-700">{{ category.name }}</h2>
                        <p class="text-gray-600">{{ category.description }}</p>
                        <div class="mt-2">
                            <span class="px-2 py-1 bg-gray-200 rounded text-sm">ID: {{ category.id }}</span>
                            <span class="px-2 py-1 bg-yellow-100 rounded text-sm ml-2">Descuento: {{ category.discount_percentage }}%</span>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold mb-3">Computadores en esta categoría:</h3>
                    <div v-if="category.computers.length > 0">
                        <ul class="list-disc list-inside">
                            <li v-for="pc in category.computers" :key="pc.id" class="mb-1 text-gray-700">
                                <strong>{{ pc.computer_brand }} {{ pc.computer_model }}</strong> - ${{ pc.computer_price }}
                            </li>
                        </ul>
                    </div>
                    <div v-else class="text-gray-500 italic">No hay registros asociados.</div>

                    <div class="mt-6">
                        <Link :href="route('web.categories.index')" class="text-indigo-600 hover:underline">Volver al listado</Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>