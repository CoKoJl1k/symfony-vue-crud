<script setup>
import { ref, onMounted } from 'vue'
import { createArticle, updateArticle } from '../api/article'
import '../types'

const props = defineProps({
  /** @type {import('../types').Article | null} */
  article: Object
})

const emit = defineEmits(['saved', 'cancel'])

const title = ref('')
const content = ref('')
const saving = ref(false)
const error = ref(null)

onMounted(() => {
  if (props.article) {
    title.value = props.article.title
    content.value = props.article.content
  }
})

async function onSubmit() {
  if (!title.value.trim() || !content.value.trim()) {
    error.value = 'Title and content are required'
    return
  }

  saving.value = true
  error.value = null

  try {
    if (props.article) {
      await updateArticle(props.article.id, { title: title.value, content: content.value })
    } else {
      await createArticle({ title: title.value, content: content.value })
    }
    emit('saved')
  } catch (e) {
    error.value = 'Failed to save article'
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="form-card">
    <h2>{{ article ? 'Edit Article' : 'New Article' }}</h2>

    <form @submit.prevent="onSubmit">
      <div class="form-group">
        <label for="title">Title</label>
        <input id="title" v-model="title" placeholder="Enter title" />
      </div>

      <div class="form-group">
        <label for="content">Content</label>
        <textarea id="content" v-model="content" rows="6" placeholder="Enter content"></textarea>
      </div>

      <div v-if="error" style="color: #d32f2f; margin-bottom: 1rem;">{{ error }}</div>

      <div style="display: flex; gap: 0.5rem;">
        <button type="submit" :disabled="saving" style="background: #1a73e8; color: #fff;">
          {{ saving ? 'Saving...' : 'Save' }}
        </button>
        <button type="button" @click="emit('cancel')" style="background: #e0e0e0;">
          Cancel
        </button>
      </div>
    </form>
  </div>
</template>

<style scoped>
.form-card {
  background: #fff;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
h2 {
  margin-top: 0;
}
</style>
