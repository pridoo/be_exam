<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { ref } from 'vue'
import VideoPlayer from '@/Components/VideoPlayer.vue'

const currentVideo = ref('/videos/sample1.mp4')

function changeVideo() {
  currentVideo.value =
    currentVideo.value === '/videos/sample1.mp4'
      ? '/videos/sample2.mp4'
      : '/videos/sample1.mp4'
}
</script>

<template>
  <DashboardLayout>
    <h1 class="text-4xl font-semibold text-gray-900 mb-8 text-center">
      🎥 Featured Video
    </h1>

    <div class="flex justify-center mb-8">
      <div class="w-full max-w-4xl px-4">
        <VideoPlayer :videoUrl="currentVideo" />
      </div>
    </div>

    <div class="flex justify-center">
      <button
        @click="changeVideo"
        class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-teal-400 to-teal-600 text-white font-medium text-lg rounded-full shadow-lg transform transition-all duration-300 hover:scale-105 hover:bg-teal-500"
      >
        <i class="ri-refresh-line text-xl"></i>
        Change Video
      </button>
    </div>
  </DashboardLayout>
</template>

<style scoped>

video {
  width: 100%;
  height: auto;
  max-height: 500px;
  border-radius: 12px;
}

.shadow-xl {
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

@media (max-width: 640px) {
  .max-w-5xl {
    max-width: 100%;
    padding-left: 16px;
    padding-right: 16px;
  }
}
</style>
