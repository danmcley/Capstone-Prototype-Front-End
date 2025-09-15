<template>
  <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
    <div
      v-for="photo in photos"
      :key="photo.id"
      class="relative group"
    >
      <img :src="photo.url" alt="gallery image" class="rounded-lg w-full h-48 object-cover" />
      <div
        class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-sm font-bold transition"
      >
        {{ photo.caption }}
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  photos: Array
})
</script>
