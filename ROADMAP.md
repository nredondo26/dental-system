# Roadmap de Cambios — Dental System

## Fase 1 — Correcciones críticas
- [x] APP_DEBUG=false en .env
- [x] Cabeceras de seguridad OWASP
- [x] Rate limiting en login
- [x] Fix IDOR en Appointment/Invoice/Treatment/User controllers
- [x] Fix autocomplete medicamentos en recetas
- [x] Fix dropdown cerrar sesión
- [x] Traducir strings hardcodeados en clinical_records/edit.blade.php
- [x] Agregar link "¿Olvidaste tu contraseña?" en login
- [x] Agregar índices a columnas clave (email, status, patient_id)
- [x] Fix odontograma: upsert en lugar de delete+recreate

## Fase 2 — PDF y documentos
- [x] PDF de recetas médicas
- [x] PDF de historia clínica
- [x] PDF de planes de tratamiento

## Fase 3 — Comunicación con paciente
- [x] Mailable de confirmación de cita
- [x] Mailable de recordatorio de cita (24h antes)
- [x] Mailable de cancelación
- [x] Scheduler command para enviar recordatorios
- [x] Link de recuperación de contraseña funcional

## Fase 4 — Reportes financieros
- [x] Reporte de estados de cuenta por paciente
- [x] Reporte de antigüedad de saldos (30/60/90+ días)
- [x] Reporte de productividad por doctor
- [x] Reporte de valoración de inventario
- [x] Exportar reportes a PDF

## Fase 5 — Inventario avanzado
- [x] Modelo InventoryMovement (entradas/salidas/ajustes)
- [x] UI para registrar movimientos
- [x] Vincular consumo de inventario a tratamientos
- [x] Alerta de stock mínimo

## Fase 6 — Planes de tratamiento completos
- [x] UI para agregar tratamientos directamente al plan
- [x] Aceptar/rechazar plan por paciente
- [x] Convertir plan aprobado en factura

## Fase 7 — Automatización
- [x] Cola de trabajos (database driver)
- [x] Command schedule para recordatorios
- [x] Notificaciones push al dashboard

## Fase 8 — UX/UI
- [x] Sidebar responsive con offcanvas para móvil
- [x] Drag & drop en calendario de citas
- [x] Modo oscuro
- [x] Loading states en operaciones AJAX

## Fase 9 — Datos demo
- [x] Seeder con pacientes demo
- [x] Seeder con citas demo
- [x] Seeder con tratamientos/facturas demo

## Fase 10 — API completa
- [x] Endpoints CRUD para recetas
- [x] Endpoints CRUD para medicamentos
- [x] Endpoints CRUD para inventario
- [x] Endpoint para guardar odontograma
- [x] Versionado de API (/api/v1/)

## Fase 11 — Testing
- [x] Tests unitarios para modelos
- [x] Tests de feature para citas
- [x] Tests de feature para pagos
- [x] Tests de feature para recetas
- [x] Tests de feature para reportes
- [x] Tests de API
