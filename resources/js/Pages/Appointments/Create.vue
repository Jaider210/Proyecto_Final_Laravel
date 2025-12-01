<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <header class="bg-sky-700 text-white">
      <div class="max-w-3xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Hospital Cardio IPS</h1>
          <p class="text-xs text-sky-100">
            Solicitud de cita con {{ doctor.name }}
          </p>
        </div>
        <a
          :href="`/doctors/${doctor.slug}`"
          class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
        >
          Volver a la agenda
        </a>
      </div>
    </header>

    <main class="flex-1 max-w-3xl mx-auto px-4 py-8">
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold mb-1 text-slate-900">
          Agendar cita con  {{ doctor.name }}
        </h2>
        <p class="text-sm text-slate-600 mb-4">
          Completa los datos del paciente para solicitar la cita. Recibirás un correo
          con la confirmación de la solicitud.
        </p>

        <form @submit.prevent="submit" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">
              Fecha y hora de inicio
            </label>
            <input
              type="datetime-local"
              v-model="form.start_time"
              class="border border-slate-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
              required
            />
            <div v-if="page.props.errors.start_time" class="text-red-500 text-xs mt-1">
              {{ page.props.errors.start_time }}
            </div>
            <p class="text-xs text-slate-500 mt-1">
              La cita tendrá una duración de {{ durationMinutes }} minutos.
              Solo se permiten horarios entre 06:00 y 20:00.
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">
              Nombre del paciente
            </label>
            <input
              v-model="form.patient_name"
              class="border border-slate-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
              required
            />
            <div v-if="page.props.errors.patient_name" class="text-red-500 text-xs mt-1">
              {{ page.props.errors.patient_name }}
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">
              Correo del paciente
            </label>
            <input
              v-model="form.patient_email"
              type="email"
              class="border border-slate-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
              required
            />
            <div v-if="page.props.errors.patient_email" class="text-red-500 text-xs mt-1">
              {{ page.props.errors.patient_email }}
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">
              Motivo de la consulta
            </label>
            <input
              v-model="form.reason"
              class="border border-slate-300 rounded px-3 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
            />
            <div v-if="page.props.errors.reason" class="text-red-500 text-xs mt-1">
              {{ page.props.errors.reason }}
            </div>
          </div>

          <div class="pt-2 flex items-center justify-between">
            <p class="text-xs text-slate-500">
              Al enviar, recibirás un correo de confirmación de solicitud.
            </p>
            <button
              class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
              type="submit"
            >
              Solicitar cita
            </button>
          </div>
        </form>
      </section>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
        <span>© Hospital Cardio IPS 2025</span>
        <div class="flex items-center gap-4">
          <a href="#" class="hover:text-white">Blog</a>
          <a href="#" class="hover:text-white">Facebook</a>
          <a href="#" class="hover:text-white">Instagram</a>
          <a href="#" class="hover:text-white">YouTube</a>
          <a href="#" class="hover:text-white">App</a>
        </div>
      </div>
    </footer>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const props = defineProps({
  doctor: Object,
  start: String,
  duration_minutes: Number
})

const page = usePage()
const durationMinutes = props.duration_minutes || 20

const initialStart =
  props.start && props.start !== 'undefined' && props.start !== 'null'
    ? props.start.replace(' ', 'T').slice(0, 16)
    : ''

const form = ref({
  doctor_id: props.doctor.id,
  doctor_slug: props.doctor.slug,
  patient_name: '',
  patient_email: '',
  reason: '',
  start_time: initialStart
})

function submit() {
  router.post('/appointments', form.value)
}
</script>
