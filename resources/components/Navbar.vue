<template>
  <header class="bg-white shadow">
    <!-- Club Logos Row -->
    <ClubLogos />

    <!-- Main Navigation -->
    <div class="flex items-center justify-between px-6 py-3 border-t">
      <HeaderMenu />
      <div class="flex items-center gap-4">
        <select class="border rounded px-2 py-1">
          <option>English</option>
          <option>Español</option>
        </select>
        <button class="bg-red-500 text-white px-4 py-2 rounded">MiLIGA</button>
      </div>
    </div>
  </header>
</template>

<script setup>
import ClubLogos from "@/components/ClubLogos.vue"
import HeaderMenu from "@/components/HeaderMenu.vue"
</script>
