# Manual del Docente — Módulo Tecnológico Cochabamba

Panel de acceso: **`/profesor`**

---

## Requisitos de acceso

Para ingresar al panel de docentes necesitas:

1. **Cuenta de usuario** con rol `Profesor`
2. **Persona vinculada** a tu cuenta (el administrador la configura)
3. **Registro de Profesor** asociado a esa Persona

Si alguno de estos falta, contacta al administrador del sistema.

---

## Primer ingreso

1. Acceder a `http://[servidor]/` y clic en **Docentes**
   O directamente a `http://[servidor]/profesor`
2. Ingresar email y contraseña
3. Si olvidaste tu contraseña, contacta al administrador para que la restablezca

> Las contraseñas iniciales son entregadas por el administrador en formato CSV. Se recomienda cambiarla en el primer ingreso.

---

## Estructura del panel

El panel del docente tiene dos secciones principales en la barra lateral:

```
Mis Grupos          │ Grupos donde estás asignado (lectura)
Calificaciones      │ Notas de tus estudiantes (crear / editar)
```

---

## Mis Grupos

Lista de todos los grupos a los que estás asignado como docente.

### Columnas visibles

| Columna | Descripción |
|---------|-------------|
| Curso | Materia que dictas |
| Nombre del grupo | Identificador del grupo (ej. "Grupo A") |
| Año académico | Año al que pertenece |
| Período | Semestre o trimestre |
| Cupo máximo | Número máximo de estudiantes |
| Estado | Activo, Inactivo, Completado |
| Tu rol | Titular, Auxiliar, Suplente |

### Notas importantes

- Esta vista es **solo lectura** — los grupos los asigna el administrador
- Solo ves los grupos donde **tú** estás asignado
- Si falta un grupo que deberías tener, contacta al administrador

---

## Calificaciones

Sección para registrar y editar las notas de tus estudiantes.

### Ver calificaciones existentes

La tabla muestra todas las calificaciones que has registrado. Columnas:

| Columna | Descripción |
|---------|-------------|
| Estudiante | Nombre completo |
| Curso | Materia evaluada |
| Período de evaluación | Parcial al que corresponde (ej. "Primer Parcial") |
| Nota | Valor de 0 a 100 |
| Observación | Nota adicional si la hay |

Solo ves calificaciones de los grupos donde estás asignado.

---

### Registrar una calificación nueva

1. Calificaciones → **Nueva calificación** (botón superior derecho)
2. Completar el formulario:

   **Inscripción (Estudiante):**
   Seleccionar de la lista. El formato muestra: `Nombre Apellido — Curso`. Solo aparecen estudiantes inscritos en tus grupos.

   **Período de evaluación:**
   Seleccionar el parcial correspondiente (Primer Parcial, Segundo Parcial, Final, etc.).

   **Nota:**
   Ingresar valor entre 0 y 100. Acepta decimales (ej. 85.50).

   **Observación** *(opcional)*:
   Comentario libre sobre el desempeño.

3. Clic en **Guardar**

> **Importante:** No puedes registrar dos calificaciones para el mismo estudiante en el mismo período. El sistema bloqueará el duplicado con un mensaje de error.

---

### Editar una calificación

1. En la tabla de Calificaciones, buscar la nota a corregir
2. Clic en el ícono de edición (lápiz) en la fila
3. Modificar el valor o la observación
4. Guardar

---

### Eliminar una calificación

1. En la tabla, clic en el ícono de edición
2. En la página de edición, clic en el botón **Eliminar** (parte inferior o acciones de cabecera)
3. Confirmar

> Los registros eliminados se conservan en el sistema (soft delete). Si fue un error, contacta al administrador para restaurarla.

---

## Flujo de trabajo típico por período

### Al inicio del período

1. Verificar en **Mis Grupos** que tienes los grupos correctos asignados
2. Si falta algún grupo, notificar al administrador

### Durante el período

1. Ir a **Calificaciones → Nueva calificación**
2. Para cada estudiante y cada parcial, registrar la nota
3. Verificar que el **Período de evaluación** seleccionado sea el correcto (ej. "Primer Parcial")

### Al cierre del período

1. Revisar que todos los estudiantes tengan nota en todos los períodos de evaluación
2. Reportar al administrador cualquier inconsistencia

---

## Preguntas frecuentes

**¿Por qué no aparece un estudiante en la lista al crear calificación?**
El estudiante no está inscrito en ninguno de tus grupos, o su inscripción está inactiva. Contactar al administrador.

**¿Por qué aparece "Calificación duplicada"?**
Ya existe una nota para ese estudiante en ese parcial. Busca la calificación existente y edítala en lugar de crear una nueva.

**¿Puedo ver las calificaciones de mis colegas?**
No. El sistema filtra automáticamente para que solo veas los datos de tus propios grupos.

**¿Cómo sé el peso de cada parcial?**
Los porcentajes son definidos por el administrador en los Períodos de Evaluación. Consultar con coordinación si tienes dudas.

**No puedo ingresar al panel, aparece error de acceso.**
Tu cuenta puede tener el email o contraseña incorrectos, o no tener el rol `Profesor` asignado. Contactar al administrador.

---

## Soporte

Para problemas de acceso, errores en calificaciones o asignaciones incorrectas de grupos, contactar al administrador del sistema en `/sistema`.
