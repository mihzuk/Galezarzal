## Qué cambia

Closes #

## ¿Cambia el diseño original?

- [ ] No
- [ ] Sí. Entonces también hicimos esto:
  - [ ] Actualizamos los diagramas (`docs/diagramas/`)
  - [ ] Actualizamos los requerimientos (`docs/requerimientos/`)
  - [ ] Actualizamos los escenarios Gherkin (`features/`)
  - [ ] Actualizamos los scripts de `database/` (esquema en `01_esquema.sql`, datos en `02_` o `03_`) si cambia la base de datos
  - [ ] Issue o acta que explica el cambio: #

## Checklist

- [ ] Cumple los criterios de aceptación del Issue
- [ ] Lo probamos a mano (abajo explicamos cómo)
- [ ] No hay claves ni datos personales en el código
- [ ] Lo revisó alguien del grupo dueño del repo

## Cómo probarlo


Consultar la [guía de pruebas](../docs/pruebas.md).

### Escenarios Gherkin comprobados

Completar una fila por escenario y entorno de prueba.
No incluir contraseñas ni datos personales.

| Archivo y escenario | Cuenta o rol | Resultado esperado | Resultado obtenido | Estado | Evidencia |
|---|---|---|---|---|---|
| | | | | No ejecutado | |

Estados: Aprobado, Fallido, Bloqueado o No ejecutado.

### Navegadores y dispositivos (RNF-06)

Completar cuando el PR cambie la interfaz.

| Navegador | Dispositivo y resolución | Resultado | Evidencia |
|---|---|---|---|
| Chrome escritorio | | No ejecutado | |
| Chrome Android o móvil 390 px | | No ejecutado | |
| Firefox escritorio | | No ejecutado | |
| Edge escritorio | | No ejecutado | |
| Safari (formularios y Sprint Review) | | No ejecutado | |
| Opera (compatibilidad complementaria) | | No ejecutado | |

Si alguna comprobación no aplica, explicar el motivo.
Indicar si se utilizó un dispositivo real o emulado.
La emulación móvil en Chrome no equivale a probar Safari.

### Pruebas automáticas (CI)

- [ ] Verificación de sintaxis PHP.
- [ ] Pruebas unitarias PHPUnit.
- [ ] Pruebas de humo.

Enlace a la ejecución de GitHub Actions:

### Escenarios bloqueados

- Escenario:
- Motivo del bloqueo:
- Datos o condiciones que faltan:
- Acción acordada en refinamiento:

### Validación final

- [ ] Se comprobaron manualmente los escenarios afectados.
- [ ] Se registraron las evidencias de las pruebas.
- [ ] Se realizaron las pruebas de navegadores aplicables.
- [ ] Las pruebas automáticas disponibles fueron aprobadas.
- [ ] No quedan escenarios obligatorios fallidos o bloqueados.
