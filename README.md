<div align="center">
  <img src="https://ui-avatars.com/api/?name=DS&size=128&background=0d6efd&color=fff&bold=true" alt="DentalSystem logo" width="80">
  <h1 align="center">DentalSystem</h1>
  <p align="center">Sistema de gestión odontológica multi-sucursal · Multi-tenant dental practice management</p>
  <p align="center">
    <a href="#-características">Características</a> ·
    <a href="#-stack-tecnológico">Stack</a> ·
    <a href="#-requisitos">Requisitos</a> ·
    <a href="#-instalación">Instalación</a> ·
    <a href="#-despliegue">Despliegue</a> ·
    <a href="#-licencia">Licencia</a>
  </p>
  <p align="center">
    <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php">
    <img src="https://img.shields.io/badge/Laravel-11.0-FF2D20?logo=laravel">
    <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql">
    <img src="https://img.shields.io/badge/Docker-ready-2496ED?logo=docker">
    <img src="https://img.shields.io/badge/tests-161_passing-success">
  </p>
</div>

---

## 📋 Características

### Gestión clínica
- **Pacientes** — Ficha completa con historia clínica, odontograma digital, tratamientos, recetas y planes de tratamiento
- **Citas** — Calendario con drag & drop, múltiples doctores, recordatorios automáticos (email + SMS)
- **Facturación** — Facturas con desglose de IVA, numeración por resolución DIAN, PDF profesional
- **Inventario** — Control de existencias, movimientos (entradas/salidas/ajustes), alerta de stock mínimo
- **Doctores** — Asignación de citas, productividad por período

### Portal del paciente
- Consulta de citas programadas e historial
- Agendamiento y cancelación en línea
- Perfil con datos fiscales

### Multi-sucursal
- Arquitectura multi-tenant por clínica (`clinic_id`)
- Roles y permisos: super-admin, admin, doctor, recepcionista, paciente
- Cada clínica con su propia configuración (horarios, impuestos, SMTP, datos DIAN)

### Colombia (fiscal)
- Tipo de documento CC / NIT / CE / PP / TI con dígito de verificación
- Régimen simplificado, común o no responsable
- Resolución DIAN con numeración automática y prefijo
- Factura electrónica: modelo `ElectronicInvoice` listo para integración DIAN
- PDF de factura con datos del adquiriente, desglose de IVA, QR placeholder

### Automatización
- Recordatorios de citas por email y SMS (comando programado)
- Backup automático de base de datos (mysqldump diario)
- Notificaciones push en dashboard
- Cola de trabajos con driver database

### Seguridad
- Multi-tenant con aislamiento por `clinic_id`
- Middleware de autorización por permisos (Spatie)
- Protección IDOR en todos los recursos
- Cabeceras de seguridad OWASP
- Rate limiting en login
- Auditoría de acciones críticas (AuditLog)
- Sentry para monitoreo de errores

---

## 🛠 Stack tecnológico

| Capa | Tecnología |
|------|-----------|
| **Backend** | PHP 8.3 · Laravel 11 · MySQL 8 |
| **Frontend** | Bootstrap 5 · jQuery · FullCalendar · Chart.js · Select2 |
| **Infraestructura** | Docker · Nginx · Mailpit |
| **PDF** | DomPDF (Barryvdh) |
| **Roles** | Spatie Laravel Permission |
| **SMS** | Twilio (con driver Log para desarrollo) |
| **Monitoreo** | Sentry |
| **Colas** | Database driver |
| **Pruebas** | PHPUnit · 161 tests funcionales |

---

## 📦 Requisitos

- PHP 8.3+
- Composer 2.x
- MySQL 8.0+
- Node.js 20+ (para assets)
- Docker + Docker Compose (recomendado)
- Extensiones PHP: bcmath, ctype, curl, dom, fileinfo, gd, gmp, iconv, intl, json, mbstring, openssl, pdo_mysql, tokenizer, xml, zip

---

## 🚀 Instalación

### Con Docker (recomendado)

```bash
# Clonar el repositorio
git clone https://github.com/tu-usuario/dental-system.git
cd dental-system

# Copiar entorno y generar key
cp .env.example .env
php artisan key:generate

# Iniciar contenedores
docker-compose up -d

# Instalar dependencias
docker-compose exec app composer install
docker-compose exec app npm install && npm run build

# Migrar base de datos con datos demo
docker-compose exec app php artisan migrate --seed

# Acceder
# http://localhost:8000
# Usuario: admin@clinica1.com / password
```

### Sin Docker

```bash
# Requiere MySQL y servidor web configurados
cp .env.example .env
# Editar .env con credenciales de base de datos
composer install
npm install && npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Usuarios demo

| Rol | Email | Contraseña |
|-----|-------|-----------|
| Super Admin | admin@clinica1.com | password |
| Doctor | doctor@clinica1.com | password |
| Recepcionista | recep@clinica1.com | password |
| Paciente | paciente@email.com | password |

---

## 🔧 Comandos útiles

```bash
# Desarrollo
docker-compose up -d                    # Iniciar entorno
docker-compose logs -f app              # Ver logs
docker-compose exec app bash            # Terminal dentro del contenedor

# Base de datos
php artisan migrate:fresh --seed        # Resetear BD con datos demo
php artisan db:backup                   # Backup manual

# Pruebas
php artisan test                        # Ejecutar tests
php artisan test --filter=InvoiceTest   # Tests específicos

# Mantenimiento
php artisan cache:clear                 # Limpiar caché
php artisan config:clear
php artisan view:clear

# Programados (vía cron / scheduler)
php artisan appointments:send-reminders # Enviar recordatorios
```

---

## 🌐 Variables de entorno clave

```
APP_ENV=local
APP_DEBUG=false
DB_DATABASE=dental_system

# Correo saliente por clínica (o global)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025

# SMS (log por defecto)
SMS_DRIVER=log
# Para Twilio:
# SMS_DRIVER=twilio
# SMS_TWILIO_SID=xxx
# SMS_TWILIO_TOKEN=xxx
# SMS_TWILIO_FROM=+1234567890

# Monitoreo
SENTRY_LARAVEL_DSN=
```

---

## 🏗 Estructura del proyecto

```
app/
├── Console/Commands/          # Comandos artesanales
│   ├── DatabaseBackup.php     # Backup BD automático
│   └── SendAppointmentReminders.php  # Recordatorios
├── Exports/                   # Exportaciones (reportes)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/             # CRUD administración
│   │   ├── Auth/              # Autenticación
│   │   └── Portal/            # Portal del paciente
│   └── Middleware/
│       ├── AuditMiddleware.php # Auditoría de acciones
│       └── SetTenant.php      # Aislamiento multi-tenant
├── Mail/                      # Mailables
├── Models/                    # Modelos Eloquent
├── Providers/
│   └── SmsServiceProvider.php # Servicio SMS
└── Services/
    ├── SmsService.php         # Abstracto SMS
    ├── SmsLogDriver.php       # Driver Log
    └── SmsTwilioDriver.php    # Driver Twilio
config/
└── sms.php                    # Configuración SMS
database/
└── migrations/                # Migraciones
resources/
└── views/
    ├── admin/                 # Vistas admin
    ├── portal/                # Portal paciente
    └── ...                    # Vistas principales
routes/
├── web.php                    # Rutas web
├── api.php                    # Rutas API
└── console.php                # Schedule
tests/                         # Tests PHPUnit
```

---

## 🧪 Tests

```bash
php artisan test
# 161 tests · 298 assertions
```

Cobertura: modelos, controladores, multi-tenant, citas, facturación, pagos, recetas, reportes, API.

---

## 🇨🇴 Colombia — Facturación electrónica DIAN

El sistema incluye la estructura completa para facturación electrónica colombiana:

- **Datos fiscales** de pacientes (CC/NIT, DV, régimen)
- **Resolución DIAN** por clínica (prefijo, rango, vigencia)
- **Numeración automática** con incremento atómico (`InvoiceResolution::nextNumber()`)
- **Desglose de IVA** por ítem
- **PDF** con formato colombiano, datos del adquiriente, resolución y QR placeholder
- **Modelo `ElectronicInvoice`** listo para almacenar CUFE y UUID

> ⚠️ La integración SOAP con DIAN (envío XML, firma electrónica) está pendiente — requiere certificado .pfx y habilitación ante la DIAN.

---

## 🤝 Contribuir

1. Fork el proyecto
2. Crea tu rama (`git checkout -b feature/nueva-funcionalidad`)
3. Commitea (`git commit -m 'feat: agrega nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto es software privado. Todos los derechos reservados.

---

<p align="center">Built with ❤️ for dental clinics in Colombia</p>
