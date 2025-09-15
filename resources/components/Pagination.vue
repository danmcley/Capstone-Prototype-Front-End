<template>
  <div class="flex justify-center gap-2 mt-6">
    <button
      v-for="page in totalPages"
      :key="page"
      @click="$emit('change', page)"
      :class="[
        'px-3 py-1 rounded',
        page === currentPage ? 'bg-red-500 text-white' : 'bg-gray-200'
      ]"
    >
      {{ page }}
    </button>
  </div>
</template>

<script setup>
defineProps({
  totalPages: Number,
  currentPage: Number
})
</script>
