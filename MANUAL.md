# Manual de Usuario — Módulo Tecnológico Cochabamba

Sistema de gestión académica para el Módulo Tecnológico Cochabamba.  
Tres paneles independientes según el rol del usuario.

---

## Acceso al sistema

Página de inicio: `http://[servidor]/`

| Rol | Panel | URL |
|-----|-------|-----|
| Administrativos / Coordinadores / Secretaría | Admin | `/sistema` |
| Docentes | Profesor | `/profesor` |
| Estudiantes | Estudiante | `/estudiante` |

---

## Manuales por rol

| Manual | Descripción |
|--------|-------------|
| **[MANUAL-ADMIN.md](MANUAL-ADMIN.md)** | Panel administrativo — gestión completa del sistema. Incluye roles extendidos: `super_admin`, `Coordinador`, `Secretario`, `Director`. |
| **[MANUAL-PROFESOR.md](MANUAL-PROFESOR.md)** | Panel docente — registro de calificaciones y consulta de grupos asignados. |
| **[MANUAL-ESTUDIANTE.md](MANUAL-ESTUDIANTE.md)** | Panel estudiantil — preinscripción, consulta de inscripciones, calificaciones y certificaciones. |

---

## Roles del sistema

| Rol | Panel | Descripción |
|-----|-------|-------------|
| `super_admin` | `/sistema` | Control total. Gestión de usuarios, roles, configuración y todos los módulos académicos. |
| `Coordinador` | `/sistema` | Gestión académica. Sin acceso a configuración del sistema ni usuarios. |
| `Secretario` | `/sistema` | Gestión de inscripciones y preinscripciones. Lectura de datos académicos. |
| `Director` | `/sistema` | Lectura general y aprobación de preinscripciones. |
| `Profesor` | `/profesor` | Ver grupos asignados. Registrar y editar calificaciones propias. |
| `Estudiante` | `/estudiante` | Consulta de inscripciones, calificaciones y certificaciones. Enviar preinscripciones. |

> Los roles `Coordinador`, `Secretario` y `Director` deben crearse manualmente desde **Roles y Permisos → Roles** con los permisos correspondientes. Ver `MANUAL-ADMIN.md` sección "Gestión de Roles".

---

## Credenciales iniciales

```bash
php artisan db:seed --class=SistemaBaseSeeder
```

| Usuario | Email | Contraseña | Panel |
|---------|-------|-----------|-------|
| Admin | admin@mtp.edu.bo | password | `/sistema` |
| Profesor | juan.mamani@mtp.edu.bo | password | `/profesor` |
| Estudiante | maria.quispe@mtp.edu.bo | password | `/estudiante` |

> Cambiar estas contraseñas inmediatamente en producción.

---

## Flujos principales

### Nuevo estudiante (desde cero)
1. Admin: `Personal → Personas → Crear`
2. Admin: `Personal → Estudiantes → Crear`
3. Admin: `Roles y Permisos → Usuarios → Crear` con rol `Estudiante`

### Nuevo estudiante (por preinscripción)
1. Estudiante envía solicitud desde `/estudiante → Mi Preinscripción`
2. Admin aprueba en `Gestión → Preinscripciones` — se crea el Estudiante automáticamente
3. Admin crea cuenta de usuario con rol `Estudiante` (o usa "Generar credenciales")

### Nuevo docente
1. Admin: `Personal → Personas → Crear`
2. Admin: `Personal → Profesores → Crear`
3. Admin: `Personal → Profesores → "Generar credenciales"` (descarga CSV con accesos)

### Apertura de año académico
1. `Administración → Años → Crear`
2. `Académico → Períodos → Crear` (x2 semestres)
3. Por cada período: `Períodos de Evaluación → Crear` (Parcial 1 30%, Parcial 2 30%, Final 40%)
4. `Académico → Grupos → Crear` + asignar profesores y aulas

---

## Documentación técnica

| Documento | Contenido |
|-----------|-----------|
| **USAGE.md** | Instalación, configuración, inicialización del sistema |
| **PERMISSIONS.md** | Roles, permisos granulares y control de acceso técnico |
| **CLAUDE.md** | Instrucciones para desarrollo con Claude Code |
| **README.md** | Información general del proyecto |
