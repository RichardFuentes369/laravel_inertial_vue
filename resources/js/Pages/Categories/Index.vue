<script setup>
import { useForm, router, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue'; // Importamos ref y watch para el buscador

// 1. Cambiamos Array por Object porque la paginación devuelve un objeto complejo
const props = defineProps({ 
    categories: Object,
    filters: Object 
});

const form = useForm({
    id: null,
    name: ''
});

// Lógica del buscador
const search = ref(props.filters?.search || '');
watch(search, (value) => {
    router.get(route('categories.index'), { search: value }, { 
        preserveState: true, 
        replace: true 
    });
});

const submit = () => {
    if (form.id) {
        form.put(route('categories.update', form.id), { onSuccess: () => reset() });
    } else {
        form.post(route('categories.store'), { onSuccess: () => reset() });
    }
};

const edit = (category) => {
    form.id = category.id;
    form.name = category.name;
};

const reset = () => {
    form.reset();
    form.id = null;
};
</script>

<template>
    <div class="p-10 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-8">
            
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-800">Administrar Categorías</h2>
                <Link :href="route('products.index')" class="text-indigo-600 hover:underline font-bold">
                    ← Volver a Productos
                </Link>
            </div>

            <div class="mb-4">
                <input v-model="search" type="text" placeholder="Buscar categoría..." 
                       class="w-full md:w-1/3 rounded-lg border-gray-300 focus:ring-indigo-500">
            </div>

            <form @submit.prevent="submit" class="flex gap-4 mb-10 bg-gray-50 p-6 rounded-xl border border-dashed border-gray-300">
                <div    class="flex-1">
                    <input v-model="form.name" type="text" placeholder="Nueva Categoría (ej: Snacks)" 
                           class="w-full rounded-lg border-gray-300 focus:ring-indigo-500" required>
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                </div>
                
                <button type="submit" :disabled="form.processing" 
                        class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">
                    {{ form.id ? 'Actualizar' : 'Añadir' }}
                </button>
                <button v-if="form.id" @click="reset" type="button" class="bg-gray-400 text-white px-4 rounded-lg">Cancelar</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-for="cat in categories.data" :key="cat.id" 
                     class="flex justify-between items-center p-4 border rounded-xl hover:shadow-md transition bg-white">
                    <div>
                        <p class="font-bold text-gray-700 uppercase tracking-wide">{{ cat.name }}</p>
                        <p class="text-xs text-gray-400">{{ cat.products_count }} productos asociados</p>
                    </div>
                    <div class="flex gap-3">
                        <button @click="edit(cat)" class="text-indigo-500 hover:text-indigo-700 font-medium">Editar</button>
                        <button @click="router.delete(route('categories.destroy', cat.id))" 
                                class="text-red-400 hover:text-red-600">Eliminar</button>
                    </div>
                </div>
            </div>

            <div v-if="categories.data.length === 0" class="text-center py-10 text-gray-400 italic">
                No hay categorías creadas aún.
            </div>

            <div class="mt-8 flex justify-center gap-2">
                <Link v-for="link in categories.links" :key="link.label"
                      :href="link.url || '#'" 
                      v-html="link.label"
                      class="px-4 py-2 border rounded-md"
                      :class="{'bg-indigo-600 text-white': link.active, 'text-gray-400': !link.url}" />
            </div>
        </div>
    </div>
</template>