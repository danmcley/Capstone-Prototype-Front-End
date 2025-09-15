<template>
  <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
    <thead class="bg-gray-100 text-gray-800">
      <tr>
        <th class="px-4 py-2 text-left">#</th>
        <th class="px-4 py-2 text-left">Team</th>
        <th class="px-4 py-2 text-left">Played</th>
        <th class="px-4 py-2 text-left">Points</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="(team, index) in teams" :key="team.id" class="border-t">
        <td class="px-4 py-2">{{ index + 1 }}</td>
        <td class="px-4 py-2 font-bold">{{ team.name }}</td>
        <td class="px-4 py-2">{{ team.played }}</td>
        <td class="px-4 py-2">{{ team.points }}</td>
      </tr>
    </tbody>
  </table>
</template>

<script setup>
defineProps({
  teams: Array
})
</script>
