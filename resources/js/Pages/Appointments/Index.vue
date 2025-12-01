<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <!-- Header admin -->
    <header class="bg-sky-700 text-white">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold tracking-tight">Panel administrativo</h1>
          <p class="text-xs text-sky-100">Gestión de citas · Hospital Cardio IPS</p>
        </div>

        <!-- Botones -->
        <div class="flex items-center gap-2">
          <a
            href="/home"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
          >
            Resumen
          </a>
          <a
            href="/admin/calendar"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-300"
          >
            Ver calendario admin
          </a>
          <a
            href="/"
            class="text-xs bg-sky-600 hover:bg-sky-500 px-3 py-1 rounded-md border border-sky-400"
          >
            Ver portal público
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
      <h2 class="text-2xl font-semibold text-slate-900 mb-2">Gestión de citas</h2>
      <p class="text-sm text-slate-600 mb-6">
        Revisa las solicitudes, filtra por estado o médico y acepta, rechaza o completa las citas.
      </p>

      <!-- Filtros -->
      <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4 mb-6">
        <h3 class="text-sm font-semibold text-slate-800 mb-3">Filtros</h3>
        <div class="flex flex-wrap gap-4">
          <div>
            <label class="block text-xs font-medium mb-1 text-slate-600">Estado</label>
            <select
              v-model="localFilters.status"
              @change="applyFilters"
              class="border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
            >
              <option value="">Todos</option>
              <option value="pending">Pendiente</option>
              <option value="confirmed">Confirmada</option>
              <option value="rejected">Rechazada</option>
              <option value="completed">Completada</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1 text-slate-600">Médico</label>
            <select
              v-model="localFilters.doctor_id"
              @change="applyFilters"
              class="border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500"
            >
              <option value="">Todos</option>
              <option
                v-for="doc in doctors"
                :key="doc.id"
                :value="doc.id"
              >
                {{ doc.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <!-- Tabla de citas -->
      <section class="bg-white border border-slate-200 rounded-lg shadow-sm">
        <div class="overflow-x-auto">
          <table class="w-full text-sm border-collapse min-w-[700px]">
            <thead class="bg-slate-100">
              <tr>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Paciente
                </th>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Correo
                </th>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Médico
                </th>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Inicio
                </th>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Fin
                </th>
                <th class="border border-slate-200 px-3 py-2 text-left text-xs font-semibold text-slate-700">
                  Estado
                </th>
                <th class="border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700">
                  Acciones
                </th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="appt in appointments.data"
                :key="appt.id"
                class="hover:bg-slate-50"
              >
                <td class="border border-slate-200 px-3 py-2">
                  {{ appt.patient_name }}
                </td>
                <td class="border border-slate-200 px-3 py-2 text-slate-600">
                  {{ appt.patient_email }}
                </td>
                <td class="border border-slate-200 px-3 py-2 text-slate-600">
                  {{ appt.doctor?.name }}
                </td>
                <td class="border border-slate-200 px-3 py-2 text-slate-600">
                  {{ formatDate(appt.start_time) }}
                </td>
                <td class="border border-slate-200 px-3 py-2 text-slate-600">
                  {{ formatDate(appt.end_time) }}
                </td>
                <td class="border border-slate-200 px-3 py-2">
                  <span
                    :class="statusClass(appt.status)"
                    class="px-2 py-0.5 rounded-full text-xs font-semibold"
                  >
                    {{ statusLabel(appt.status) }}
                  </span>
                </td>
                <td class="border border-slate-200 px-3 py-2 text-center">
                  <div class="flex gap-2 justify-center">
                    <button
                      v-if="appt.status === 'pending'"
                      @click="accept(appt.id)"
                      class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-md text-xs font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    >
                      Aceptar
                    </button>
                    <button
                      v-if="appt.status === 'pending'"
                      @click="reject(appt.id)"
                      class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded-md text-xs font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-rose-500"
                    >
                      Rechazar
                    </button>
                    <button
                      v-if="appt.status === 'confirmed'"
                      @click="complete(appt.id)"
                      class="bg-sky-600 hover:bg-sky-700 text-white px-3 py-1 rounded-md text-xs font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-sky-500"
                    >
                      Completar
                    </button>
                  </div>
                </td>
              </tr>

              <tr v-if="appointments.data.length === 0">
                <td
                  colspan="7"
                  class="border border-slate-200 px-3 py-6 text-center text-slate-500 text-sm"
                >
                  No hay citas para los filtros seleccionados.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

    <footer class="bg-sky-700">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between text-xs text-sky-100">
        <span>© Hospital Cardio IPS 2025 · Panel administrativo</span>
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
import { computed, reactive } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  appointments: Object,
  doctors: Array,
  filters: Object
})

const appointments = computed(() => props.appointments)
const doctors = computed(() => props.doctors)

const localFilters = reactive({
  status: props.filters?.status || '',
  doctor_id: props.filters?.doctor_id || ''
})

function applyFilters() {
  router.get(
    route('appointments.index'),
    {
      status: localFilters.status || undefined,
      doctor_id: localFilters.doctor_id || undefined
    },
    {
      preserveState: true,
      replace: true
    }
  )
}

function accept(id) {
  if (!confirm('¿Aceptar esta cita?')) return
  router.post(route('appointments.accept', id))
}

function reject(id) {
  if (!confirm('¿Rechazar esta cita?')) return
  router.post(route('appointments.reject', id))
}

function complete(id) {
  if (!confirm('¿Marcar esta cita como completada?')) return
  router.post(route('appointments.complete', id))
}

function formatDate(value) {
  if (!value) return ''
  return value.replace('T', ' ')
}

function statusClass(status) {
  if (status === 'pending') return 'bg-amber-100 text-amber-800'
  if (status === 'confirmed') return 'bg-emerald-100 text-emerald-800'
  if (status === 'rejected') return 'bg-rose-100 text-rose-800'
  if (status === 'completed') return 'bg-sky-100 text-sky-800'
  return 'bg-slate-100 text-slate-800'
}

function statusLabel(status) {
  if (status === 'pending') return 'Pendiente'
  if (status === 'confirmed') return 'Confirmada'
  if (status === 'rejected') return 'Rechazada'
  if (status === 'completed') return 'Completada'
  return status
}
</script>
