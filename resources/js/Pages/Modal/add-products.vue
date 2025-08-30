<script setup>
import { ref } from 'vue'
import axios from 'axios'

const emit = defineEmits(['close', 'productCreated'])

const step = ref(1)

const name = ref('')
const category = ref('')
const description = ref('')
const images = ref([])
const dateTime = ref('')

const categories = ['Electronics', 'Books', 'Clothing', 'Food']

const errors = ref({})

const imagePreviews = ref([])

const onFileChange = (event) => {
  const selectedFiles = Array.from(event.target.files)

  selectedFiles.forEach(file => {
    const isDuplicate = images.value.some(existing => existing.name === file.name && existing.size === file.size)
    if (!isDuplicate) {
      images.value.push(file)

      const reader = new FileReader()
      reader.onload = e => {
        imagePreviews.value.push(e.target.result)
      }
      reader.readAsDataURL(file)
    }
  })

  event.target.value = ''
}

const removeImage = (index) => {
  images.value.splice(index, 1)
  imagePreviews.value.splice(index, 1)
}

const validateStep1 = () => {
  errors.value = {}
  if (!name.value) errors.value.name = 'Name is required'
  if (!category.value) errors.value.category = 'Category is required'
  if (!description.value) errors.value.description = 'Description is required'
  return Object.keys(errors.value).length === 0
}

const validateStep2 = () => {
  errors.value = {}
  if (images.value.length === 0) errors.value.images = 'At least one image is required'
  return Object.keys(errors.value).length === 0
}

const validateStep3 = () => {
  errors.value = {}
  if (!dateTime.value) errors.value.dateTime = 'Date and time are required'
  return Object.keys(errors.value).length === 0
}

const nextStep = () => {
  if (step.value === 1 && validateStep1()) {
    step.value++
  } else if (step.value === 2 && validateStep2()) {
    step.value++
  }
}

const prevStep = () => {
  if (step.value > 1) step.value--
}

const submitForm = async () => {
  if (!validateStep3()) return

  try {
    const formData = new FormData()
    formData.append('name', name.value)
    formData.append('category', category.value)
    formData.append('description', description.value)
    formData.append('date_time', dateTime.value)

    images.value.forEach((file, index) => {
      formData.append(`images[${index}]`, file)
    })

    await axios.post('/products', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    emit('productCreated')
  } catch (error) {
    console.error('Error creating product:', error)
  }
}

const closeModal = () => {
  emit('close')
}
</script>

<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-lg w-full max-h-[90vh] overflow-auto">
      <h3 class="text-xl font-semibold mb-4">Create Product - Step {{ step }}</h3>

      <!-- STEP 1 -->
      <div v-if="step === 1">
        <label class="block mb-2 font-semibold">Product Name</label>
        <input
          type="text"
          v-model="name"
          class="w-full border border-gray-300 rounded px-3 py-2 mb-2"
        />
        <p v-if="errors.name" class="text-red-500 text-sm mb-2">{{ errors.name }}</p>

        <label class="block mb-2 font-semibold">Category</label>
        <select
          v-model="category"
          class="w-full border border-gray-300 rounded px-3 py-2 mb-2"
        >
          <option value="">Select Category</option>
          <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
        </select>
        <p v-if="errors.category" class="text-red-500 text-sm mb-2">{{ errors.category }}</p>

        <label class="block mb-2 font-semibold">Description</label>
        <textarea
          v-model="description"
          class="w-full border border-gray-300 rounded px-3 py-2 mb-2"
          rows="5"
        ></textarea>
        <p v-if="errors.description" class="text-red-500 text-sm mb-2">{{ errors.description }}</p>
      </div>

      <!-- STEP 2 -->
      <div v-if="step === 2">
        <label class="block mb-2 font-semibold">Upload Images</label>
        <input
          type="file"
          multiple
          accept="image/*"
          @change="onFileChange"
          class="mb-2"
        />
        <p v-if="errors.images" class="text-red-500 text-sm mb-2">{{ errors.images }}</p>

        <div class="flex flex-wrap gap-3 mt-4 max-h-48 overflow-auto">
          <div
            v-for="(src, index) in imagePreviews"
            :key="index"
            class="relative w-24 h-24"
          >
            <img
              :src="src"
              alt="Preview"
              class="w-full h-full object-cover rounded border"
            />
            <button
              @click="removeImage(index)"
              class="absolute top-0 right-0 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
              title="Remove"
            >×</button>
          </div>
        </div>

        <ul class="mt-4 text-sm text-gray-700">
          <li v-for="(file, index) in images" :key="index">{{ file.name }}</li>
        </ul>
      </div>

      <div v-if="step === 3">
        <label class="block mb-2 font-semibold">Date and Time</label>
        <input
          type="datetime-local"
          v-model="dateTime"
          class="w-full border border-gray-300 rounded px-3 py-2 mb-2"
        />
        <p v-if="errors.dateTime" class="text-red-500 text-sm mb-2">{{ errors.dateTime }}</p>
      </div>

      <div class="flex justify-between mt-6">
        <button
          @click="closeModal"
          class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
          type="button"
        >
          Cancel
        </button>

        <div>
          <button
            v-if="step > 1"
            @click="prevStep"
            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2"
            type="button"
          >
            Previous
          </button>

          <button
            v-if="step < 3"
            @click="nextStep"
            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
            type="button"
          >
            Next
          </button>

          <button
            v-if="step === 3"
            @click="submitForm"
            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
            type="button"
          >
            Submit
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
