<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <header class="bg-sky-700 text-white">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Hospital Cardio IPS</h1>
          <p class="text-xs text-sky-100">
            Agenda de cardiología · {{ doctor.name }}
          </p>
        </div>
        <a
          href="/"
          class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
        >
          Volver al listado
        </a>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
      <!-- Mensaje flash de éxito -->
      <div
        v-if="successMessage"
        class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-2"
      >
        <span class="mt-0.5">✔</span>
        <p>{{ successMessage }}</p>
      </div>

      <!-- Ficha del médico -->
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm p-5 mb-6">
        <h2 class="text-2xl font-bold text-slate-900 mb-2">
          {{ doctor.name }}
        </h2>
        <p class="text-sm text-slate-700 mb-3">
          {{ doctor.profile }}
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-slate-600">
          <p><span class="font-semibold">Correo:</span> {{ doctor.email }}</p>
          <p><span class="font-semibold">Teléfono:</span> {{ doctor.phone }}</p>
        </div>
        <p
          class="mt-3 text-xs text-emerald-700 bg-emerald-50 border border-emerald-100 inline-block px-3 py-1 rounded"
        >
          Citas de {{ startHour }}:00 a {{ endHour }}:00 · Duración estándar: {{ duration }} minutos
        </p>
      </section>

      <!-- Calendario -->
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm p-4">
        <div class="flex items-center justify-between mb-3">
          <h3 class="font-semibold text-lg text-slate-900">Agenda semanal</h3>
          <p class="text-xs text-slate-500">
            Haz clic en un espacio disponible para solicitar una cita.
          </p>
        </div>

        <div class="relative rounded-md border border-slate-200 overflow-hidden bg-slate-50">
          <vue-cal
            :time="true"
            :events="events"
            default-view="week"
            @cell-click="onCellClick"
            @view-change="onViewChange"
            style="height: 520px;"
            :disable-views="['years', 'year', 'month', 'day']"
            locale="es"
            :event-default-color="eventColor"
            :event-render="renderEvent"
          />

          <!-- Tooltip personalizado -->
          <div
            v-if="tooltip.visible"
            :style="{ top: tooltip.y + 'px', left: tooltip.x + 'px' }"
            class="pointer-events-none absolute z-50 bg-slate-900 text-white text-xs px-2 py-1 rounded shadow-lg whitespace-nowrap"
          >
            {{ tooltip.text }}
          </div>
        </div>

        <div class="mt-3 flex flex-wrap gap-4 text-xs text-slate-600">
          <span class="flex items-center gap-1">
            <span class="inline-block w-3 h-3 rounded bg-slate-100 border border-slate-300"></span>
            Disponible
          </span>
          <span class="flex items-center gap-1">
            <span class="inline-block w-3 h-3 rounded bg-sky-300 border border-sky-500"></span>
            Ocupado (cita pendiente o confirmada)
          </span>
        </div>
      </section>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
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
import VueCal from 'vue-cal'
import 'vue-cal/dist/vuecal.css'
import { ref, watch, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const props = defineProps({
  doctor: Object,
  appointments: Array,
  duration_minutes: Number
})

const page = usePage()
const successMessage = computed(() => page.props.flash?.success || '')

// Config agenda
const startHour = 6
const endHour = 20
const duration = props.duration_minutes || 20
const eventColor = '#0ea5e9'

// Tooltip manual
const tooltip = ref({
  visible: false,
  text: '',
  x: 0,
  y: 0
})

const calendarMonday = ref(getMondayOfCurrentView())

function getMondayOfCurrentView(date) {
  const now = date ? new Date(date) : new Date()
  const day = now.getDay() === 0 ? 7 : now.getDay()
  now.setDate(now.getDate() - day + 1)
  now.setHours(0, 0, 0, 0)
  return now
}

function setCalendarMonday(date) {
  calendarMonday.value = getMondayOfCurrentView(date)
}

function onViewChange({ startDate }) {
  setCalendarMonday(startDate)
  events.value = getEventsWithTooltip()
}

function getEventsWithTooltip() {
  const result = []
  const msInMinute = 60000

  const occupied = (props.appointments || []).map(a => ({
    start: new Date(a.start_time.replace(' ', 'T')),
    end: new Date(a.end_time.replace(' ', 'T')),
    patient: a.patient_name,
    status: a.status
  }))

  const monday = calendarMonday.value

  for (let day = 0; day < 7; day++) {
    const dayDate = new Date(monday)
    dayDate.setDate(monday.getDate() + day)
    dayDate.setHours(0, 0, 0, 0)

    for (let h = startHour; h < endHour; h++) {
      for (let m = 0; m < 60; m += duration) {
        const slotStart = new Date(dayDate)
        slotStart.setHours(h, m, 0, 0)
        const slotEnd = new Date(slotStart.getTime() + duration * msInMinute)

        const occ = occupied.find(o => slotStart < o.end && slotEnd > o.start)

        if (occ) {
          result.push({
            start: slotStart,
            end: slotEnd,
            title: '',
            background: eventColor,
            tooltip: `Ocupado por: ${occ.patient} (${occ.status})`
          })
        }
      }
    }
  }

  return result
}

const events = ref(getEventsWithTooltip())

watch(calendarMonday, () => {
  events.value = getEventsWithTooltip()
})

function onCellClick(cell) {
  if (cell.event) return

  const date = new Date(cell.startDate)
  const hour = date.getHours()

  if (hour < startHour || hour >= endHour) {
    alert('Solo se pueden agendar citas entre 06:00 y 20:00.')
    return
  }

  router.visit(`/appointments/new?doctor_slug=${props.doctor.slug}&start=${cell.startDate}`)
}

function renderEvent({ event, element }) {
  if (!event) return

  element.textContent = ''

  element.onmouseenter = e => {
    if (!event.tooltip) return
    const rect = e.target.getBoundingClientRect()
    tooltip.value = {
      visible: true,
      text: event.tooltip,
      x: rect.left + rect.width / 2,
      y: rect.top - 30
    }
  }

  element.onmouseleave = () => {
    tooltip.value.visible = false
  }
}
</script>
