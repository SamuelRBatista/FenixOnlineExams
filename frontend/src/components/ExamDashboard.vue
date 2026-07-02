<script setup>
import { ref, watch } from 'vue'
import axios from 'axios'

const props = defineProps({ examId: { type: Number, required: true } })
const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:9000/api'
const dashboard = ref(null)
const error = ref(null)

async function loadDashboard() {
  try {
    const response = await axios.get(`${apiUrl}/exams/${props.examId}/dashboard`)
    dashboard.value = response.data
    error.value = null
  } catch (err) {
    dashboard.value = null
    error.value = err.response?.data?.message || err.message
  }
}

watch(() => props.examId, loadDashboard, { immediate: true })
</script>

<template>
  <div class="exam-dashboard panel-card">
    <div class="card-header">
      <h3>Dashboard da prova</h3>
      <p>Dados de desempenho e ranking para a prova selecionada.</p>
    </div>

    <div v-if="dashboard" class="dashboard-grid">
      <div class="stat-card">
        <span>Média</span>
        <strong>{{ dashboard.average_percentage }}%</strong>
      </div>
      <div class="stat-card">
        <span>Melhor</span>
        <strong>{{ dashboard.best_score }} pts</strong>
      </div>
      <div class="stat-card">
        <span>Pior</span>
        <strong>{{ dashboard.worst_score }} pts</strong>
      </div>
    </div>

    <div v-if="dashboard" class="ranking-block">
      <h4>Ranking</h4>
      <ol>
        <li v-for="attempt in dashboard.ranking" :key="attempt.id">
          <span>{{ attempt.student_name }}</span>
          <span>{{ attempt.score }} pts</span>
          <strong>{{ attempt.percentage }}%</strong>
        </li>
      </ol>
    </div>

    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>
