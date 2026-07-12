<script setup>
import { ref } from 'vue'
import ArticleList from './components/ArticleList.vue'
import ArticleForm from './components/ArticleForm.vue'

const view = ref('list')
const editingArticle = ref(null)

function onNew() {
  editingArticle.value = null
  view.value = 'new'
}

function onEdit(article) {
  editingArticle.value = article
  view.value = 'edit'
}

function onSaved() {
  view.value = 'list'
}

function onCancel() {
  view.value = 'list'
}
</script>

<template>
  <div class="container">
    <h1>Articles</h1>

    <ArticleList
      v-if="view === 'list'"
      @new="onNew"
      @edit="onEdit"
    />

    <ArticleForm
      v-if="view === 'new'"
      @saved="onSaved"
      @cancel="onCancel"
    />

    <ArticleForm
      v-if="view === 'edit' && editingArticle"
      :article="editingArticle"
      @saved="onSaved"
      @cancel="onCancel"
    />
  </div>
</template>

<style>
body {
  margin: 0;
  font-family: system-ui, -apple-system, sans-serif;
  background: #f5f5f5;
}
.container {
  max-width: 800px;
  margin: 0 auto;
  padding: 2rem;
}
h1 {
  color: #333;
}
a {
  color: #1a73e8;
  text-decoration: none;
  cursor: pointer;
}
a:hover {
  text-decoration: underline;
}
button {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {
  opacity: 0.9;
}
input, textarea {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  box-sizing: border-box;
}
label {
  display: block;
  margin-bottom: 0.25rem;
  font-weight: 500;
}
.form-group {
  margin-bottom: 1rem;
}
</style>
