<script setup>
import { ref, watch } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue'; // Reutiliza el componente anterior

const props = defineProps({ products: Object, categories: Array, filters: Object });

const search = ref(props.filters.search);
watch(search, (v) => router.get('/products', { search: v }, { preserveState: true, replace: true }));

const form = useForm({ id: null, name: '', category_id: '', price: '', description: '' });

const submit = () => {
    form.id ? form.put(route('products.update', form.id), { onSuccess: () => reset() }) 
            : form.post(route('products.store'), { onSuccess: () => reset() });
};

const edit = (p) => {
    form.id = p.id;
    form.name = p.name;
    form.category_id = p.category_id;
    form.price = p.price;
    form.description = p.description;
};

const reset = () => { form.reset(); form.id = null; };
</script>

<template>
    <div class="p-10 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-800">Inventario</h2>
                <input v-model="search" type="text" placeholder="Buscar..." class="rounded-full border-gray-300 w-64 shadow-sm">
            </div>

            <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-10 bg-indigo-50 p-6 rounded-xl">
                <input v-model="form.name" type="text" placeholder="Producto" class="rounded-lg border-gray-300" required>
                
                <select v-model="form.category_id" class="rounded-lg border-gray-300" required>
                    <option value="" disabled>Categoría</option>
                    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>

                <div v-if="form.errors.category_id" class="text-red-500 text-sm mt-1">
                    {{ form.errors.category_id }}
                </div>

                <input v-model="form.price" type="number" step="0.01" placeholder="Precio" class="rounded-lg border-gray-300" required>
                <div v-if="form.errors.price" class="text-red-500 text-sm mt-1">
                    {{ form.errors.price }}
                </div>

                <input v-model="form.description" type="text" placeholder="Notas" class="rounded-lg border-gray-300">
                <div v-if="form.errors.description" class="text-red-500 text-sm mt-1">
                    {{ form.errors.description }}
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold flex-1">
                        {{ form.id ? 'Actualizar' : 'Crear' }}
                    </button>
                    <button v-if="form.id" @click="reset" type="button" class="bg-gray-400 text-white px-3 rounded-lg">X</button>
                </div>
            </form>

            <div class="overflow-hidden rounded-lg border border-gray-200">
                <table class="w-full text-left">
                    <thead class="bg-gray-100 uppercase text-xs font-bold text-gray-600">
                        <tr>
                            <th class="p-4">Nombre</th>
                            <th class="p-4">Categoría</th>
                            <th class="p-4">Precio</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="p in products.data" :key="p.id" class="hover:bg-gray-50 transition">
                            <td class="p-4 font-semibold text-gray-700">{{ p.name }}</td>
                            <td class="p-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                                    {{ p.category?.name || 'S/C' }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-600 font-mono">${{ p.price }}</td>
                            <td class="p-4 text-center space-x-4">
                                <button @click="edit(p)" class="text-indigo-600 hover:underline">Editar</button>
                                <button @click="router.delete(route('products.destroy', p.id))" class="text-red-600 hover:underline">Borrar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="products.links" class="mt-6" />
        </div>
    </div>
</template>