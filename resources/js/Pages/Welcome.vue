<script setup>
    
defineProps({
    products: {
        type: Object,
        required: true,
    },
});

function handleImageError() {
    // ...existing code...
}
</script>

<template>
    <Head title="Simple E-commerce Shopping Cart" />
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50 min-h-screen flex flex-col items-center justify-center">
        <div class="w-full max-w-7xl px-6 py-10">
            <h1 class="text-3xl font-bold text-center mb-8 text-black dark:text-white">Simple E-commerce Shopping Cart</h1>
            <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4">
                <div v-for="product in products.data" :key="product.id" class="bg-white dark:bg-zinc-900 rounded-lg shadow p-4 flex flex-col items-center justify-center">
                    <div class="font-semibold text-lg mb-2 text-black dark:text-white">{{ product.name }}</div>
                    <div class="text-sm text-gray-700 dark:text-gray-300 mb-1">${{ product.price }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Stock: {{ product.stock_quantity }}</div>
                </div>
            </div>
            <div class="flex justify-center mt-8" v-if="products.last_page > 1">
                <button
                    v-for="page in products.last_page"
                    :key="page"
                    :class="['mx-1 px-3 py-1 rounded', page === products.current_page ? 'bg-blue-600 text-white' : 'bg-white dark:bg-zinc-800 text-black dark:text-white border']"
                    @click="$inertia.get(products.path + '?page=' + page)"
                    :disabled="page === products.current_page"
                >
                    {{ page }}
                </button>
            </div>
        </div>
    </div>
</template>
