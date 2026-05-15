# Manual de Usuario — Sistema MTP

Sistema de gestión académica profesional para colegios técnicos. Tres paneles independientes según el rol del usuario.

**Documentación relacionada:**
- **USAGE.md** — Guía completa de instalación, configuración e inicialización
- **PERMISSIONS.md** — Roles, permisos y control de acceso
- **CLAUDE.md** — Instrucciones para Claude Code (desarrollo)

---

## Acceso Rápido

| Rol | URL | Requerimientos |
|-----|-----|---|
| **Administrador** | `/sistema` | Rol: `super_admin` |
| **Profesor** | `/profesor` | Rol: `Profesor` + Persona vinculada |
| **Estudiante** | `/estudiante` | Rol: `Estudiante` + Persona + Estudiante vinculados |

Las credenciales iniciales se crean con el seeder base:
```bash
php artisan db:seed --class=SistemaBaseSeeder
```

---

## Roles y Permisos

| Acción | Admin | Profesor | Estudiante |
|--------|:---:|:---:|:---:|
| Gestionar colegios, carreras, aulas | ✓ | — | — |
| Gestionar años, períodos, evaluaciones | ✓ | — | — |
| Gestionar planes curriculares y cursos | ✓ | — | — |
| Gestionar grupos y horarios | ✓ | — | — |
| Registrar estudiantes y profesores | ✓ | — | — |
| Gestionar preinscripciones e inscripciones | ✓ | — | — |
| Ver mis grupos asignados | ✓ | ✓ | — |
| Registrar y editar mis calificaciones | ✓ | ✓ | — |
| Ver mis inscripciones | ✓ | — | ✓ |
| Ver mis calificaciones | ✓ | ✓ | ✓ |
| Ver mis certificaciones | ✓ | — | ✓ |
| Gestionar usuarios y roles | ✓ | — | — |

**➜ Documentación completa de permisos:** Ver `PERMISSIONS.md`

---

## Panel Administrador (`/sistema`)

Acceso completo. Organizado en cinco clusters (agrupaciones) en la barra superior.

### Cluster Académico

#### Carreras
Programas académicos ofrecidos por el colegio.
- **Campos:** Nombre, descripción, duración en años.
- **Acciones:** Crear, editar, eliminar (soft delete), restaurar.

#### Cursos
Materias o asignaturas que componen las carreras.
- **Campos:** Nombre, descripción, créditos, carrera a la que pertenece.
- Buscar por nombre. Filtrar por carrera.

#### Plan Curricular
Define qué cursos corresponden a cada carrera en cada año académico.
- **Campos:** Nombre del plan, carrera, año, si está vigente.
- Un plan curricular puede tener múltiples entradas de `Curso Plan` (ver pestaña de relaciones en la vista de edición).

#### Curso Plan
Vincula un curso específico a un plan curricular, indicando semestre y si es obligatorio.
- **Campos:** Plan curricular, curso, semestre, obligatorio (sí/no).

#### Grupos
Secciones en las que se divide un curso para un período dado.
- **Campos:** Nombre del grupo, curso, año, período, cupo máximo, estado.
- En la pestaña **Profesores** se asignan los profesores al grupo.
- En la pestaña **Aulas** se asignan las aulas y horarios al grupo.

#### Grupo Aula
Horario específico de un grupo en un aula.
- **Campos:** Grupo, aula, día de la semana, hora inicio, hora fin.

#### Períodos
Semestres o trimestres dentro de un año académico.
- **Campos:** Nombre, año, fecha inicio, fecha fin, activo.
- En la pestaña **Períodos de Evaluación** se definen los parciales del período.
- En la pestaña **Grupos** se ven los grupos activos en ese período.

#### Períodos de Evaluación
Parciales o cortes de evaluación dentro de un período.
- **Campos:** Nombre (ej. "Primer Parcial"), período, fecha inicio, fecha fin, porcentaje.
- Los profesores usarán estos períodos al registrar calificaciones.

#### Plan Curricular
Ver arriba.

---
    
### Cluster Administración

#### Años
Años académicos (ej. "2025", "2025-2026").
- **Campos:** Nombre, fecha inicio, fecha fin, activo.
- En la pestaña **Períodos** se ven los semestres/trimestres de ese año.

#### Colegios
Instituciones educativas registradas en el sistema.
- **Campos:** Nombre, dirección, teléfono, email, logo.
- Las aulas pertenecen a un colegio.

---

### Cluster Configuración

#### Aulas
Salones o espacios físicos del colegio.
- **Campos:** Nombre, capacidad, ubicación, colegio al que pertenece.

#### Estados
Catálogo de estados usados en todo el sistema (inscripciones, estudiantes, grupos).
- **Campos:** Nombre, tipo (ej. `inscripcion`, `estudiante`), color, ícono.
- Ejemplos de estados: `Activo`, `Inactivo`, `Pendiente`, `Aprobado`, `Rechazado`.

---

### Cluster Personal

#### Personas
Datos personales base para estudiantes, profesores y usuarios.
- **Campos:** Nombre, apellido, CI, fecha de nacimiento, género, teléfono, email, dirección.
- Toda persona debe existir aquí antes de crear un estudiante o profesor.

#### Estudiantes
Alumnos matriculados en el sistema.
- **Campos:** Persona, carrera, código de estudiante, año de ingreso, estado.
- En la pestaña **Inscripciones** se ven todos los grupos en que está inscrito.
- En la pestaña **Certificaciones** se ven sus certificados emitidos.

#### Profesores
Docentes del sistema.
- **Campos:** Persona, título profesional, especialidad, estado.
- En la pestaña **Grupos** se ven los grupos a los que está asignado.

---

### Cluster Gestión

#### Preinscripciones
Solicitudes de ingreso antes de la inscripción formal.
- **Campos:** Persona solicitante, carrera, año, fecha de solicitud, estado, observación.
- Flujo típico: el estado pasa de `Pendiente` → `Aprobado` → se crea la inscripción.

#### Inscripciones
Registro formal de un estudiante en un grupo.
- **Campos:** Estudiante, grupo, fecha de inscripción, estado, observación.
- En la pestaña **Calificaciones** se ven todas las notas de esa inscripción.

#### Calificaciones
Notas de estudiantes por período de evaluación.
- **Campos:** Inscripción (estudiante + grupo), período de evaluación, valor (0–100), observación.
- Puede gestionarse aquí por el administrador o desde el panel del profesor.

#### Profesor Grupo
Asignación de profesores a grupos.
- **Campos:** Profesor, grupo, rol (ej. `titular`, `auxiliar`).
- Normalmente se gestiona desde la pestaña **Profesores** en el módulo de Grupos.

---

## Panel Profesor (`/profesor`)

El profesor accede solo a la información de sus grupos. No puede ver datos de otros profesores ni de grupos donde no está asignado.

**Requisito:** El usuario debe tener un `Persona` vinculado, y esa `Persona` debe tener un registro de `Profesor` asociado.

### Mis Grupos

Muestra todos los grupos donde el profesor está asignado.

**Columnas:**
- Curso
- Nombre del grupo
- Año académico
- Período
- Cupo máximo
- Estado del grupo
- Rol del profesor en el grupo (titular, auxiliar, etc.)

Esta vista es solo lectura. El administrador gestiona las asignaciones.

### Calificaciones

Permite al profesor registrar y editar notas de los estudiantes inscritos en sus grupos.

**Para registrar una calificación:**
1. Ir a **Calificaciones → Nueva calificación**.
2. Seleccionar el **estudiante** (la lista solo muestra inscritos en los grupos del profesor).
3. Seleccionar el **período de evaluación** (parcial, final, etc.).
4. Ingresar el **valor** (0 a 100).
5. Agregar **observación** si es necesario.
6. Guardar.

**Tabla de calificaciones:** muestra nombre del estudiante, apellido, curso, período y nota. Solo ve las calificaciones de sus propios grupos.

---

## Panel Estudiante (`/estudiante`)

El estudiante accede solo a su propia información. No puede modificar nada.

**Requisito:** El usuario debe tener un `Persona` vinculado, y esa `Persona` debe tener un registro de `Estudiante` asociado.

### Mis Inscripciones

Lista de todos los grupos en los que el estudiante está o estuvo inscrito.

**Columnas:** Curso, grupo, año, período, fecha de inscripción, estado.

### Mis Calificaciones

Lista de todas las notas del estudiante en todos sus cursos.

**Columnas:** Curso, grupo, período de evaluación, nota.

Solo las calificaciones ya registradas por el profesor aparecen aquí. Si no hay nota aún, la fila no aparece.

### Mis Certificaciones

Lista de certificados emitidos para el estudiante.

**Columnas:** Curso, código del certificado, fecha de emisión, enlace al documento (si aplica).

---

## Flujo de trabajo típico

### Alta de un nuevo estudiante

1. **Administrador → Personas**: crear la persona con sus datos personales.
2. **Administrador → Estudiantes**: crear el estudiante vinculando la persona, asignar carrera y código.
3. **Administrador → Usuarios** *(gestión de acceso)*: crear usuario de sistema con el mismo `persona_id` y asignarle el rol `Estudiante` desde **Roles y Permisos**.

### Alta de un nuevo profesor

1. **Administrador → Personas**: crear la persona.
2. **Administrador → Profesores**: crear el profesor vinculando la persona, título y especialidad.
3. **Administrador → Usuarios**: crear usuario y asignarle el rol `Profesor` desde **Roles y Permisos**.

### Apertura de un año académico nuevo

1. **Administración → Años**: crear el año (ej. "2026").
2. **Académico → Períodos**: crear los semestres/trimestres del año.
3. **Académico → Períodos de Evaluación**: crear los parciales de cada período con su porcentaje.
4. **Académico → Grupos**: crear los grupos para cada curso, asignando año y período.
5. **Académico → Grupo Aula**: asignar aulas y horarios a cada grupo.
6. **Gestión → Profesor Grupo** (o desde la pestaña del grupo): asignar profesores.

### Inscripción de un estudiante

1. Opcional: **Gestión → Preinscripciones**: registrar solicitud y aprobarla.
2. **Gestión → Inscripciones**: crear inscripción vinculando estudiante y grupo.

### Registro de notas (profesor)

1. El profesor accede a `/profesor`.
2. Verifica sus grupos en **Mis Grupos**.
3. Va a **Calificaciones → Nueva calificación**.
4. Selecciona estudiante, período de evaluación, ingresa nota.

### Consulta de notas (estudiante)

1. El estudiante accede a `/estudiante`.
2. Revisa **Mis Calificaciones**.

---

## Configuración Inicial

Antes de operar, el administrador debe ejecutar:

```bash
php artisan db:seed --class=SistemaBaseSeeder
```

Esto crea automáticamente:
- ✅ Roles básicos (super_admin, Profesor, Estudiante)
- ✅ 1 Colegio + 2 Aulas
- ✅ 2 Carreras técnicas + 4 Cursos
- ✅ 1 Año académico + 2 Períodos
- ✅ 3 Períodos de Evaluación (30%, 30%, 40%)
- ✅ Estados básicos por tipo
- ✅ 3 Usuarios de ejemplo
- ✅ 1 Grupo de ejemplo
- ✅ 1 Inscripción + 2 Calificaciones

**Credenciales iniciales:**

| Usuario | Email | Contraseña | Panel |
|---------|-------|-----------|-------|
| Admin | admin@mtp.edu.bo | password | `/sistema` |
| Profesor | juan.mamani@mtp.edu.bo | password | `/profesor` |
| Estudiante | maria.quispe@mtp.edu.bo | password | `/estudiante` |

> **Nota:** Cambiar estas contraseñas inmediatamente en producción.

**Para cargar datos manuales:**

Seguir el orden recomendado en `USAGE.md` sección "Configuración Inicial"

---

## Gestión de Usuarios

Los usuarios son gestionados desde `/sistema → Roles y Permisos → Usuarios` (requiere rol `super_admin`).

**Crear usuario:**
1. Roles y Permisos → Usuarios → Crear
2. Ingresar email y contraseña
3. **Importante:** Vincular con Persona existente
4. Asignar rol (Profesor, Estudiante, etc.)
5. Guardar

**Cambiar rol de usuario:**
1. Roles y Permisos → Usuarios → [Editar]
2. Cambiar rol asignado
3. Guardar

**➜ Guía completa:** Ver `USAGE.md` sección "Gestión de Usuarios y Roles"

---

## Funcionalidades Principales

### Soft Deletes (Eliminación Suave)

Todos los registros usan eliminación suave. Al eliminar un registro:
- ✓ Desaparece de la lista principal
- ✓ Sigue existiendo en la base de datos
- ✓ Se puede restaurar usando el filtro "Con eliminados" + acción "Restaurar"
- ✓ Se puede eliminar permanentemente con "Forzar eliminación"

### Búsqueda y Filtrado

Todas las tablas incluyen:
- **Búsqueda:** En campos principales (nombre, CI, email, etc.)
- **Filtros:** Por estado, carrera, período, año, etc.
- **Ordenamiento:** Por cualquier columna
- **Paginación:** Configurable de 5 a 50 registros

### Relaciones

Las principales relaciones del sistema:

```
Colegio
  ├─ Aulas
  └─ Personas

Persona
  ├─ Estudiante
  ├─ Profesor
  └─ Usuarios

Carrera
  ├─ Cursos
  ├─ Estudiantes
  └─ Plan Curricular

Año Académico
  ├─ Períodos
  └─ Grupos

Período
  ├─ Períodos de Evaluación
  ├─ Grupos
  └─ Calificaciones

Curso
  ├─ Plan Curricular (via Curso Plan)
  └─ Grupos

Grupo
  ├─ Grupo Aula (horarios)
  ├─ Profesor Grupo (docentes)
  ├─ Inscripciones
  └─ Calificaciones

Estudiante
  ├─ Inscripciones
  ├─ Calificaciones
  ├─ Certificaciones
  └─ Preinscripciones

Profesor
  ├─ Profesor Grupo (grupos asignados)
  └─ Calificaciones (registradas)
```

---

## Flujos de Trabajo

### Flujo 1: Preparar Año Académico

```
1. Administración → Años → Crear (ej. 2026)
2. Académico → Períodos → Crear x2 (Semestres)
3. Períodos → [Editar] → Períodos de Evaluación → Crear x3
   (Parcial 1: 30%, Parcial 2: 30%, Final: 40%)
4. Académico → Grupos → Crear
5. Grupos → [Editar] → Aulas → Agregar horarios
6. Grupos → [Editar] → Profesores → Asignar docentes
```

### Flujo 2: Inscribir Estudiante

```
1. Personal → Personas → Crear
2. Personal → Estudiantes → Crear (vinculando Persona)
3. Gestión → Inscripciones → Crear (Estudiante + Grupo)
4. Roles y Permisos → Usuarios → Crear (acceso al sistema)
```

### Flujo 3: Calificaciones

**Como administrador:**
- Gestión → Inscripciones → [Editar] → Calificaciones

**Como profesor:**
- `/profesor` → Calificaciones → Nueva calificación

**Como estudiante:**
- `/estudiante` → Mis Calificaciones (solo lectura)

---

## Documentación Completa

Para más detalles, consultar:

| Documento | Contenido |
|-----------|-----------|
| **USAGE.md** | Instalación, configuración, flujos operativos |
| **PERMISSIONS.md** | Roles, permisos, control de acceso |
| **CLAUDE.md** | Instrucciones para desarrollo con Claude Code |
| **README.md** | Información general del proyecto |
