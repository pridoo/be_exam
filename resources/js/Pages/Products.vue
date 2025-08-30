<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { ref } from 'vue'
import axios from 'axios'
import AddProductModal from '@/Pages/Modal/add-products.vue'
import EditProductModal from '@/Pages/Modal/edit-products.vue'
import ViewProductModal from '@/Pages/Modal/view-products.vue'

const products = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  prev_page_url: null,
  next_page_url: null,
})

const keyword = ref('')
const category = ref('')
const page = ref(1)
const categories = ['Electronics', 'Books', 'Clothing', 'Food']

const isCreateModalOpen = ref(false)
const isEditModalOpen = ref(false)
const isViewModalOpen = ref(false)

const productToEdit = ref(null)
const productToDelete = ref(null)
const productToView = ref(null)

const toastMessage = ref('')
const showToast = ref(false)
const showToastMessage = (message) => {
  toastMessage.value = message
  showToast.value = true
  setTimeout(() => {
    showToast.value = false
  }, 3000)
}

const fetchProducts = async () => {
  try {
    const response = await axios.get('/products/data', {
      params: {
        keyword: keyword.value,
        category: category.value,
        page: page.value,
      },
    })
    products.value = response.data
  } catch (error) {
    console.error('Failed to fetch products:', error)
  }
}

const changePage = (newPage) => {
  if (newPage < 1 || newPage > products.value.last_page) return
  page.value = newPage
  fetchProducts()
}

let inputTimeout = null
const onInputChange = () => {
  page.value = 1
  clearTimeout(inputTimeout)
  inputTimeout = setTimeout(() => {
    fetchProducts()
  }, 300)
}


const openDeleteModal = (id) => {
  productToDelete.value = id
}
const closeDeleteModal = () => {
  productToDelete.value = null
}
const deleteProduct = async () => {
  if (!productToDelete.value) return
  try {
    await axios.delete(`/products/${productToDelete.value}`)
    showToastMessage('Product deleted successfully')
    fetchProducts()
    closeDeleteModal()
  } catch (error) {
    console.error('Failed to delete product:', error)
  }
}


const openCreateModal = () => {
  isCreateModalOpen.value = true
}
const closeCreateModal = () => {
  isCreateModalOpen.value = false
}
const onProductCreated = () => {
  closeCreateModal()
  fetchProducts()
  showToastMessage('Product created successfully')
}


const openEditModal = (product) => {
  productToEdit.value = product
  isEditModalOpen.value = true
}
const closeEditModal = () => {
  productToEdit.value = null
  isEditModalOpen.value = false
}
const onProductUpdated = () => {
  closeEditModal()
  fetchProducts()
  showToastMessage('Product updated successfully')
}

const openViewModal = (product) => {
  productToView.value = product
  isViewModalOpen.value = true
}
const closeViewModal = () => {
  productToView.value = null
  isViewModalOpen.value = false
}

fetchProducts()
</script>

<template>
  <DashboardLayout>
    <div class="p-6 bg-white shadow-lg rounded-lg">
      <h2 class="text-3xl font-semibold text-green-700 mb-6">Product Management</h2>

      <div class="flex gap-6 mb-6 items-center">
        <input
          v-model="keyword"
          placeholder="Search products"
          @input="onInputChange"
          class="w-full sm:w-80 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-0 focus:border-green-500"
        />

        <select
          v-model="category"
          @change="onInputChange"
          class="w-full sm:w-52 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-0 focus:border-green-500"
        >
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
        </select>

        <button
          @click="openCreateModal"
          class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none"
        >
          Create Product
        </button>
      </div>

      <table class="w-full text-sm border-collapse bg-gray-50 shadow-md rounded-lg mb-6">
        <thead>
          <tr class="bg-green-100 text-green-700">
            <th class="px-4 py-2 text-left">#</th>
            <th class="px-4 py-2 text-left">Product Name</th>
            <th class="px-4 py-2 text-left">Category</th>
            <th class="px-4 py-2 text-left">Description</th>
            <th class="px-4 py-2 text-left">Date Added</th>
            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="(product, index) in products.data"
            :key="product.id"
            class="hover:bg-green-50 transition-colors"
          >
            <td class="px-4 py-2">{{ (products.current_page - 1) * 10 + index + 1 }}</td>
            <td class="px-4 py-2">{{ product.name }}</td>
            <td class="px-4 py-2">{{ product.category }}</td>
            <td class="px-4 py-2 text-gray-600" v-html="product.description"></td>
            <td class="px-4 py-2">{{ product.formatted_date_time }}</td>
            <td class="px-4 py-2">
              <div class="flex gap-3 justify-start">
                <button
                  @click="openViewModal(product)"
                  class="text-green-600 hover:text-green-800 transition"
                  title="View"
                >
                  <i class="fas fa-eye"></i>
                </button>
                <button
                  @click="openEditModal(product)"
                  class="text-blue-600 hover:text-blue-800 transition"
                  title="Edit"
                >
                  <i class="fas fa-edit"></i>
                </button>
                <button
                  @click="openDeleteModal(product.id)"
                  class="text-red-600 hover:text-red-800 transition"
                  title="Delete"
                >
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="flex items-center gap-4 justify-between">
        <button
          :disabled="!products.prev_page_url"
          @click="changePage(products.current_page - 1)"
          class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 focus:outline-none disabled:opacity-50"
        >
          Previous
        </button>

        <span class="text-lg text-gray-600">
          Page {{ products.current_page }} of {{ products.last_page }}
        </span>

        <button
          :disabled="!products.next_page_url"
          @click="changePage(products.current_page + 1)"
          class="px-5 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 focus:outline-none disabled:opacity-50"
        >
          Next
        </button>
      </div>
    </div>

    <!-- DELETE CONFIRM MODAL -->
    <div
      v-if="productToDelete !== null"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Confirm Deletion</h3>
        <p class="text-gray-600">Are you sure you want to delete this product?</p>
        <div class="flex justify-end gap-4 mt-6">
          <button
            @click="closeDeleteModal"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
          >
            Cancel
          </button>
          <button
            @click="deleteProduct"
            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
          >
            Confirm
          </button>
        </div>
      </div>
    </div>

    <!-- CREATE MODAL -->
    <AddProductModal
      v-if="isCreateModalOpen"
      @close="closeCreateModal"
      @productCreated="onProductCreated"
    />

    <!-- EDIT MODAL -->
    <EditProductModal
      v-if="isEditModalOpen && productToEdit"
      :product="productToEdit"
      @close="closeEditModal"
      @productUpdated="onProductUpdated"
    />

    <!-- VIEW MODAL -->
    <ViewProductModal
      v-if="isViewModalOpen && productToView"
      :product="productToView"
      @close="closeViewModal"
    />

    <!-- TOAST -->
    <div
      v-if="showToast"
      class="fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded shadow-lg transition-opacity duration-500"
    >
      {{ toastMessage }}
    </div>
  </DashboardLayout>
</template>

<style scoped>
input:focus,
select:focus {
  outline: none !important;
  box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.5);
}
</style>
