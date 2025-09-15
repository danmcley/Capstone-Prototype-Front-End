<template>
  <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
    <iframe
      :src="video.url"
      frameborder="0"
      allowfullscreen
      class="w-full h-56"
    ></iframe>
    <div class="p-4">
      <h2 class="font-bold text-lg mb-2">{{ video.title }}</h2>
      <p class="text-gray-600 text-sm">{{ video.description }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  video: Object
})
</script>
