# Sprint 3: cómo organizamos las ramas

El Sprint 3 (del 2 al 15 de diciembre) es el último y lo trabajan tres personas en paralelo: Juan (DevOps), Cristian (despliegue) y Divis (interfaz). Esta guía existe para que casi nunca tengamos conflictos de fusión. El reparto de tarjetas por carril está en el comentario de la épica #5.

## Reglas generales

1. **Una rama por paquete de tarjetas**, no por tarjeta, cuando las tarjetas tocan los mismos archivos. El PR dice `Closes #51, #53, #56`.
2. **Nombre de la rama:** `feature/`, `fix/` o `docs/`, el número de la tarjeta principal y una descripción corta. Ejemplo: `feature/51-menu-y-pie`.
3. **Siempre sale de `main` actualizado.** Antes de crearla: `git checkout main` y `git pull`.
4. **Ramas cortas:** una rama vive uno o dos días. Si un paquete se alarga, se parte en dos PR.
5. **Cada mañana y antes de abrir el PR**, traer lo nuevo de `main` a la rama: `git merge origin/main`. Si hay conflicto, se resuelve en tu rama, conservando lo de los dos lados, y se corren las pruebas.
6. **Una sola rama abierta por persona sobre los mismos archivos.** Si vas a tocar `verLocal.php` en un paquete, no abras otra rama que también lo toque hasta que la primera esté fusionada. No se apilan ramas sobre ramas.
7. **El PR se abre en borrador** apenas hay algo que mostrar, y se marca listo cuando cumple la plantilla. Los Code Owners revisan en menos de 24 horas.
8. **Si un archivo es de otra persona** (tabla de abajo), no lo edites: pídele el cambio en el Issue o en el PR de esa persona.
9. **El 13 de diciembre se congela el código.** Desde ese día solo entran correcciones.

## Quién es dueño de cada archivo

| Archivos | Dueño | Tarjetas | Para los demás |
|---|---|---|---|
| `Dockerfile`, `docker-compose.yml`, `.github/workflows/`, `.github/dependabot.yml`, `tests/`, `scripts/pruebas-humo.sh`, `docs/pruebas.md` | Juan | #28, #30, #29, #73 | Cristian no edita `docker-compose.yml`. Para producción crea `docker-compose.prod.yml` aparte. |
| `database/03_datos_demo.sql` | Juan | #67 | Si necesitas datos de ejemplo, pídelos en el Issue de #67. |
| `salud.php`, `docker-compose.prod.yml`, `scripts/respaldo.sh`, `scripts/restaurar.sh`, `docs/despliegue.md`, `logs/` | Cristian | #24, #22, #25, #27, #26 | Archivos nuevos: no chocan con nadie si no los tocan otros. |
| `includes/config.php`, `includes/aut_visualizar_error.php` | Cristian | #20 | Nadie más toca estos archivos en el Sprint 3. |
| `includes/header.php`, `includes/footer.php` | Divis | #51, #53, #55, #56, #65 | Nadie más los edita. Si Cristian necesita un enlace en el menú, lo pide en el Issue. |
| `assets/css/style.css` | Divis | #66, #69, #65, #60, #59 | Cristian no edita `style.css`: sus estilos nuevos van en `assets/css/inicio.css`, enlazado solo desde `index.php`. |
| `local/verLocal.php`, `local/buscarProducto.php`, `catalogo/catalogo.php`, `favoritos/consultarFavoritos.php` | Divis | #52, #54, #60, #59, #61, #62 | Juan solo los lee para las pruebas del #28; no los edita. |
| `local/mapa.php`, `assets/css/mapa.css`, `docs/ux/guia-de-estilo.md` | Divis | #71, #66 | Archivos nuevos. |
| `index.php` | Cristian | #57, #58 | Divis no edita `index.php`: el #66 se limita a lo que está fuera de él. |
| `usuario/ingresarCuenta.php` | Divis | #66 | Juan no lo edita al escribir las pruebas del #28; solo lo lee. |
| `database/01_esquema.sql`, `docs/diagramas/` | Divis | #59 | Los archivos reales de la base de datos son `01_esquema.sql`, `02_datos_referencia.sql` y `03_datos_demo.sql`; algunas tarjetas aún mencionan `galezarzalBD.sql`. |
| `README.md` | Juan, hasta el final | #73 | Cristian añade la dirección de la demo el 14 de diciembre, con un PR pequeño, después de que se fusione el #73. |
| `features/` | Cada quien su archivo | todas | Un `.feature` por paquete (`features/<tema>.feature`): así nunca chocan. |

## Archivos que tocan todos

Estos son los que más conflictos dan y la regla es esta:

- **`docs/requerimientos/funcionales.md` y `no-funcionales.md`:** cada PR cambia solo la fila de su requerimiento, sin dar formato nuevo a la tabla. Antes de abrir el PR, trae `main` y resuelve conservando las filas de los dos lados.
- **`docs/actas/` y `docs/scrum.md`:** los edita el Scrum Master (Cristian) o el PO.
- **#64 (textos de botones y mensajes):** toca casi todas las páginas. Se hace **en un solo PR, después** de que se fusionen los paquetes de interfaz de Divis y antes del congelamiento (entre el 10 y el 12 de diciembre).

## Orden recomendado

**2 al 8 de diciembre**
- Juan: #28 y #30 (CI), después #73. Con el CI corriendo, se activa el check `pruebas` como obligatorio en `proteger-main`.
- Cristian: #24 y #22 (publicar con HTTPS), #25 y #20.
- Divis, en este orden y uno a la vez: (A) menú y pie (#51, #53, #55, #56), (B) letra y estilos globales (#66, #69, #65).

**9 al 13 de diciembre**
- Divis, en este orden: (C) tarjeta de producto (#52, #54, #60, #68), (D) tarjeta y página del local y del producto (#59, #61, #62), (E) mapa (#71).
- Cristian: #27 y #26; cuando el paquete B de Divis esté fusionado, #57, #58 y #64 (el #64 al final).
- Juan: #67 (datos de demostración) lo antes posible, porque Divis necesita datos presentables en sus tarjetas; después #29.

**14 y 15 de diciembre:** Sprint Review final, Retrospectiva, actas, release `v2.0` y README con la dirección de la demo.

## Si aparece un conflicto de todas formas

1. No lo resuelvas a ciegas: abre los dos lados y conserva el trabajo de ambos.
2. Corre las pruebas (`bash scripts/pruebas-humo.sh`, cuando el #28 esté fusionado) y revisa a mano la pantalla afectada.
3. Si no sabes cuál versión es la buena, pregúntale a quien escribió la otra, en el PR.
4. Avisa en la Daily el impedimento.
