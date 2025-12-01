# Hospital Cardio IPS – Agendamiento de Citas

Plataforma web para el **agendamiento, aprobación, rechazo y seguimiento de citas de cardiología** del Hospital Cardio IPS.  
Incluye un **portal público** para pacientes y un **módulo administrativo protegido** para el personal interno. [attached_file:14]

---

## 1. Tecnologías utilizadas

- **Backend:** Laravel 12.x, Eloquent ORM, migraciones, factories y seeders. [attached_file:14]  
- **Frontend:** Jetstream (Inertia + Vue 3) y Tailwind CSS. [attached_file:14]  
- **Calendario:** componente `vue-cal` para agendas semanales públicas y administrativas. [attached_file:14]  
- **Base de datos:** PostgreSQL / MySQL (según configuración local).  
- **Correo:** sistema de mail de Laravel usando Mailtrap en entorno de desarrollo. [attached_file:14]

---

## 2. Funcionalidad pública (sin autenticación)

### 2.1 Home – listado de médicos (`GET /`)

- Muestra **al menos 3 médicos activos** con nombre, perfil corto y correo. [attached_file:14]  
- Diseño con tarjetas en grilla responsiva (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`).  
- Cada tarjeta incluye botón **“Ver agenda semanal”** hacia el detalle del médico.  
- En el header hay botón **“Acceso administrativo”** que lleva al login/panel.

### 2.2 Perfil de médico y agenda semanal (`GET /doctors/{slug}`)

- Ficha del médico: nombre, perfil, correo y teléfono.  
- Texto con **horario de atención (06:00–20:00)** y duración estándar de cita.  
- Calendario semanal con `vue-cal` que muestra:  
  - **Disponible:** franjas sin cita.  
  - **Ocupado:** franjas con citas pendientes o confirmadas.  
- Clic en un espacio disponible → abre el formulario de reserva.

### 2.3 Reserva de cita (`GET /appointments/new?doctor_slug=...&start=...`)

- Formulario donde el paciente confirma **nombre, correo y teléfono**.  
- Muestra médico, fecha y hora ya seleccionados desde el calendario.

### 2.4 Creación de cita (`POST /appointments`)

- Crea la cita en estado **`pending`**. [attached_file:14]  
- Valida que:  
  - El horario esté entre **06:00 y 20:00**.  
  - No exista otra cita pendiente/confirmada del mismo médico que se solape.  
- Envía correo **“Solicitud de cita recibida”** al paciente.

---

## 3. Panel administrativo (con login Jetstream)

Todas las rutas usan middleware de autenticación Jetstream (**`auth` + `verified`**). [attached_file:14]

### 3.1 Dashboard resumido (`GET /home`)

- Filtro por médico.  
- Tarjetas con:  
  - **Citas pendientes**.  
  - **Próximas citas confirmadas**.  
- Tabla con las **5 próximas citas confirmadas** para el médico seleccionado.

### 3.2 Gestión de citas (`GET /admin/appointments`)

- Listado paginado con filtros por:  
  - **Estado:** `pending`, `confirmed`, `rejected`, `completed`.  
  - **Médico**.  
- Tabla responsiva envuelta en `overflow-x-auto` (scroll horizontal en móvil).  
- Acciones por fila:  
  - ✅ **Aceptar** cita (`pending → confirmed`).  
  - ❌ **Rechazar** cita (`pending → rejected`).  
  - ✔️ **Completar** cita (`confirmed → completed`).  
- Envía correo de **actualización de estado** al aceptar o rechazar. [attached_file:14]

### 3.3 Calendario semanal administrativo (`GET /admin/calendar?doctor_slug=...`)

- Calendario semanal por médico con `vue-cal`.  
- Eventos coloreados por estado:  
  - **Pendiente:** amarillo.  
  - **Confirmada:** verde.  
- Permite visualizar de forma rápida la carga de agenda de cada médico. [attached_file:14]

---

## 4. Reglas de negocio

Basadas en el enunciado del proyecto. [attached_file:14]

- **Duración estándar de cita**  
  - Configurada vía `APPOINTMENT_DURATION_MINUTES` en `.env` (ej. 20 minutos).  
  - Usada en el cálculo de slots en backend y en el calendario público.

- **Disponibilidad semanal por médico**  
  - Slots de 06:00 a 20:00 en bloques de la duración configurada.  
  - El calendario público solo permite agendar en slots disponibles.

- **No solapamiento de citas**  
  - Un médico no puede tener dos citas **pendientes o confirmadas** en el mismo horario.  
  - Se valida en backend antes de crear una nueva cita. [attached_file:14]

- **Flujo de estados**  
  - `pending → confirmed → completed`  
  - `pending → rejected`

- **Correos obligatorios**  
  - Al **crear** una cita (solicitud recibida).  
  - Al **aceptar** o **rechazar** una cita (estado actualizado). [attached_file:14]

---

## 5. Diseño y responsive

- Vistas principales con `min-h-screen`, `max-w-5xl mx-auto` y `px-4`, centrando contenido y adaptándose a distintos tamaños.  
- Tarjetas y secciones con `grid` y `flex-wrap` para no romperse en móvil.  
- Tablas del panel envueltas en `overflow-x-auto` con `min-w-[700px]` para permitir desplazamiento horizontal en pantallas pequeñas.  
- Plantillas de correo con tarjeta central de **600px** y `max-width: 100%`, optimizadas para clientes móviles. [attached_file:14]

---

## 6. Notificaciones por correo

### 6.1 `appointment_reserved.blade.php`

- **Asunto:** confirmación de recepción de solicitud.  
- **Cuerpo:**  
  - Saludo personalizado.  
  - Datos del médico.  
  - Fecha y hora de la cita.  
  - Estado “Pendiente de confirmación”.  
- Indica que se enviará otro correo cuando la cita sea aceptada o rechazada.

### 6.2 `appointment_status_changed.blade.php`

- **Asunto:** actualización del estado de la cita.  
- **Cuerpo:**  
  - Saludo, médico y fecha de la cita.  
  - Nuevo estado: Confirmada, Rechazada o Completada.  
  - Mensaje específico según el estado (asistir, reintentar, cierre de atención). [attached_file:14]

---

## 7. Cómo ejecutar el proyecto

1. **Clonar el repositorio**

- git clone <url-del-repo>
- cd arpeta-del-repo>

2. **Instalar dependencias**

- composer install
- npm install

3. **Configurar `.env`**

- Conexión a base de datos.  
- Credenciales de Mailtrap.  
- `APPOINTMENT_DURATION_MINUTES=20` (por ejemplo). [attached_file:14]

4. **Migraciones y seeders**

- php artisan migrate --seed

5. **Levantar servidores**

- php artisan serve
- npm run dev

6. **Acceso a la aplicación**
- Portal público: `http://localhost:8000/`  
- Panel administrativo: `http://localhost:8000/home` (requiere login Jetstream).

