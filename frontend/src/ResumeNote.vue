<script setup lang="ts">
import { computed, ref } from 'vue'
import axios from 'axios'
import api from './services/api'

type Note = { task_id: number; body: string }
const props = defineProps<{
  taskId: number
  current: Note | null
  writable: boolean
  busy: boolean
}>()
const emit = defineEmits<{
  changed: [taskId: number, note: Note | null]
  expired: []
}>()

const draft = ref(props.current?.body ?? '')
const length = computed(() => Array.from(draft.value.trim()).length)
const saving = ref(false)
const feedback = ref('')
const removing = ref(false)

async function persist(remove = false) {
  if (saving.value || props.busy) return
  const id = props.taskId
  const url = '/tasks/' + id + '/resume-note'
  feedback.value = ''
  saving.value = true
  try {
    let note: Note | null = null
    if (remove) {
      await api.delete(url)
    } else {
      const response = await api.put<{ data: Note }>(url, { body: draft.value.trim() })
      note = response.data.data
    }
    draft.value = note?.body ?? ''
    emit('changed', id, note)
    feedback.value = remove ? 'Catatan dihapus.' : 'Catatan tersimpan.'
  } catch (error) {
    if (axios.isAxiosError(error) && error.response?.status === 401) {
      emit('expired')
      return
    }
    feedback.value = axios.isAxiosError(error) && error.response?.status === 422
      ? error.response.data.message
      : 'Perubahan belum tersimpan. Cek koneksi dan coba lagi.'
  } finally {
    saving.value = false
    removing.value = false
  }
}
</script>

<template>
  <section class="step-box resume" aria-label="Catatan lanjut">
    <span>CATATAN LANJUT</span>
    <form v-if="writable" @submit.prevent="persist()">
      <label for="resume-body">Mau lanjut dari mana?</label>
      <textarea
        id="resume-body"
        v-model="draft"
        placeholder="Misalnya, lanjutkan tabel di halaman 4."
        rows="3"
        required
        :disabled="busy || saving"
        aria-describedby="resume-count"
        @input="feedback = ''; removing = false"
      ></textarea>
      <small id="resume-count">{{ length }}/160 karakter</small>
      <button
        class="outline-button"
        type="submit"
        :disabled="busy || saving || !length || length > 160 || removing"
      >SIMPAN CATATAN</button>
    </form>
    <p v-else>{{ current?.body || 'Mulai tugas dulu untuk menulis catatan.' }}</p>
    <template v-if="current">
      <button
        v-if="!removing"
        class="text-button destructive"
        :disabled="busy || saving"
        type="button"
        @click="removing = true"
      >HAPUS CATATAN</button>
      <div v-else class="delete-confirmation">
        <p>Hapus catatan ini?</p>
        <button class="danger-button" type="button" :disabled="busy || saving" @click="persist(true)">HAPUS</button>
        <button class="text-button" type="button" :disabled="saving" @click="removing = false">BATAL</button>
      </div>
    </template>
    <p v-if="feedback" role="status">{{ feedback }}</p>
  </section>
</template>

<style scoped>
.resume form {
  display: grid;
  gap: 10px;
  margin-top: 12px;
}
.resume textarea {
  width: 100%;
  min-width: 0;
  padding: 10px;
  border: 1px solid currentColor;
  color: inherit;
  resize: vertical;
}
.resume small { justify-self: end; }
.resume p { white-space: pre-wrap; overflow-wrap: anywhere; }
</style>
