<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización del estado de tu cita</title>
</head>
<body style="margin: 0; padding: 0; background-color: #e5e7eb; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
        <tr>
            <td align="center" style="padding: 24px 0;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 100%; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);">
                    <!-- Encabezado -->
                    <tr>
                        <td style="background-color: #0369a1; padding: 16px 24px; color: #e0f2fe;">
                            <h1 style="margin: 0; font-size: 18px; font-weight: 700;">
                                Hospital Cardio IPS
                            </h1>
                            <p style="margin: 4px 0 0; font-size: 12px; color: #bae6fd;">
                                Actualización del estado de tu cita
                            </p>
                        </td>
                    </tr>

                    <!-- Contenido -->
                    <tr>
                        <td style="padding: 24px;">
                            <p style="margin: 0 0 12px; font-size: 14px; color: #0f172a;">
                                Hola <strong>{{ $appointment->patient_name }}</strong>,
                            </p>

                            <p style="margin: 0 0 12px; font-size: 14px; color: #111827;">
                                Tu cita con
                                <strong>{{ optional($appointment->doctor)->name }}</strong>
                                programada para el
                                <strong>{{ \Carbon\Carbon::parse($appointment->start_time)->format('d/m/Y H:i') }}</strong>
                                ha cambiado de estado.
                            </p>

                            @php
                                $status = $appointment->status;
                                $label = match($status) {
                                    'confirmed' => 'Confirmada',
                                    'rejected'  => 'Rechazada',
                                    'completed' => 'Completada',
                                    default     => ucfirst($status),
                                };
                            @endphp

                            <p style="margin: 0 0 12px; font-size: 14px; color: #111827;">
                                Nuevo estado de la cita:
                                <span
                                    style="
                                        display: inline-block;
                                        padding: 2px 8px;
                                        border-radius: 9999px;
                                        font-size: 12px;
                                        background-color: #e5e7eb;
                                        color: #374151;
                                    "
                                >
                                    {{ $label }}
                                </span>
                            </p>

                            @if ($status === 'confirmed')
                                <p style="margin: 0 0 8px; font-size: 13px; color: #4b5563;">
                                    Te esperamos en nuestras instalaciones unos minutos antes de la hora
                                    programada. No olvides llevar tu documento de identidad y, si aplica,
                                    la orden médica.
                                </p>
                            @elseif ($status === 'rejected')
                                <p style="margin: 0 0 8px; font-size: 13px; color: #4b5563;">
                                    La cita no pudo ser aprobada en el horario solicitado. Puedes ingresar
                                    nuevamente al portal para elegir otra fecha y hora disponibles.
                                </p>
                            @elseif ($status === 'completed')
                                <p style="margin: 0 0 8px; font-size: 13px; color: #4b5563;">
                                    La cita ha sido registrada como completada. Gracias por confiar en el
                                    Hospital Cardio IPS.
                                </p>
                            @endif

                            <p style="margin: 8px 0 0; font-size: 13px; color: #6b7280;">
                                Si tienes dudas sobre tu cita, comunícate con nuestra línea de atención
                                o a través de los canales oficiales del Hospital.
                            </p>
                        </td>
                    </tr>

                    <!-- Pie -->
                    <tr>
                        <td style="background-color: #f3f4f6; padding: 16px 24px; font-size: 11px; color: #6b7280;">
                            <p style="margin: 0 0 4px;">
                                Atentamente,<br>
                                <strong>Área de Agendamiento de Citas</strong><br>
                                Hospital Cardio IPS
                            </p>
                            <p style="margin: 4px 0 0;">
                                Este es un correo automático, por favor no lo respondas.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
