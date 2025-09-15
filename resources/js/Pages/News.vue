<template>
  <MainLayout>
    <div class="p-8">
      <h1 class="text-3xl font-bold mb-6">Latest News</h1>

      <SearchBar @search="searchNews" />

      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <NewsCard v-for="item in paginatedNews" :key="item.id" :news="item" />
      </div>

      <Pagination
        :totalPages="totalPages"
        :currentPage="currentPage"
        @change="setPage"
      />
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
import NewsCard from '@/Components/NewsCard.vue'
import SearchBar from '@/Components/SearchBar.vue'
import Pagination from '@/Components/Pagination.vue'

defineProps({
  newsList: Array
})

import { ref, computed } from 'vue'

const currentPage = ref(1)
const perPage = 6
const query = ref('')

const filteredNews = computed(() =>
  newsList.filter(n =>
    n.title.toLowerCase().includes(query.value.toLowerCase())
  )
)

const totalPages = computed(() =>
  Math.ceil(filteredNews.value.length / perPage)
)

const paginatedNews = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredNews.value.slice(start, start + perPage)
})

function searchNews(q) {
  query.value = q
  currentPage.value = 1
}

function setPage(page) {
  currentPage.value = page
}
</script>
