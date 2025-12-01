<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud de cita recibida</title>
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
                                Confirmación de solicitud de cita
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
                                Hemos recibido tu solicitud de cita con
                                <strong>{{ optional($appointment->doctor)->name }}</strong>.
                            </p>

                            <p style="margin: 0 0 8px; font-size: 14px; color: #111827;">
                                Detalles de la solicitud:
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 16px; font-size: 13px; color: #374151;">
                                <tr>
                                    <td style="padding: 2px 8px 2px 0; font-weight: 600;">Fecha y hora:</td>
                                    <td style="padding: 2px 0;">
                                        {{ \Carbon\Carbon::parse($appointment->start_time)->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 2px 8px 2px 0; font-weight: 600;">Estado:</td>
                                    <td style="padding: 2px 0;">
                                        Pendiente de confirmación
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 12px; font-size: 13px; color: #4b5563;">
                                Un profesional del Hospital Cardio IPS revisará la solicitud y recibirás
                                un nuevo correo cuando la cita sea <strong>aceptada</strong> o
                                <strong>rechazada</strong>.
                            </p>

                            <p style="margin: 0 0 4px; font-size: 13px; color: #4b5563;">
                                Si no fuiste tú quien realizó esta solicitud, por favor ignora este mensaje.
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
