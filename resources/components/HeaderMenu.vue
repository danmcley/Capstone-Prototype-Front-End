<template>
  <nav class="flex gap-6 text-sm font-semibold text-gray-800">
    <a href="#">LALIGA Institutional</a>
    <a href="#">LALIGA with sport</a>
    <a href="#">Where to watch LALIGA</a>

    <Link :href="route('videos')">Videos</Link>
    <Link :href="route('news')">News</Link>
    <Link :href="route('statistics')">Statistics</Link>
    <Link :href="route('photos')">Photo Galleries</Link>
  </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
