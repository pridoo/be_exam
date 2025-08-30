<template>
  <video
    ref="videoPlayer"
    class="video-js"
    controls
    preload="auto"
    width="900"
    height="400"
  ></video>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import videojs from 'video.js'
import 'video.js/dist/video-js.css'

const props = defineProps({
  videoUrl: {
    type: String,
    required: true
  }
})

const videoPlayer = ref(null)
let player = null

onMounted(() => {
  player = videojs(videoPlayer.value, {}, () => {
    player.src({ type: 'video/mp4', src: props.videoUrl })
  })
})

watch(() => props.videoUrl, (newUrl) => {
  if (player) {
    player.src({ type: 'video/mp4', src: newUrl })
    player.load()
    player.play()
  }
})

onBeforeUnmount(() => {
  if (player) {
    player.dispose()
  }
})
</script>
