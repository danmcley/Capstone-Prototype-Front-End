<template>
  <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4 flex flex-col">
    <img :src="news.image" alt="news image" class="rounded-lg mb-4 w-full h-48 object-cover" />

    <p class="text-xs text-gray-500 mb-1">{{ news.date }}</p>

    <h2 class="text-lg font-bold mb-2">{{ news.title }}</h2>

    <p class="text-sm text-gray-700 flex-1">{{ news.description }}</p>

    <button
      class="mt-4 self-start text-red-600 font-semibold hover:underline"
    >
      Read more →
    </button>
  </div>
</template>

<script setup>
defineProps({
  news: {
    type: Object,
    required: true,
  },
})
</script>
