<script setup>
import { defineProps, defineEmits } from 'vue'

const props = defineProps({
  exams: { type: Array, required: true },
})
const emit = defineEmits(['select-exam', 'refresh'])
</script>

<template>
  <div class="exam-list">
    <div class="exam-list-header">
      <h3>Provas disponíveis</h3>
      <button type="button" class="ghost" @click="$emit('refresh')">Atualizar</button>
    </div>

    <ul>
      <li v-for="exam in exams" :key="exam.id" class="exam-card">
        <div class="exam-card-info">
          <strong>{{ exam.title }}</strong>
          <p>{{ exam.description }}</p>
        </div>
        <button type="button" @click="$emit('select-exam', exam)">Abrir</button>
      </li>
    </ul>

    <div v-if="!exams.length" class="empty-state small">
      <p>Nenhuma prova cadastrada ainda. Cadastre uma prova para começar.</p>
    </div>
  </div>
</template>
