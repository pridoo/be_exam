<script setup>
import { ref, onMounted, computed } from 'vue'
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import axios from 'axios'

const categories = ref([])
const loading = ref(true)
const error = ref(null)

const totalProducts = computed(() =>
  categories.value.reduce((acc, cat) => acc + cat.products_count, 0)
)

const avgProductsPerCategory = computed(() => {
  if (categories.value.length === 0) return 0
  return (totalProducts.value / categories.value.length).toFixed(2)
})

onMounted(async () => {
  try {
    const response = await axios.get('/dashboard/data')
    categories.value = response.data.categories
  } catch (e) {
    error.value = 'Failed to load dashboard data.'
  } finally {
    loading.value = false
  }
})

const categoryIcons = {
  Electronics: '📱',
  Books: '📚',
  Clothing: '👕',
  Furniture: '🛋️',
  default: '📦',
}
</script>

<template>
  <DashboardLayout>
    <h1 class="text-3xl font-extrabold mb-8 text-gray-900">Welcome to Admin Dashboard</h1>

    <div v-if="loading" class="text-center text-gray-500 animate-pulse">Loading data...</div>
    <div v-else-if="error" class="text-center text-red-600 font-semibold">{{ error }}</div>
    <div v-else>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-12">
        <div
          v-for="category in categories"
          :key="category.category"
          class="bg-gradient-to-br from-green-600 to-green-800 shadow-lg rounded-xl p-6 flex flex-col items-center justify-center text-white hover:scale-105 transform transition duration-300 cursor-pointer select-none"
          :title="`Category: ${category.category}`"
        >
          <div class="text-6xl mb-4">
            {{ categoryIcons[category.category] || categoryIcons.default }}
          </div>
          <h2 class="text-2xl font-semibold tracking-wide mb-2">{{ category.category }}</h2>
          <p class="text-5xl font-extrabold leading-tight">{{ category.products_count }}</p>
          <p class="uppercase tracking-wider text-green-200 mt-1">Products</p>
        </div>
      </div>

      <section class="bg-white p-8 rounded-xl shadow-md">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Analytics</h2>

        <div class="flex flex-col md:flex-row gap-8">
          <div class="flex-1 p-6 bg-green-100 rounded-lg text-center shadow-inner">
            <p class="text-4xl font-extrabold text-green-800 mb-2">{{ totalProducts }}</p>
            <p class="text-green-700 font-semibold tracking-wide">Total Products</p>
          </div>

          <div class="flex-1 p-6 bg-green-50 rounded-lg text-center shadow-inner">
            <p class="text-4xl font-extrabold text-green-700 mb-2">{{ avgProductsPerCategory }}</p>
            <p class="text-green-700 font-semibold tracking-wide">Avg Products / Category</p>
          </div>

        </div>
      </section>
    </div>
  </DashboardLayout>
</template>
