<script setup>
import { ref, onMounted } from 'vue'
import { getArticles, deleteArticle } from '../api/article'

const emit = defineEmits(['new', 'edit'])

/** @type {import('vue').Ref<import('../types').Article[]>} */
const articles = ref([])
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
  try {
    articles.value = await getArticles()
  } catch (e) {
    error.value = 'Failed to load articles'
  } finally {
    loading.value = false
  }
})

async function onDelete(id) {
  if (!confirm('Are you sure?')) return
  await deleteArticle(id)
  articles.value = articles.value.filter(a => a.id !== id)
}
</script>

<template>
  <div>
    <button @click="emit('new')" style="margin-bottom: 1rem; background: #1a73e8; color: #fff;">
      + New Article
    </button>

    <div v-if="loading">Loading...</div>
    <div v-else-if="error">{{ error }}</div>

    <table v-else class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Content</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="article in articles" :key="article.id">
          <td>{{ article.id }}</td>
          <td>{{ article.title }}</td>
          <td>{{ article.content }}</td>
          <td>{{ article.createdAt }}</td>
          <td>
            <a @click="emit('edit', article)" style="margin-right: 0.5rem;">Edit</a>
            <a @click="onDelete(article.id)" style="color: #d32f2f;">Delete</a>
          </td>
        </tr>
        <tr v-if="articles.length === 0">
          <td colspan="4">No articles found</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
th, td {
  padding: 0.75rem;
  text-align: left;
  border-bottom: 1px solid #eee;
}
th {
  background: #fafafa;
  font-weight: 600;
}
</style>
