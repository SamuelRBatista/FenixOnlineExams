<script setup>
import { ref, watch } from 'vue'
import axios from 'axios'

const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:9000/api'
const emit = defineEmits(['exam-created', 'exam-updated', 'cancel-edit'])
const props = defineProps({
  exam: { type: Object, default: null },
})

const form = ref(createDefaultForm())
const error = ref(null)

watch(
  () => props.exam,
  (exam) => {
    if (exam) {
      form.value.title = exam.title
      form.value.description = exam.description || ''
    } else {
      form.value = createDefaultForm()
    }
    error.value = null
  },
  { immediate: true }
)

function addQuestion() {
  form.value.questions.push({
    text: '',
    points: 1,
    correctOption: 0,
    options: [
      { text: '' },
      { text: '' },
    ],
  })
}

function addOption(question) {
  question.options.push({ text: '' })
}

function createDefaultForm() {
  return {
    title: '',
    description: '',
    questions: [
      { text: '', points: 1, correctOption: 0, options: [
        { text: '' },
        { text: '' },
      ] },
    ],
  }
}

async function submit() {
  try {
    const payload = {
      title: form.value.title,
      description: form.value.description,
      questions: form.value.questions.map(question => ({
        text: question.text,
        points: question.points,
        options: question.options.map((option, index) => ({
          text: option.text,
          is_correct: index === question.correctOption,
        })),
      })),
    }

    if (props.exam && props.exam.id) {
      const updatedExam = await axios.put(`${apiUrl}/exams/${props.exam.id}`, {
        title: payload.title,
        description: payload.description,
      })
      emit('exam-updated', updatedExam.data)
    } else {
      await axios.post(`${apiUrl}/exams`, payload)
      emit('exam-created')
    }

    error.value = null
    form.value = createDefaultForm()
  } catch (err) {
    error.value = err.response?.data?.message || err.message
  }
}

function cancelEdit() {
  form.value = createDefaultForm()
  error.value = null
  emit('cancel-edit')
}
</script>

<template>
  <div class="exam-form panel-card">
    <div class="card-header">
      <h3>{{ props.exam ? 'Editar prova' : 'Cadastrar prova' }}</h3>
      <p>
        {{ props.exam
          ? 'Atualize o título e a descrição desta prova. As questões permanecem inalteradas.'
          : 'Use este formulário para criar novas avaliações e adicionar questões com alternativas.'
        }}
      </p>
    </div>

    <label class="field">
      <span>Título</span>
      <input v-model="form.title" placeholder="Ex: Matemática - 1º Bimestre" />
    </label>

    <label class="field">
      <span>Descrição</span>
      <textarea v-model="form.description" placeholder="Descrição da prova"></textarea>
    </label>

    <div v-for="(question, qIndex) in form.questions" :key="qIndex" class="question-block">
      <div class="question-header">
        <h4>Questão {{ qIndex + 1 }}</h4>
        <span>{{ question.points }} ponto(s)</span>
      </div>

      <label class="field">
        <span>Enunciado</span>
        <input v-model="question.text" placeholder="Digite o texto da questão" />
      </label>

      <label class="field small">
        <span>Pontos</span>
        <input type="number" v-model.number="question.points" min="1" />
      </label>

      <div class="options-list">
        <p class="section-label">Alternativas</p>
        <div v-for="(option, oIndex) in question.options" :key="oIndex" class="option-block">
          <label>
            <span>Alternativa {{ oIndex + 1 }}</span>
            <input v-model="option.text" placeholder="Texto da alternativa" />
          </label>
          <label class="radio-label">
            <input
              type="radio"
              :name="`correct-${qIndex}`"
              :value="oIndex"
              v-model="question.correctOption"
            />
            Correta
          </label>
        </div>
      </div>

      <button type="button" class="ghost" @click="addOption(question)">Adicionar alternativa</button>
    </div>

    <div class="form-actions">
      <button type="button" class="secondary" @click="addQuestion">Adicionar questão</button>
      <button type="button" class="primary" @click="submit">
        {{ props.exam ? 'Atualizar prova' : 'Salvar prova' }}
      </button>
      <button v-if="props.exam" type="button" class="ghost" @click="cancelEdit">Cancelar</button>
    </div>

    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>
