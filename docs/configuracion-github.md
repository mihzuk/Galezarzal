# Configuración de GitHub

Lista de lo que hay que dejar listo en el repositorio. Marcamos cada punto cuando esté hecho.

## Etiquetas

```bash
bash scripts/crear-labels.sh mihzuk/Galezarzal
```

- [x] Etiquetas creadas (`epic`, `user-story`, `tech-story`, `RF`, `RNF`, `bug`, `acta`, `cambio-de-diseño`, `requirement-request` y las de prioridad).

## Tag de la línea base

- [x] Tag `v1.0-baseline` creado desde Releases sobre `main`.

## Protección de `main`

En Settings, Rules, Rulesets, nueva regla para la rama `main`:

Ruleset `proteger-main`, activo:

- [x] Exigir Pull Request antes de fusionar, con al menos una aprobación.
- [x] Exigir revisión de los Code Owners, para que solo aprueben los que están en `.github/CODEOWNERS`.
- [x] Bloquear los force push y el borrado de la rama.

## Project (tablero Kanban)

Proyecto "Galezarzal - Tablero Scrum", público.

- [x] Columnas del campo Status: Backlog, Sprint Backlog, In Progress, In Review y Done.
- [x] Campos: Sprint (Iteration de 2 semanas que empieza los miércoles, como lo confirmó el profe; las fechas están en `docs/scrum.md`), Story Points (número), Prioridad y Tipo (selección única).
- [x] Workflows: item agregado va a Backlog; item cerrado va a Done; pull request fusionado va a Done.
- [x] Agregar automáticamente al Project los Issues nuevos del repo.
- [x] Vistas: Board para el Kanban, Table para el Product Backlog y Roadmap para los sprints.

## Colaboradores

El repositorio es de una cuenta personal, así que todos los colaboradores entran con permiso de escritura. Solo aprueban los Code Owners.

- [x] Invitaciones enviadas a Galezarzal (Johan-v-p, Josdaver3000, lizarazo2005) y a Agora (divis-smith, Juacoelseco, montanovalentina-cyber, cristianfelipearango-cmyk).
- [x] Los mismos siete con rol Write en el Project.
- [x] 2026-11-17: se quitó a montanovalentina-cyber del repositorio y del Project porque dejó el equipo. Quedan seis colaboradores (ver "Cambios en el equipo" en `docs/scrum.md`).
- [x] El profe ve el repositorio y el Project porque son públicos.

## Primer sprint

- [ ] Sprint Planning hecho y su acta subida a `docs/actas/`.
- [ ] Épicas e historias creadas como Issues con las plantillas.

## Mantenimiento automático y versiones (Issue #73)

### Dependabot

La configuración de `.github/dependabot.yml` establece una
revisión semanal de las siguientes dependencias:

| Ecosistema | Dependencias |
|---|---|
| docker | Imágenes del Dockerfile |
| docker-compose | Imagen de MySQL |
| github-actions | Acciones de CI y despliegue |
| composer | PHPUnit y dependencias PHP |

Se permiten hasta tres PR abiertos por ecosistema.

Los PR de Dependabot deben superar el check `pruebas`
y recibir la aprobación de un Code Owner antes de fusionarse.
No se configura la fusión automática.

### Insignias del README

- CI: estado de `ci.yml` en main.
- Despliegue: estado de `despliegue.yml` en main.
- Release: última versión publicada.

### Publicación de la release v2.0

Al finalizar el Sprint 3:

1. Verificar que las historias correspondientes estén integradas.
2. Comprobar que la CI y el despliegue funcionen correctamente.
3. Revisar las etiquetas de los PR fusionados.
4. Entrar en Releases y seleccionar Draft a new release.
5. Crear el tag v2.0 sobre main.
6. Seleccionar v1.0-baseline como referencia anterior
   si se desean incluir todos los cambios desde la línea base.
7. Generar las notas automáticamente.
8. Revisar las categorías y publicar la versión.

El archivo `.github/release.yml` agrupa los PR según
las etiquetas user-story, tech-story y bug.
Los PR sin estas etiquetas aparecen en Otros cambios.

No se modifica ni elimina el tag v1.0-baseline.

### Estado de implementación

- [x] Configuración de Dependabot preparada.
- [x] Configuración de notas de release preparada.
- [x] Insignias incorporadas al README.
- [ ] Configuración integrada en main.
- [ ] Ejecuciones de Dependabot verificadas.
- [ ] CI obligatoria configurada y comprobada.
- [ ] Insignias de CI y despliegue verificadas.
- [ ] Release v2.0 publicada al cierre del Sprint 3.
