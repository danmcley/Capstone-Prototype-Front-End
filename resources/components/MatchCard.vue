<template>
  <div class="bg-white shadow rounded-lg p-4 flex items-center justify-between">
    <div class="flex items-center gap-2">
      <img :src="match.homeLogo" class="h-8" />
      <span class="font-bold">{{ match.home }}</span>
    </div>
    <span class="text-gray-600">vs</span>
    <div class="flex items-center gap-2">
      <span class="font-bold">{{ match.away }}</span>
      <img :src="match.awayLogo" class="h-8" />
    </div>
    <span class="text-sm text-gray-500">{{ match.date }}</span>
  </div>
</template>

<script setup>
defineProps({
  match: Object 
})
</script>
