<script setup>
// Importamos los componentes necesarios de Jetstream e Inertia
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

// Recibimos las propiedades que nos envía el controlador (CategoryWebController@index)
const props = defineProps({
    categories: Object, // Objeto de paginación con la data de categorías
    filters: Object,    // Filtros actuales (para mantener el texto en el buscador)
});

// Variable reactiva para el buscador. Se inicializa con el valor que viene del servidor o vacío.
const search = ref(props.filters.search || '');

// Observamos cambios en la variable 'search' para hacer la búsqueda en tiempo real
watch(search, (value) => {
    router.get(
        route('web.categories.index'), // Ruta a la que hacemos la petición
        { search: value },             // Parámetros (término de búsqueda)
        {
            preserveState: true,       // Mantiene el estado de la página (scroll, etc.)
            replace: true              // Reemplaza la entrada en el historial del navegador
        }
    );
});

// Función para eliminar una categoría con confirmación
const deleteCategory = (id) => {
    if (confirm('¿Estás seguro de que deseas eliminar esta categoría? Esta acción no se puede deshacer.')) {
        router.delete(route('web.categories.destroy', id));
    }
};
</script>

<template>
    <AppLayout title="Gestión de Categorías">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Listado de Categorías
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Mensaje de éxito (Toast) -->
                <div v-if="$page.props.flash?.message" class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-md rounded-r relative" role="alert">
                    <span class="block sm:inline">{{ $page.props.flash.message }}</span>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    
                    <!-- Barra de Herramientas: Buscador y Botón Crear -->
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
                        <!-- Buscador (Punto 2.3) -->
                        <!--comentarios de como hice esto en el controlador-->

                        <div class="w-full md:w-1/3">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Buscar categoría por nombre..." 
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                        </div>
                        
                        <!-- Botón Crear -->
                        <Link :href="route('web.categories.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition duration-150 ease-in-out">
                            + Nueva Categoría
                        </Link>
                    </div>

                    <!-- Tabla de Categorías -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descuento</th>
                                    <!-- Punto 7: Cantidad de registros relacionados -->
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Computadores</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="category in categories.data" :key="category.id" class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ category.id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ category.name }}</div>
                                        <!-- Mostramos la descripción corta como info extra -->
                                        <div class="text-xs text-gray-500 truncate max-w-xs">{{ category.description }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="category.is_active 
                                            ? 'bg-green-100 text-green-800 border-green-200' 
                                            : 'bg-red-100 text-red-800 border-red-200'" 
                                            class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border">
                                            {{ category.is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ category.discount_percentage }}%
                                    </td>
                                    <!-- Columna de Conteo (Punto 7) -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-bold text-indigo-600">
                                        {{ category.computers_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <Link :href="route('web.categories.show', category.id)" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition">Ver</Link>
                                        <Link :href="route('web.categories.edit', category.id)" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 px-3 py-1 rounded transition">Editar</Link>
                                        <button @click="deleteCategory(category.id)" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded transition">Eliminar</button>
                                    </td>
                                </tr>
                                <!-- Mensaje si no hay datos -->
                                <tr v-if="categories.data.length === 0">
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">
                                        No se encontraron categorías que coincidan con tu búsqueda.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación (Punto 2.1) -->
                    <div class="mt-6 flex justify-center" v-if="categories.data.length > 0">
                        <div class="flex rounded-md shadow-sm">
                            <template v-for="(link, key) in categories.links" :key="key">
                                <div v-if="link.url === null" class="px-4 py-2 text-sm text-gray-500 bg-white border border-gray-300" v-html="link.label" />
                                <Link v-else 
                                    :href="link.url" 
                                    v-html="link.label" 
                                    class="px-4 py-2 text-sm border border-gray-300 hover:bg-gray-100 focus:z-10 focus:ring-2 focus:ring-indigo-500 focus:text-indigo-500 transition"
                                    :class="{ 'bg-indigo-50 text-indigo-600 font-bold border-indigo-500': link.active, 'bg-white text-gray-700': !link.active }"
                                />
                            </template>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AppLayout>
</template>