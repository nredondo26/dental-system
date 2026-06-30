# Colombia Roadmap — DentalSystem

## Objetivo
Adaptar el sistema para cumplir con la facturación electrónica colombiana (DIAN), incluyendo datos fiscales de pacientes, numeración con resolución, IVA, SMS, portal paciente, auditoría y backups.

## Estado actual

### ✅ Completado (Fase 1)
- **Migraciones**: Datos fiscales en `patients` (document_type, document_number, dv, regime) y `clinics` (document_type, document_number, dv, regime, economic_activity_code, municipality_code, resolución DIAN en settings)
- **Tabla `invoice_resolutions`**: prefijo, rango numérico, vigencia, active
- **Tabla `electronic_invoices`**: invoice_id, clinic_id, cufe, uuid_dian, status, xml_sent, xml_response, error_message, attempts, sent_at
- **Columnas `invoice_items`**: tax_percentage, tax_amount, total_with_tax
- **Modelos**: `Patient` (fiscal fields + casts), `Clinic` (fiscal fields + resolutionPrefix()), `InvoiceResolution` (nextNumber() atómico), `ElectronicInvoice`, `Invoice` (resolution(), electronicInvoice(), forClinic()), `InvoiceItem` (tax fields)
- **Vistas paciente**: formulario con CC/NIT/CE/PP/TI, DV, régimen; show con datos fiscales
- **Vistas clínica**: settings con sección datos fiscales + resolución DIAN
- **Vistas factura**: documento del adquiriente en show y PDF
- **PDF colombiano**: QR placeholder, CUFE, resolución DIAN, IVA, CIIU, datos emisor/adquiriente
- **Controladores**: `PatientController` (validación fiscal), `ClinicController::updateSettings` (fiscal fields + resolución)
- **Lang files**: es/en para pacientes (document_type, régimen, dv) y clínicas

### ✅ Completado (Fase 4 — SMS)
- `config/sms.php` — configuración multi-driver
- `app/Services/SmsService` — abstracto
- `app/Services/SmsLogDriver` — escribe a log
- `app/Services/SmsTwilioDriver` — envía vía Twilio API
- `app/Providers/SmsServiceProvider` — singleton binding
- `bootstrap/app.php` — registrado como provider
- `AppointmentController@store` — SMS al crear cita si paciente tiene teléfono

### ✅ Completado (Fase 5 — Portal paciente)
- `PatientPortalController` — dashboard, appointments (list + book + cancel + reschedule), profile
- Rutas portal bajo `Route::prefix('portal')->middleware('role:patient')`
- Vistas: dashboard, appointments, book, profile, reschedule, no_record

### ✅ Completado (Fase 6 — Auditoría)
- Migración `audit_logs` (user_id, clinic_id, action, model_type, model_id, old/new_values, ip, user_agent)
- `AuditLog` model
- `AuditMiddleware` — logging automático para pacientes, facturas, citas, clínicas, usuarios
- Middleware registrado como alias `audit` en `bootstrap/app.php`

### ✅ Completado (Fase 6 — Reglas Colombia)
- Numeración de facturas con `InvoiceResolution::nextNumber()` (incremento atómico)
- PDF colombiano con QR placeholder, resolución DIAN, datos fiscales
- COP como moneda default en `Clinic` model

### ✅ Completado (Fase 8 — Backup + Sentry)
- `app/Console/Commands/DatabaseBackup` — mysqldump + limpieza 30 días
- Schedule diario 02:00 en `routes/console.php`
- `config/sentry.php` — DSN, traces_sample_rate 0.2

## ❌ Pendiente / Bloqueado

### Fase 2 — Facturación electrónica DIAN
- [ ] Registro de `ElectronicInvoice` al crear factura
- [ ] Generación XML según Anexo Técnico 5.0 (factura electrónica venta)
- [ ] Firma electrónica (certificado .pfx)
- [ ] SOAP client para envío a DIAN
- [ ] Recepción de CUFE y UUID
- [ ] QR con CUFE en PDF
- **Bloqueante**: Requiere firma electrónica y habilitación DIAN

### Fase 3 — Medios de pago
- [ ] Integración MercadoPago / Wompi / PSE
- [ ] Webhook de confirmación
- [ ] Conciliación automática
- **Bloqueante**: Requiere merchant accounts

### Fase 7 — Módulo de suscripciones
- [ ] Planes mensuales por clínica
- [ ] Facturación recurrente
- [ ] Self-service registration
- **Bloqueante**: Depende de Fase 3 (pagos)

## Notas técnicas
- `InvoiceResolution::nextNumber()` usa transacción + increment atómico para evitar duplicados
- SMS usa driver `log` por defecto; cambiar a Twilio con `SMS_DRIVER=twilio` + credenciales en `.env`
- Portal paciente requiere rol `patient` y registro existente en tabla `patients` con mismo email que el usuario
- Audit middleware se aplica vía alias `audit` en rutas individuales (aún no aplicado en web.php)
- DIAN y pagos son independientes del resto del sistema; se pueden agregar sin modificar lo existente
