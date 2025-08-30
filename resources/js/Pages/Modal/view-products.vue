<script setup>
import { ref } from 'vue'

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['close'])

const currentImageIndex = ref(0)

const nextImage = () => {
  if (props.product.images && currentImageIndex.value < props.product.images.length - 1) {
    currentImageIndex.value++
  }
}

const prevImage = () => {
  if (props.product.images && currentImageIndex.value > 0) {
    currentImageIndex.value--
  }
}
</script>

<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div
      class="bg-white rounded-lg shadow-lg w-full max-w-5xl h-auto md:h-[80vh] relative flex flex-col md:flex-row overflow-hidden"
    >
      <button
        @click="emit('close')"
        class="absolute top-4 right-4 text-gray-600 hover:text-red-600 z-10"
      >
        <i class="fas fa-times text-xl"></i>
      </button>

      <div class="w-full md:w-1/2 bg-gray-100 flex flex-col items-center justify-center relative">
        <div class="w-full h-full flex items-center justify-center">
          <img
            v-if="product.images && product.images.length"
            :src="product.images[currentImageIndex]"
            alt="Product Image"
            class="max-h-[70vh] object-contain"
          />
          <span v-else class="text-gray-500">No Image Available</span>
        </div>

        <button
          v-if="product.images && product.images.length > 1"
          @click="prevImage"
          class="absolute left-3 bg-white bg-opacity-70 rounded-full p-2 shadow hover:bg-opacity-100"
        >
          <i class="fas fa-chevron-left"></i>
        </button>
        <button
          v-if="product.images && product.images.length > 1"
          @click="nextImage"
          class="absolute right-3 bg-white bg-opacity-70 rounded-full p-2 shadow hover:bg-opacity-100"
        >
          <i class="fas fa-chevron-right"></i>
        </button>

        <div
          v-if="product.images && product.images.length > 1"
          class="absolute bottom-3 flex gap-2"
        >
          <span
            v-for="(img, index) in product.images"
            :key="index"
            class="w-3 h-3 rounded-full cursor-pointer"
            :class="currentImageIndex === index ? 'bg-green-600' : 'bg-gray-400'"
            @click="currentImageIndex = index"
          ></span>
        </div>
      </div>

      <div class="w-full md:w-1/2 p-6 overflow-auto">
        <h2 class="text-2xl font-bold text-green-700">{{ product.name }}</h2>
        <p class="text-gray-600 mt-2">
          <strong>Category:</strong> {{ product.category }}
        </p>
        <p class="text-gray-600">
          <strong>Date Added:</strong> {{ product.formatted_date_time }}
        </p>
        <div class="mt-4">
          <h3 class="text-lg font-semibold text-gray-800 mb-2">Description</h3>
          <p class="text-gray-700 leading-relaxed" v-html="product.description"></p>
        </div>
      </div>
    </div>
  </div>
</template>
