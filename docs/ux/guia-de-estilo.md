# Guía de estilo de Galezarzal

Identidad visual y sistema de diseño del sitio (#66). Todo lo que se ve está en `assets/css/style.css` (y en `assets/css/inicio.css` lo propio del inicio). **No se escriben estilos en el HTML** (`style="..."`): si hace falta algo nuevo, se crea una clase aquí y se documenta en esta guía.

Los textos (verbos, mayúsculas, tuteo) siguen [`guia-de-textos.md`](guia-de-textos.md).

![Encabezado con el logo y la franja de toldo](capturas/encabezado-y-toldo.png)

## Logo

El logo es un **toldo a rayas rojo y crema** (como los de los locales de la Galería) con un **gancho de ropa** debajo, y el nombre con «Gale» en blanco y «Zarzal» en rojo.

| Archivo | Uso |
|---|---|
| `assets/img/logo-simbolo.svg` | Símbolo del encabezado, sobre fondo oscuro. Va junto al nombre, por eso lleva `alt=""` |
| `assets/img/favicon.svg` y `favicon.ico` | Ícono de la pestaña del navegador (símbolo sobre un cuadro oscuro redondeado; el `.ico` trae 16, 32 y 48 px) |
| `assets/img/compartir.png` | Vista previa al compartir el enlace (1200 × 630). Lista para las etiquetas del #63 |

El nombre del sitio sigue saliendo de la configuración (`nombreSitioLogoHtml()`): si el administrador lo cambia, la última palabra va en rojo.

## Colores

La paleta no cambió. Se usan siempre las variables, nunca el código del color.

| Variable | Color | Para qué |
|---|---|---|
| `--oscuro` | `#1A1A2E` | Encabezado, cabeceras (hero), barra del celular, pie |
| `--rojo` | `#E94560` | Fondo de botones principales, insignias activas, franjas del toldo; texto **solo** sobre fondo oscuro y en tamaño grande |
| `--rojo-texto` | `#C8304B` | Texto rojo sobre fondo claro: precios, enlaces, botones de contorno (4,9:1 sobre crema, #65) |
| `--crema` | `#F1FAEE` | Fondo de las páginas y franjas del toldo |
| `--blanco` | `#FFFFFF` | Tarjetas, formularios |
| `--gris-texto` | `#6B6A64` | Texto secundario sobre fondo claro (4,5:1 o más, #65) |
| `--gris` / `--gris-l` | `#888780` / `#E8E8E8` | Bordes y fondos; `--gris-l` es la silueta de las fotos mientras cargan |
| `--whatsapp` | `#0E7C3A` | Botones de WhatsApp. Es el verde de WhatsApp oscurecido para que el texto blanco tenga 5,3:1 (el `#25D366` original tenía 2:1) |

## Letra

- **Títulos** (`h1`, `h2`, `h3`, logo y `.seccion-titulo`): **Poppins** 600 y 700, de Google Fonts con `display=swap` (mientras carga se ve la letra del sistema y no hay texto invisible). Variable: `--fuente-titulos`.
- **Cuerpo:** la letra del sistema (`Segoe UI`, Arial…), como antes.
- **Tamaños:** se mantienen los actuales. La escala definitiva de tamaños es del #69 y se documentará aquí cuando se haga.

## Íconos

Íconos SVG de **Lucide** (licencia ISC) en lugar de emojis, que se veían distintos en cada celular. Se usan con la función `icono()` de `includes/iconos.php`, que ya está disponible en todas las páginas que cargan el encabezado:

```php
<?= icono('map-pin') ?>                       // decorativo: lleva aria-hidden
<?= icono('search', 'estado-vacio-icono') ?>  // con una clase extra
<?= icono('bell', '', 'Notificaciones') ?>    // con significado propio: se anuncia
```

- El ícono toma el **color y el tamaño del texto** (`currentColor`, 1,15 em).
- Si hay texto al lado, el ícono es decorativo. Si el botón solo tiene el ícono, el botón lleva `aria-label`.
- Hay 18 íconos: `bell`, `search`, `map-pin`, `clock`, `message-circle`, `heart`, `store`, `shirt`, `house`, `circle-help`, `package`, `x`, `handbag`, `baby`, `glasses`, `sport-shoe`, `dumbbell` y `shopping-bag`. Para agregar otro se copian los trazos de su archivo en [lucide.dev](https://lucide.dev) al arreglo de `icono()`.

![Categorías del inicio con íconos](capturas/categorias-iconos.png)

## Motivo del toldo

Las **franjas rojo y crema** de los toldos de la Galería. Se usan con moderación:

- Borde inferior del encabezado (6 px) y borde superior de la tarjeta de inicio de sesión.
- `.separador-toldo`: separador de secciones (`<hr class="separador-toldo">`).
- `.fondo-toldo`: fondo de la imagen de los locales (para el #59).

La variable `--toldo` tiene el degradado, por si hace falta en otro lugar.

## Botones

![Botones de WhatsApp, favorito guardado y contorno](capturas/botones.png)

| Clase | Para qué |
|---|---|
| `.btn-primary` | Acción principal de la pantalla (una por zona) |
| `.btn-outline` | Acción secundaria |
| `.btn-whatsapp` | Se suma a `.btn-primary` para escribir o pedir por WhatsApp |
| `.btn-gris` | Acciones de poco peso, como «Quitar» |
| `.btn-peligro` | Borrar algo |
| `.btn-sm`, `.btn-xs` | Tamaños más pequeños |
| `.btn-favorito` | Se suma al botón de favoritos: el corazón se llena cuando está guardado (`aria-pressed="true"`) |

Los botones con ícono ponen el ícono antes del texto; el espacio entre los dos ya está en la clase.

## Tarjetas

![Tarjetas de producto](capturas/tarjetas-producto.png)

- `.card`: tarjeta base. Con `.card-producto` el título va un poco más pequeño.
- `.card-foto`: envuelve la foto. Es gris mientras la foto carga (silueta) y recorta el acercamiento. Alturas: normal 140 px, `.card-foto-sm` 120 px y `.card-foto-lg` 180 px.
- `.precio` (y `.precio-grande` en el detalle), `.texto-pequeno` para tallas, local o ubicación, y `.con-icono` para alinear un ícono con su texto.

## Insignias

`.card-badge` con su color: `.badge-mujer`, `.badge-hombre`, `.badge-ninos`, `.badge-acces`, `.badge-mixto`, `.badge-activo`, `.badge-pausado` y `.badge-agotado`. Tamaños: `.badge-sm` en las tarjetas y `.badge-grande` en el detalle del producto.

![Detalle del producto con insignias](capturas/botones-e-insignias.png)

## Estado vacío

Cuando una lista está vacía se explica qué pasó y se ofrece un botón (guía de textos). Clase `.estado-vacio`, con `.estado-vacio-icono` para el ícono grande:

![Estado vacío](capturas/estado-vacio.png)

## Avisos

`.alerta-exito`, `.alerta-error` y `.alerta-info`. Los de éxito y error **aparecen con una transición corta y tienen un botón para cerrarlos**, que agrega `assets/js/ui.js` solo (no hay que escribirlo en cada página).

![Aviso de error que se puede cerrar](capturas/aviso-cerrable.png)

## Microinteracciones

| Dónde | Qué pasa | Duración |
|---|---|---|
| Guardar en favoritos | El corazón se llena y hace un «latido» (solo justo después de guardar) | 280 ms |
| Tarjetas | Al pasar el ratón, enfocar con el teclado o tocar, la tarjeta se eleva 3 px y la foto se acerca un 5 % | 200 ms |
| Listas con fotos | Mientras la foto carga se ve su silueta gris | — |
| Avisos | Aparecen y se cierran con una transición corta | 200 ms / 150 ms |

- Todas duran **menos de 300 ms** (variable `--duracion`, 200 ms).
- Con **«reducir movimiento»** activado en el sistema (`prefers-reduced-motion`) no hay animaciones ni transiciones: el corazón se llena sin latido y las tarjetas no se mueven.
- Nada depende solo del ratón: lo que pasa al pasar el ratón también pasa al tocar o al enfocar con el teclado.

![Siluetas grises mientras cargan las fotos](capturas/siluetas-de-carga.png)

## Inicio de sesión

`.auth`, `.auth-caja`, `.auth-cabecera` (con el toldo arriba), `.auth-pestanas` y `.auth-pestana` (`.activa`), `.auth-cuerpo`, `.auth-nota` y `.auth-enlace`.

![Inicio de sesión](capturas/login.png)

## Cómo se decidió

Las decisiones de letra, íconos y movimiento se tomaron con el plugin **UI/UX Pro Max**: la pareja Poppins para títulos con la letra del sistema para el cuerpo, una sola familia de íconos SVG (nada de emojis como íconos), íconos decorativos con `aria-hidden`, animaciones de 150 a 300 ms en uno o dos elementos por vista, respeto de `prefers-reduced-motion` y nada que dependa solo del hover. La paleta que propuso el plugin no se usó, porque el issue pide mantener la de Galezarzal.
