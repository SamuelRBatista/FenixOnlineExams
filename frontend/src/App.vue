<script setup>
import { ref, computed } from 'vue'
import { useApi } from './useApi'
import ExamList from './components/ExamList.vue'
import ExamForm from './components/ExamForm.vue'
import ExamAttempt from './components/ExamAttempt.vue'
import ExamDashboard from './components/ExamDashboard.vue'

const { exams, loadExams, apiError } = useApi()
const view = ref('professor')
const selectedExam = ref(null)
const activeSection = ref('list')

const showProfessor = computed(() => view.value === 'professor')
const showStudent = computed(() => view.value === 'student')

loadExams()
</script>

<template>
  <div class="app-shell">
    <header class="app-header">
      <div>
        <p class="eyebrow">Plataforma de provas</p>
        <h1>Desafio Fênix</h1>
        <p class="subtitle">Aplicação e análise avaliações com correção automática.</p>
      </div>

      <nav class="role-switch">
        <button
          type="button"
          :class="{ active: showProfessor }"
          @click="view = 'professor'; selectedExam = null; activeSection = 'list'"
        >
          Professor
        </button>
        <button
          type="button"
          :class="{ active: showStudent }"
          @click="view = 'student'; selectedExam = null; activeSection = 'list'"
        >
          Aluno
        </button>
      </nav>
    </header>

    <main>
      <section class="panel">
        <div class="panel-header">
          <h2>{{ showProfessor ? 'Área do Professor' : 'Área do Aluno' }}</h2>
          <span class="badge">{{ exams.length }} provas</span>
        </div>

        <div class="panel-grid">
          <div class="panel-column">
            <ExamList
              :exams="exams"
              @select-exam="selectedExam = $event; activeSection = showProfessor ? 'details' : 'attempt'"
              @refresh="loadExams"
            />
          </div>

          <div class="panel-column">          

            <ExamForm v-if="showProfessor" @exam-created="loadExams" />

            <div v-if="showProfessor && selectedExam" class="panel-card selected-exam-card">
              <div class="card-header">
                <h3>Prova selecionada</h3>
                <p>Revise os dados antes de consultar o desempenho e o ranking.</p>
              </div>
              <div class="exam-detail-grid">
                <div>
                  <strong>{{ selectedExam.title }}</strong>
                  <p>{{ selectedExam.description || 'Sem descrição disponível.' }}</p>
                </div>
                <div class="exam-stat">
                  <span>Questões</span>
                  <strong>{{ selectedExam.questions?.length ?? 0 }}</strong>
                </div>
              </div>
            </div>

            <div v-if="showProfessor && selectedExam" class="panel-card">
              <ExamDashboard :examId="selectedExam.id" />
            </div>

            <div v-if="showStudent && selectedExam && activeSection === 'attempt'" class="panel-card">
              <ExamAttempt :exam="selectedExam" />
            </div>

            <div v-if="showStudent && !selectedExam" class="panel-card empty-state">
              <h3>Vamos começar</h3>
              <p>Selecione uma prova na lista para iniciar o preenchimento.</p>
            </div>
          </div>
        </div>

        <p v-if="apiError" class="error-banner">{{ apiError }}</p>
      </section>
    </main>
  </div>
</template>
