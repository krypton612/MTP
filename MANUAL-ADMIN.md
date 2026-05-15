# Manual del Administrador — Módulo Tecnológico Cochabamba

Panel de acceso: **`/sistema`**

---

## Roles administrativos

El panel `/sistema` es accesible por varios roles con distintos niveles de privilegio. El sistema usa **FilamentShield + Spatie Permissions** para el control granular.

| Rol | Descripción | Acceso |
|-----|-------------|--------|
| `super_admin` | Control total del sistema | Todo |
| `Coordinador` | Gestión académica, sin configuración del sistema | Académico + Personal + Gestión |
| `Secretario` | Gestión de preinscripciones e inscripciones | Gestión + Personal (lectura) |
| `Director` | Consulta y aprobaciones | Lectura general + Aprobar preinscripciones |

> Para crear roles adicionales: `Roles y Permisos → Roles → Crear`. Ver sección [Gestión de Roles](#gestión-de-roles).

---

## Credenciales iniciales

Después de ejecutar el seeder base:

```bash
php artisan db:seed --class=SistemaBaseSeeder
```

| Usuario | Email | Contraseña |
|---------|-------|-----------|
| Admin | admin@mtp.edu.bo | password |

> **Cambiar contraseña inmediatamente en producción.**

---

## Acceso al sistema

1. Ingresar a `http://[servidor]/sistema`
2. Iniciar sesión con email y contraseña
3. Si aparece error 403: el usuario no tiene el rol `super_admin` o un rol con acceso al panel

---

## Estructura del panel

El panel está organizado en **5 clusters** (pestañas en la barra superior):

```
Académico   │ Carreras, Cursos, Plan Curricular, Grupos, Períodos
Administración │ Años, Colegios
Configuración │ Aulas, Estados
Personal    │ Personas, Estudiantes, Profesores
Gestión     │ Preinscripciones, Inscripciones, Calificaciones, Certificaciones
```

---

## Cluster Académico

### Carreras

Programas académicos ofrecidos por la institución. Todas las carreras tienen 3 años de estudio.

**Campos:**
- **Nombre** — Ej. "Técnico en Computación"
- **Descripción** — Breve descripción del programa
- **Duración en años** — Generalmente `3`

**Acciones:**
- Crear, editar, eliminar (soft delete), restaurar
- Ver cursos asociados (pestaña relaciones)

---

### Cursos

Materias o asignaturas que componen las carreras.

**Campos:**
- **Nombre** — Ej. "Programación I"
- **Descripción**
- **Créditos**
- **Carrera** — A qué carrera pertenece

**Filtros disponibles:** Por carrera.

---

### Plan Curricular

Define la estructura académica de una carrera para un año dado.

**Campos:**
- **Nombre** — Ej. "Plan 2024"
- **Carrera** — Carrera asociada
- **Año** — Año académico vigente
- **Vigente** — Si está activo o no

En la pestaña **Cursos Plan** se agregan los cursos que forman parte del plan (con semestre y si es obligatorio).

---

### Grupos

Secciones en las que se divide un curso para un período dado.

**Campos:**
- **Nombre** — Ej. "Grupo A"
- **Curso** — Materia que se dicta
- **Año académico**
- **Período** — Semestre/trimestre
- **Cupo máximo**
- **Estado** — Activo, Inactivo, etc.

**Pestañas en edición:**
- **Profesores** — Asignar docentes al grupo con su rol (Titular, Auxiliar, Suplente)
- **Aulas** — Asignar espacios físicos y horarios

---

### Grupo Aula

Horarios específicos de un grupo en un aula.

**Campos:**
- **Grupo**, **Aula**
- **Día de la semana** — Lunes a Domingo
- **Hora inicio / Hora fin**

---

### Períodos

Semestres o trimestres dentro de un año académico.

**Campos:**
- **Nombre** — Ej. "Primer Semestre 2026"
- **Año académico**
- **Fecha inicio / Fecha fin**
- **Activo**

**Pestañas en edición:**
- **Períodos de Evaluación** — Parciales del período (con porcentaje)
- **Grupos** — Grupos que pertenecen al período

---

### Períodos de Evaluación

Parciales o cortes de evaluación dentro de un período.

**Campos:**
- **Nombre** — Ej. "Primer Parcial", "Final"
- **Período** — Al que pertenece
- **Fecha inicio / Fecha fin**
- **Porcentaje** — Peso en la nota final (ej. 30, 40)

> La suma de porcentajes de los períodos de un período debe ser 100%.

---

## Cluster Administración

### Años

Años académicos del colegio.

**Campos:**
- **Nombre** — Ej. "2026" o "2025-2026"
- **Fecha inicio / Fecha fin**
- **Activo** — Solo un año activo a la vez (recomendado)

**Pestaña:** Períodos del año.

---

### Colegios

Instituciones o sedes registradas en el sistema.

**Campos:**
- **Nombre**, **Dirección**, **Teléfono**, **Email**, **Logo**

Las aulas pertenecen a un colegio.

---

## Cluster Configuración

### Aulas

Salones o espacios físicos.

**Campos:**
- **Nombre**, **Capacidad**, **Ubicación**
- **Colegio** — A qué sede pertenece

---

### Estados

Catálogo de estados usado en todo el sistema. Cada estado tiene un `tipo` que define a qué entidad aplica.

| Tipo | Estados típicos |
|------|----------------|
| `estudiante` | Activo, Inactivo, Suspendido |
| `profesor` | Activo, Inactivo |
| `inscripcion` | Pendiente, Activo, Aprobado, Retirado, Completado |
| `grupo` | Activo, Inactivo, Completado |
| `preinscripcion` | Pendiente, Aprobado, Rechazado |
| `usuario` | Activo, Inactivo, Suspendido |

> **No eliminar estados usados por registros existentes** — puede romper el sistema.

---

## Cluster Personal

### Personas

Base de datos de personas (estudiantes, profesores, usuarios).

**Campos:**
- **Nombre**, **Apellido**, **CI**, **Género**
- **Email**, **Teléfono**, **Dirección**
- **Fecha de nacimiento**

> Toda persona debe existir aquí antes de crear un Estudiante o Profesor.

**Importación masiva:** Botón **"Importar personas"** en la barra superior de la tabla. Soporta CSV con campos opcionales para crear Estudiante o Profesor automáticamente.

---

### Estudiantes

Alumnos formalmente registrados.

**Campos:**
- **Persona** — CI y nombre completo
- **Carrera**
- **Código** — Se genera automáticamente (ej. `EST-2026-0001`)
- **Año de ingreso**
- **Año de estudio** — 1, 2 ó 3
- **Colegio de origen** — Institución de procedencia
- **Estado**

**Pestañas:**
- **Inscripciones** — Grupos en los que está inscrito
- **Certificaciones** — Certificados emitidos

**Generar credenciales:** Botón **"Generar credenciales"** en el listado — crea usuarios con rol Estudiante para todos los que tengan email y no tengan cuenta, y descarga un CSV con las contraseñas.

---

### Profesores

Docentes del sistema.

**Campos:**
- **Persona**
- **Título profesional** — Ej. "Ing. de Sistemas"
- **Especialidad**
- **Estado**

**Pestaña:** Grupos asignados.

**Generar credenciales:** Mismo botón que en Estudiantes, descarga CSV con accesos.

---

## Cluster Gestión

### Preinscripciones

Solicitudes de ingreso antes de la inscripción formal.

**Campos:**
- **Solicitante** (Persona), **Carrera**
- **Año académico**, **Año de estudio** (1, 2 ó 3)
- **Fecha de solicitud**, **Estado**, **Observación**

**Flujo de aprobación:**

1. El estudiante envía solicitud desde `/estudiante` (estado: `Pendiente`)
2. El administrador/coordinador revisa en esta sección
3. Acción **"Aprobar"** en la fila o en la página de edición:
   - Cambia el estado a `Aprobado`
   - **Crea o actualiza automáticamente** el registro de Estudiante con los datos de la preinscripción
4. Si no cumple requisitos: acción **"Rechazar"**

> Al aprobar, si la persona ya era Estudiante, se actualizan su carrera y año de estudio. Si no era Estudiante, se crea el registro con código auto-generado.

---

### Inscripciones

Registro formal de un estudiante en un grupo específico.

**Campos:**
- **Estudiante**, **Grupo**
- **Fecha de inscripción**, **Estado**, **Observación**

**Pestaña Calificaciones:** Ver y crear notas directamente desde la inscripción.

**Validación:** No se puede inscribir al mismo estudiante dos veces en el mismo grupo. El sistema muestra notificación de error.

---

### Calificaciones

Notas de estudiantes por período de evaluación.

**Campos:**
- **Inscripción** — Muestra estudiante y curso
- **Período de evaluación** — Parcial al que corresponde
- **Valor** — Nota de 0 a 100
- **Observación**

**Validación:** No se puede registrar dos calificaciones para la misma inscripción en el mismo período. El sistema bloquea el duplicado.

---

### Certificaciones

Certificados emitidos a estudiantes.

**Campos:**
- **Estudiante**, **Curso**
- **Código** — Auto-generado (ej. `CERT-2026-0001`)
- **Fecha de emisión**
- **Archivo** — PDF o imagen subida al sistema

---

### Profesor Grupo

Asignaciones de docentes a grupos.

**Campos:**
- **Profesor**, **Grupo**
- **Rol** — Titular, Auxiliar, Suplente

> Normalmente se gestiona desde la pestaña **Profesores** en el módulo de Grupos.

---

## Gestión de Usuarios

Sección: **Roles y Permisos → Usuarios** (solo `super_admin`)

### Crear usuario

1. Roles y Permisos → Usuarios → Crear
2. Ingresar **nombre**, **email**, **contraseña**
3. Vincular **Persona** existente (obligatorio para paneles de Profesor/Estudiante)
4. Asignar **Estado** (Activo)
5. Guardar
6. Luego en la lista: editar y asignar **Rol** (Profesor, Estudiante, etc.)

### Asignación de roles

Los roles se asignan desde el formulario de edición del usuario. Un usuario puede tener múltiples roles, aunque lo típico es uno.

---

## Gestión de Roles

Sección: **Roles y Permisos → Roles**

### Roles recomendados por función

| Rol a crear | Permisos sugeridos |
|-------------|-------------------|
| `Coordinador` | CRUD en recursos académicos, lectura en Personal, sin acceso a Usuarios/Estados |
| `Secretario` | CRUD en Inscripciones y Preinscripciones, lectura en Estudiantes/Grupos |
| `Director` | Lectura en todo + aprobar preinscripciones |

### Crear rol Coordinador (ejemplo)

1. Roles y Permisos → Roles → Crear
2. Nombre: `Coordinador`
3. Guard: `web`
4. Marcar permisos del grupo Académico y Personal
5. Guardar

O por Tinker:

```bash
php artisan tinker

$role = Spatie\Permission\Models\Role::create(['name' => 'Coordinador', 'guard_name' => 'web']);

$role->syncPermissions([
    'view_any_carrera', 'create_carrera', 'update_carrera',
    'view_any_curso', 'create_curso', 'update_curso',
    'view_any_grupo', 'create_grupo', 'update_grupo',
    'view_any_periodo', 'create_periodo', 'update_periodo',
    'view_any_inscripcion::produccion', 'view_any_estudiante',
    'view_any_profesor',
]);
```

### Regenerar permisos tras agregar recursos

```bash
php artisan shield:generate --all
php artisan permission:cache-reset
```

---

## Flujos de trabajo

### Alta de estudiante desde cero

```
1. Personal → Personas → Crear
2. Personal → Estudiantes → Crear (vinculando Persona, asignar carrera)
3. Roles y Permisos → Usuarios → Crear (vincular misma Persona)
4. Asignar rol "Estudiante" al usuario
```

### Alta de estudiante por preinscripción

```
1. Estudiante envía solicitud desde /estudiante
2. Gestión → Preinscripciones → revisar solicitud
3. Clic en "Aprobar" → se crea el registro Estudiante automáticamente
4. Roles y Permisos → Usuarios → Crear (si no tiene cuenta)
```

### Alta de docente

```
1. Personal → Personas → Crear (o importar)
2. Personal → Profesores → Crear (vincular Persona)
3. Roles y Permisos → Usuarios → Crear → Rol "Profesor"
   O usar "Generar credenciales" en el listado de Profesores
```

### Apertura de año académico

```
1. Administración → Años → Crear (ej. "2027")
2. Académico → Períodos → Crear x2 (Semestre I y II)
3. Por cada Período → Períodos de Evaluación → Crear
   Parcial 1: 30% | Parcial 2: 30% | Final: 40%
4. Académico → Grupos → Crear (por cada curso activo)
5. Grupo → Editar → Profesores → Asignar docente titular
6. Grupo → Editar → Aulas → Asignar horarios
```

### Inscripción masiva

```
1. Gestión → Inscripciones → Crear (repetir por estudiante)
   O usar importador si está disponible
2. Verificar estado "Activo" en cada inscripción
```

### Generación de credenciales masiva

```
1. Personal → Estudiantes → "Generar credenciales"
   → Descarga CSV con email y contraseña temporal de todos los nuevos
2. Personal → Profesores → "Generar credenciales"
   → Ídem para docentes
3. Distribuir CSV a los usuarios
```

---

## Funcionalidades especiales

### Soft Deletes

Todo registro eliminado se conserva en BD. Para verlo:
- Activar filtro **"Con eliminados"** en la tabla
- Usar acción **Restaurar** para recuperarlo
- Usar **Forzar eliminación** para borrado permanente

### Búsqueda global

Icono de lupa en la barra superior — busca simultáneamente en Personas, Estudiantes, Profesores, Usuarios, Grupos y Cursos.

### Importar Personas

Botón en el listado de Personas. El CSV puede incluir columnas opcionales para crear automáticamente el perfil de Estudiante o Profesor al importar.

---

## Resolución de problemas

| Problema | Causa probable | Solución |
|----------|---------------|----------|
| Usuario no puede entrar a `/sistema` | No tiene rol `super_admin` | Asignar rol desde Tinker |
| "Inscripción duplicada" al crear | Ya existe esa combinación estudiante+grupo | Verificar en Inscripciones existentes |
| "Calificación duplicada" | Ya existe nota para esa inscripción+período | Editar la calificación existente |
| Estado "Aprobado" no encontrado | Falta estado en catálogo | Configuración → Estados → Crear estado Aprobado tipo preinscripcion |
| Credenciales CSV vacío | Todos ya tienen usuario | Normal — el sistema omite duplicados |
| Permisos no aplican tras cambio | Caché de permisos | `php artisan permission:cache-reset` |
