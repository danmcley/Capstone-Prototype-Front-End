<template>
  <div class="relative max-w-lg mx-auto mb-6">
    <input
      v-model="query"
      type="text"
      placeholder="Search..."
      class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500"
    />
    <button
      @click="$emit('search', query)"
      class="absolute right-2 top-2 bg-red-500 text-white px-3 py-1 rounded"
    >
      Go
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue'
const query = ref('')
</script>
