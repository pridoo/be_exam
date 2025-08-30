<template>
  <div class="flex min-h-screen bg-gray-200">

    <aside
      :class="isCollapsed ? 'w-16' : 'w-64'"
      class="bg-white border-r transition-all duration-300 flex flex-col"
    >
      <div class="h-16 px-3 flex items-center justify-between border-b">
        <div class="flex items-center gap-3">
          <span
            class="w-8 h-8 rounded-lg bg-emerald-600 text-white grid place-items-center font-bold"
          >{{ userInitial }}</span>

          <div v-if="!isCollapsed" class="text-sm">
            <div class="font-semibold text-gray-900 leading-tight">{{ userName }}</div>
            <div class="text-xs text-gray-500 -mt-0.5">Admin</div>
          </div>
        </div>

        <button
          @click="isCollapsed = !isCollapsed"
          class="p-1 rounded-md hover:bg-gray-100 transition"
        >
          <i
            :class="isCollapsed ? 'ri-arrow-right-s-line' : 'ri-arrow-left-s-line'"
            class="text-gray-600 text-lg"
          ></i>
        </button>
      </div>

      <nav class="px-2 py-4 text-sm flex-1">
        <p
          v-if="!isCollapsed"
          class="px-3 mb-2 text-xs font-semibold tracking-wider text-gray-400"
        >MENU</p>
        <ul class="space-y-1">
          <li>
            <Link
              href="/dashboard"
              class="flex items-center px-3 py-2 rounded-xl transition"
              :class="isActive('/dashboard')
                ? 'bg-emerald-50 text-emerald-700 font-medium'
                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
            >
              <i class="ri-dashboard-line text-lg"
                 :class="isCollapsed ? 'mx-auto' : 'mr-3'"></i>
              <span v-if="!isCollapsed">Dashboard</span>
            </Link>
          </li>

          <li>
            <Link
              href="/products"
              class="flex items-center px-3 py-2 rounded-xl transition"
              :class="isActive('/products')
                ? 'bg-emerald-50 text-emerald-700 font-medium'
                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
            >
              <i class="ri-box-3-line text-lg"
                 :class="isCollapsed ? 'mx-auto' : 'mr-3'"></i>
              <span v-if="!isCollapsed">Products</span>
            </Link>
          </li>


          <li>
            <Link
              href="/test_videos"
              class="flex items-center px-3 py-2 rounded-xl transition"
              :class="isActive('/test_videos')
                ? 'bg-emerald-50 text-emerald-700 font-medium'
                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
            >
              <i class="ri-video-line text-lg"
                 :class="isCollapsed ? 'mx-auto' : 'mr-3'"></i>
              <span v-if="!isCollapsed">Videos</span>
            </Link>
          </li>          

        

        </ul>

        <div class="my-4 border-t"></div>

        <form method="POST" action="/logout" class="mt-auto">
          <input type="hidden" name="_token" :value="csrfToken" />
          <button
            type="submit"
            class="w-full flex items-center px-3 py-2 rounded-xl text-red-600 hover:bg-red-50 transition"
          >
            <i class="ri-logout-box-line text-lg"
               :class="isCollapsed ? 'mx-auto' : 'mr-3'"></i>
            <span v-if="!isCollapsed">Logout</span>
          </button>
        </form>
      </nav>
    </aside>

    <main class="flex-1 p-8">
      <div class="rounded-2xl bg-white shadow-sm p-6 min-h-[85vh]">
        <slot />
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const page = usePage()
const isCollapsed = ref(false)

const userName = computed(() => page.props.auth?.user?.name || 'User')
const userInitial = computed(() => userName.value.charAt(0).toUpperCase())

const currentPath = () => {
  return String((page && page.url) || window.location.pathname || '/')
}

const isActive = (path) => currentPath().startsWith(path)


const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content')
</script>

<style>
@import url("https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css");
</style>
