<template>
  <div class="flex justify-center gap-6 py-2 overflow-x-auto bg-gray-50">
    <img v-for="club in clubs" :key="club.id" :src="club.logo" alt="club" class="h-8" />
  </div>
</template>

<script setup>
const clubs = [
  { id: 1, logo: "C:\Users\danmc\Downloads\capstone pics\Holy Name University (HNU) logo.png" },
  { id: 2, logo: "C:\Users\danmc\Downloads\capstone pics\Bohol Institute of Technology (BIT) lgoo.png" },
]
</script>
