# USAGE.md — Guía de Configuración del Sistema MTP

Sistema de gestión académica profesional diseñado para colegios técnicos. Esta guía cubre la instalación, configuración inicial y uso operativo.

---

## Tabla de Contenidos

1. [Instalación](#instalación)
2. [Configuración Inicial](#configuración-inicial)
3. [Inicialización con Datos de Ejemplo](#inicialización-con-datos-de-ejemplo)
4. [Gestión de Usuarios y Roles](#gestión-de-usuarios-y-roles)
5. [Flujos Operativos Principales](#flujos-operativos-principales)
6. [Troubleshooting](#troubleshooting)

---

## Instalación

### Requisitos

- PHP 8.2+
- Laravel 11+
- PostgreSQL 12+ (o MySQL 8+)
- Composer
- Node.js + npm
- Git

### Pasos de Instalación

```bash
# 1. Clonar el repositorio
git clone <tu-repo> MTP
cd MTP

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias Node
npm install

# 4. Copiar archivo de entorno
cp .env.example .env

# 5. Generar clave de aplicación
php artisan key:generate

# 6. Configurar base de datos en .env
# Editar: DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 7. Crear base de datos (manual en el gestor de BD)
# Ej: createdb -U postgres mtp_db

# 8. Ejecutar migraciones
php artisan migrate

# 9. Generar permisos de FilamentShield
php artisan shield:generate --all

# 10. Compilar assets frontend
npm run build

# 11. Crear almacenamiento simbólico para archivos públicos
php artisan storage:link
```

### Variables de Entorno (.env)

```env
# Database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=mtp_db
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña

# Mail (opcional, para notificaciones)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu_username
MAIL_PASSWORD=tu_password

# App
APP_NAME=MTP
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

---

## Configuración Inicial

### 1. Primera Ejecución

Después de migrar la base de datos, está lista para operar pero vacía. Necesitas:

```bash
# Opción A: Usar el seeder base (RECOMENDADO)
php artisan db:seed --class=SistemaBaseSeeder

# Esto crea:
# - Roles: super_admin, Profesor, Estudiante
# - 1 Colegio, 2 Carreras, 4 Cursos
# - 1 Año académico, 2 Períodos, 3 Períodos de Evaluación
# - Estados básicos (estudiante, profesor, inscripción, grupo, preinscripción)
# - 3 Usuarios de ejemplo (admin, profesor, estudiante)
```

**Credenciales de ejemplo después de sembrar:**

| Usuario | Email | Contraseña | Panel |
|---------|-------|-----------|-------|
| Admin | admin@mtp.edu.bo | password | `/sistema` |
| Profesor | juan.mamani@mtp.edu.bo | password | `/profesor` |
| Estudiante | maria.quispe@mtp.edu.bo | password | `/estudiante` |

### 2. Acceso al Panel Admin

```bash
# Inicia el servidor
php artisan serve

# Accede a http://localhost:8000/sistema
# Login con admin@mtp.edu.bo / password
```

### 3. Estados Básicos (Configuración Crítica)

Los estados son **catálogos reutilizables** en todo el sistema. Deben crearse en `/sistema → Configuración → Estados`:

**Tipo: estudiante**
- Activo (green)
- Inactivo (red)
- Egresado (blue)

**Tipo: profesor**
- Activo (green)
- Inactivo (red)

**Tipo: inscripción**
- Inscrito (green)
- Retirado (yellow)
- Aprobado (green)
- Reprobado (red)

**Tipo: grupo**
- Abierto (blue)
- En Curso (green)
- Cerrado (yellow)
- Finalizado (gray)

**Tipo: preinscripción**
- Pendiente (yellow)
- Aprobado (green)
- Rechazado (red)

> ℹ️ El seeder base ya crea estos automáticamente.

### 4. Estructura Física: Colegios, Aulas

**Colegio** (`/sistema → Administración → Colegios`)
- Representa una institución educativa.
- Campos: Nombre, dirección, teléfono, email, logo.
- Las aulas pertenecen a un colegio.

**Aula** (`/sistema → Configuración → Aulas`)
- Salón o espacio físico.
- Campos: Nombre, capacidad, ubicación, colegio, color.
- Vinculadas a grupos mediante horarios (Grupo Aula).

> ℹ️ Crear al menos 1 colegio y 2 aulas antes de crear grupos.

### 5. Estructura Académica: Carreras, Años, Períodos

**Carrera** (`/sistema → Académico → Carreras`)
- Programa de estudio (ej. "Técnico en Computación").
- Campos: Nombre, descripción, duración en años.

**Año Académico** (`/sistema → Administración → Años`)
- Ciclo lectivo (ej. "2026", "2025-2026").
- Campos: Nombre, fecha inicio, fecha fin, activo.
- Siempre marcar UNO como activo.

**Período** (`/sistema → Académico → Períodos`)
- Semestres o trimestres dentro del año.
- Campos: Nombre, año, fecha inicio, fecha fin, activo.
- Crear 2 períodos por año (Semestre 1 y Semestre 2).

**Período de Evaluación** (`/sistema → Académico → Períodos → [editar] → Períodos de Evaluación`)
- Parciales o cortes de evaluación dentro del período.
- Campos: Nombre, período, fecha inicio/fin, porcentaje.
- Ejemplo: Primer Parcial (30%), Segundo Parcial (30%), Final (40%).
- Los porcentajes **DEBEN SUMAR 100%**.

> ⚠️ **Crítico:** Crear al menos 1 año activo, 1 período, y 3 períodos de evaluación antes de crear grupos e inscribir estudiantes.

### 6. Plan Curricular

**Plan Curricular** (`/sistema → Académico → Plan Curricular`)
- Define qué cursos forman una carrera en un año determinado.
- Campos: Nombre, carrera, año, descripción, vigente.

**Curso Plan** (relación dentro del Plan)
- Vincula curso → plan curricular → semestre → obligatorio (sí/no).
- Crear desde la pestaña **Cursos** en la vista del Plan.

Flujo:
1. Crear Plan (ej. "Plan 2026 - Computación")
2. Editar Plan → Pestaña **Cursos**
3. Agregar cursos, indicar semestre y si es obligatorio.

### 7. Personas, Estudiantes, Profesores

**Persona** (`/sistema → Personal → Personas`)
- Base de datos de individuos (estudiantes, profesores, administrativos).
- Campos: Nombre, apellido, CI, fecha nacimiento, género, teléfono, email, dirección.
- **Prerequisito:** Crear la Persona ANTES de crear un Estudiante o Profesor.

**Profesor** (`/sistema → Personal → Profesores`)
- Docente del sistema.
- Campos: Persona, título profesional, especialidad, estado.
- Solo un usuario con rol Profesor puede crear estos.

**Estudiante** (`/sistema → Personal → Estudiantes`)
- Alumno matriculado.
- Campos: Persona, carrera, código, año ingreso, estado.
- Prerequisito: Persona existente.

Flujo de alta:
```
1. Personal → Personas → Crear
   ├─ Nombre: María
   ├─ Apellido: Quispe
   ├─ CI: 12345678
   └─ Otros datos...

2. Personal → Estudiantes → Crear
   ├─ Persona: (buscar María Quispe)
   ├─ Carrera: Técnico en Computación
   ├─ Código: EST-2026-001
   ├─ Año ingreso: 2026
   └─ Estado: Activo

3. Gestión de Usuarios (sección Roles y Permisos)
   ├─ Crear usuario: maria.quispe@mtp.edu.bo
   ├─ Asignar Persona: María Quispe
   └─ Rol: Estudiante
```

---

## Inicialización con Datos de Ejemplo

### Opción 1: Seeder Base (Automático)

```bash
php artisan db:seed --class=SistemaBaseSeeder
```

Crea:
- 3 roles (super_admin, Profesor, Estudiante)
- 1 colegio + 2 aulas
- 2 carreras + 4 cursos
- 1 plan curricular con cursos
- 1 año + 2 períodos + 3 períodos de evaluación
- Estados básicos
- 3 usuarios de ejemplo
- 1 grupo de ejemplo
- 1 inscripción + 2 calificaciones de ejemplo

### Opción 2: Cargar Datos Manuales

Si prefieres crear tus propios datos:

1. Acceder a `/sistema` como admin
2. Seguir la orden recomendada (ver abajo)

**Orden recomendado de creación:**

```
1. Colegios (Administración)
2. Aulas (Configuración)
3. Estados (Configuración)
4. Años Académicos (Administración)
5. Períodos (Académico)
6. Períodos de Evaluación (Académico → Períodos → editar)
7. Carreras (Académico)
8. Cursos (Académico)
9. Plan Curricular + Cursos (Académico)
10. Personas (Personal)
11. Estudiantes (Personal)
12. Profesores (Personal)
13. Grupos (Académico)
14. Grupo Aula (Académico → Grupos → editar)
15. Profesor Grupo (Académico → Grupos → editar)
16. Preinscripciones (Gestión)
17. Inscripciones (Gestión)
```

---

## Gestión de Usuarios y Roles

### Crear Usuario Nuevo

**Método 1: Desde Administrador**

1. `/sistema → Roles y Permisos → Usuarios → Crear`
2. Ingresar email y contraseña.
3. **Importante:** Seleccionar la **Persona** correspondiente (buscar CI o nombre).
4. Guardar.
5. Editar el usuario → Asignar rol (Profesor, Estudiante, etc.)

**Método 2: Tinker (Consola PHP)**

```bash
php artisan tinker

$persona = App\Models\Persona::find(5); // ID de la persona existente
$user = App\Models\User::create([
    'name' => 'Juan Pérez',
    'email' => 'juan.perez@mtp.edu.bo',
    'password' => bcrypt('tu_contraseña'),
    'persona_id' => $persona->id,
]);
$user->assignRole('Profesor'); // O 'Estudiante', 'super_admin'
```

### Cambiar Rol de Usuario

1. `/sistema → Roles y Permisos → Usuarios → [Editar]`
2. En la sección **Roles**, desmarcar rol anterior y marcar el nuevo.
3. Guardar.

### Resetear Contraseña

```bash
php artisan tinker

$user = App\Models\User::find(1); // O where('email', 'usuario@mtp.edu.bo')->first()
$user->update(['password' => bcrypt('nueva_contraseña')]);
```

### Desactivar Usuario

1. `/sistema → Roles y Permisos → Usuarios → [Editar]`
2. Desmarcar todos los roles.
3. Guardar.

> ℹ️ El usuario sin roles no podrá entrar a ningún panel.

---

## Flujos Operativos Principales

### Flujo 1: Preparar un Año Académico Nuevo

```
1. Administración → Años → Crear
   └─ Ej. Nombre: 2026, Fecha inicio: 01/02/2026, Fecha fin: 30/11/2026

2. Académico → Períodos → Crear (x2)
   ├─ Primer Semestre: 01/02 - 26/06
   └─ Segundo Semestre: 13/07 - 30/11

3. Períodos → [Editar] → Períodos de Evaluación → Crear (x3)
   ├─ Primer Parcial:  01/02 - 27/03 (30%)
   ├─ Segundo Parcial: 30/03 - 22/05 (30%)
   └─ Examen Final:    01/06 - 26/06 (40%)

4. Académico → Grupos → Crear
   ├─ Nombre: Grupo A
   ├─ Curso: [seleccionar]
   ├─ Año: 2026
   ├─ Período: Primer Semestre
   └─ Estado: Abierto

5. Grupos → [Editar] → Aulas → Agregar
   ├─ Aula: Laboratorio 201
   ├─ Día: Lunes
   └─ Hora: 08:00 - 10:00

6. Grupos → [Editar] → Profesores → Agregar
   ├─ Profesor: Juan Mamani
   └─ Rol: Titular
```

### Flujo 2: Inscribir Estudiante en Grupo

```
1. Personal → Personas → Crear (si no existe)

2. Personal → Estudiantes → Crear
   ├─ Persona: [buscar creada]
   ├─ Carrera: [seleccionar]
   ├─ Código: EST-2026-001
   └─ Estado: Activo

3. Gestión → Preinscripciones → Crear (opcional)
   ├─ Persona: [buscar]
   ├─ Carrera: [seleccionar]
   ├─ Año: 2026
   ├─ Estado: Pendiente → (luego editar a Aprobado)

4. Gestión → Inscripciones → Crear
   ├─ Estudiante: [buscar]
   ├─ Grupo: [seleccionar]
   ├─ Estado: Inscrito
   └─ Guardar

5. Roles y Permisos → Usuarios → Crear (acceso al sistema)
   ├─ Email: maria.quispe@mtp.edu.bo
   ├─ Contraseña: [generar]
   ├─ Persona: [buscar María Quispe]
   └─ Rol: Estudiante
```

### Flujo 3: Registrar Calificaciones (Profesor)

```
Opción A: Como administrador
1. Gestión → Inscripciones → [Editar] → Calificaciones
2. Agregar nueva fila
   ├─ Período de Evaluación: [seleccionar]
   ├─ Valor: [0-100]
   └─ Observación: [opcional]
3. Guardar

Opción B: Como profesor (panel /profesor)
1. Acceder a /profesor (con rol Profesor)
2. Mis Grupos → [ver asignaciones]
3. Calificaciones → Nueva calificación
   ├─ Estudiante: [solo muestra inscritos en sus grupos]
   ├─ Período: [seleccionar]
   ├─ Valor: [ingresar]
   └─ Guardar
```

### Flujo 4: Certificaciones (Estudiante)

```
1. Como administrador:
   Gestión → Inscripciones → [Editar] → Certificaciones
   ├─ Crear certificación
   ├─ Código: CERT-2026-001
   ├─ Tipo: [seleccionar]
   ├─ Fecha emisión: [hoy]
   └─ Documento: [subir PDF si aplica]

2. Como estudiante (/estudiante):
   Mis Certificaciones → [ver lista de certificados emitidos]
   └─ [Descargar documento si está disponible]
```

---

## Troubleshooting

### "No tengo acceso al panel"

**Causa:** Usuario sin rol asignado.

**Solución:**
```bash
# Como administrador:
# 1. Ir a /sistema → Roles y Permisos → Usuarios
# 2. Editar usuario → Asignar rol
# O usar Tinker:
php artisan tinker
$user = App\Models\User::where('email', 'usuario@mtp.edu.bo')->first();
$user->assignRole('Profesor'); // Asignar rol
```

### "Error: Persona no encontrada"

**Causa:** Intentar crear Estudiante/Profesor sin Persona preexistente.

**Solución:**
1. Personal → Personas → Crear
2. Ingresar todos los datos de la persona.
3. Luego crear Estudiante/Profesor.

### "No veo los cursos del plan curricular"

**Causa:** Plan Curricular creado sin cursos asociados.

**Solución:**
1. Académico → Plan Curricular → [Editar]
2. Pestaña "Cursos" → Agregar cursos
3. Indicar semestre y si es obligatorio.

### "El estudiante no aparece en la lista de inscripción"

**Causa:** Grupo y estudiante en años/carreras diferentes.

**Solución:**
1. Verificar que el grupo corresponde a un curso de la carrera del estudiante.
2. Verificar que el año del grupo coincide con la inscripción esperada.

### "Las calificaciones suman más de 100"

**Causa:** Porcentajes de períodos de evaluación incorrectos.

**Solución:**
1. Académico → Períodos → [Editar] → Períodos de Evaluación
2. Verificar que todos sumen exactamente 100%.
3. Ejemplo correcto:
   - Primer Parcial: 30%
   - Segundo Parcial: 30%
   - Final: 40%
   - **Total: 100%**

### "Error de permiso al crear usuario"

**Causa:** No tienes rol `super_admin`.

**Solución:**
```bash
php artisan tinker
$user = App\Models\User::where('email', 'tu_email@mtp.edu.bo')->first();
$user->assignRole('super_admin');
```

---

## Comandos Útiles

```bash
# Regenerar permisos de FilamentShield
php artisan shield:generate --all

# Limpiar caché
php artisan cache:clear

# Resetear base de datos (PELIGRO: borra todo)
php artisan migrate:fresh --seed

# Resetear solo el seeder base
php artisan db:seed --class=SistemaBaseSeeder

# Ver usuarios creados
php artisan tinker
App\Models\User::all();

# Ver roles disponibles
Spatie\Permission\Models\Role::all();

# Ver qué roles tiene un usuario
App\Models\User::find(1)->roles;
```

---

## Notas Finales

- **Backup regular:** Realizar copias de seguridad de la base de datos.
- **Soft Deletes:** Los registros eliminados no se borran, solo se marcan (puedes restaurarlos).
- **Restricciones de acceso:** El sistema usa roles y permisos. Cada panel filtra automáticamente por rol.
- **Email:** Si deseas notificaciones, configurar MAIL en .env.

---

**Última actualización:** Mayo 2026  
**Versión:** 1.0  
**Sistema:** MTP v1.0 + Filament v4 + Laravel 11
