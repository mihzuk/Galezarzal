# Guía de estilo de Galezarzal

Identidad visual y sistema de diseño del sitio (#66). Todo lo que se ve está en `assets/css/style.css` (y en `assets/css/inicio.css` lo propio del inicio). **No se escriben estilos en el HTML** (`style="..."`): si hace falta algo nuevo, se crea una clase aquí y se documenta en esta guía.

Los textos (verbos, mayúsculas, tuteo) siguen [`guia-de-textos.md`](guia-de-textos.md).

![Encabezado con el logo y la franja de toldo](capturas/encabezado-y-toldo.png)

## Logo

El logo es un **toldo a rayas coral y durazno** (como los de los locales de la Galería) con un **gancho de ropa** debajo, y el nombre con «Gale» en oscuro y «Zarzal» en coral.

| Archivo | Uso |
|---|---|
| `assets/img/logo-simbolo.svg` | Símbolo del encabezado, sobre fondo claro. Va junto al nombre, por eso lleva `alt=""` |
| `assets/img/favicon.svg` y `favicon.ico` | Ícono de la pestaña del navegador (símbolo sobre un cuadro blanco redondeado; el `.ico` trae 16, 32 y 48 px) |
| `assets/img/compartir.png` | Vista previa al compartir el enlace (1200 × 630). Lista para las etiquetas del #63 |

El nombre del sitio sigue saliendo de la configuración (`nombreSitioLogoHtml()`): si el administrador lo cambia, la última palabra va en rojo.

## Colores

Paleta **«Coral y durazno»**: fondos claros y cálidos, texto casi negro y un coral para las acciones. El encabezado, el inicio y las cabeceras son claros (durazno); solo el pie y el menú de configuración son oscuros. El contraste es WCAG 2.2: texto normal 4,5:1 o más (AA), 7:1 o más es AAA; texto grande y bordes de controles, 3:1 o más.

| Variable | Color | Para qué | Contraste |
|---|---|---|---|
| `--fondo` | `#FFFBF8` | Fondo de la página y del encabezado | — |
| `--blanco` | `#FFFFFF` | Tarjetas, formularios y barra del celular | — |
| `--pastel` | `#FFF0EA` | Píldora de la página activa, zonas suaves | — |
| `--suave` | `#FFE3D9` | Durazno: inicio, cabecera del local y del login; píldora del menú del celular | — |
| `--gris-l` | `#F2DDD4` | Separadores y silueta de las fotos al cargar; texto claro sobre el pie oscuro | 10,9:1 sobre `--oscuro` |
| `--borde` | `#9A877E` | Bordes de campos, buscadores, filtros y botones secundarios | 3:1 o más |
| `--oscuro` | `#2E2A28` | Texto principal; fondo del pie y del menú de configuración | 13,8:1 sobre `--fondo` (AAA) |
| `--gris-texto` | `#6D615D` | Texto secundario | 4,8:1 o más sobre todos los fondos claros |
| `--gris` | `#7E726C` | Pistas y placeholders | 4,5:1 |
| `--rojo` | `#BF3F36` | Coral: botón principal con texto blanco; títulos grandes sobre durazno | 5,3:1 con blanco; 4,3:1 sobre `--suave` (solo texto grande) |
| `--rojo-hover` | `#9E3129` | Botón principal al pasar el ratón | — |
| `--rojo-texto` | `#B93A31` | Precios, enlaces y texto pequeño en coral | 4,6:1 o más sobre todos los fondos claros |
| `--exito` / `--exito-fondo` | `#1E7A44` / `#E8F5EC` | Avisos de éxito, «Disponible» | 4,8:1 |
| `--alerta` / `--alerta-fondo` | `#8A5A00` / `#FFF4DE` | Estados de espera | 5,4:1 |
| `--error` / `--error-fondo` | `#B3261E` / `#FDECEC` | Avisos de error, «Agotado», botón de borrar | 5,7:1 |
| `--whatsapp` | `#1E7A44` | Botones de WhatsApp | 5,4:1 con blanco |

Las insignias de categoría tienen fondo pastel y texto de 5:1 o más (lila `#6E3FA8` sobre `#F4E9FF` para mujer y mixto, azul `#1F5FA8` sobre `#E6F1FF` para hombre).

### Reglas para que siga siendo legible

1. **El coral pequeño va con `--rojo-texto`.** `--rojo` sobre el durazno da 4,3:1: sirve para títulos grandes («ahora en tu celular») pero no para texto pequeño.
2. **Los estados nunca solo con color.** Un aviso o estado lleva su palabra o su ícono («Guardado», «Agotado», «Abierto ahora», el mensaje del aviso), para quien no distingue el verde del rojo.
3. **Los botones secundarios** (`.btn-outline`) van blancos con borde `--borde` y texto `--oscuro`, para que el coral destaque la acción principal.

### Medición

Se midió en el navegador el contraste de cada texto visible de 7 páginas (inicio, locales, un local, un producto, productos, inicio de sesión y favoritos): **239 textos, ninguno por debajo de su mínimo; 128 llegan a AAA (7:1 o más)**. Los únicos por debajo de 4,5:1 son títulos grandes en coral sobre el durazno (4,3:1), permitido para texto grande.

Dejan de usarse la crema verdosa `#F1FAEE`, el azul noche del encabezado, el verde `#2ecc71`, el naranja `#f39c12` y el verde de WhatsApp `#25D366`, que no pasaban contraste.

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

Las **franjas coral** de los toldos de la Galería. Se usan con moderación:

- Borde inferior del encabezado (12 px, como toldo que cuelga) y borde superior de la tarjeta de inicio de sesión.
- `.separador-toldo`: separador de secciones (`<hr class="separador-toldo">`).
- `.fondo-toldo`: fondo de la imagen de los locales (para el #59).

La variable `--toldo` tiene el degradado, por si hace falta en otro lugar.

## Botones

![Botones de WhatsApp, favorito guardado y contorno](capturas/botones.png)

| Clase | Para qué |
|---|---|
| `.btn-primary` | Acción principal de la pantalla (una por zona) |
| `.btn-outline` | Acción secundaria: fondo blanco, borde `--borde` y texto `--oscuro` |
| `.btn-whatsapp` | Se suma a `.btn-primary` para escribir o pedir por WhatsApp |
| `.btn-gris` | Acciones de poco peso, como «Quitar» |
| `.btn-peligro` | Borrar algo |
| `.btn-sm`, `.btn-xs` | Tamaños más pequeños |
| `.btn-favorito` | Se suma al botón de favoritos: el corazón se llena cuando está guardado (`aria-pressed="true"`) |

Los botones con ícono ponen el ícono antes del texto; el espacio entre los dos ya está en la clase.

## Tarjetas

Las tarjetas de producto y de local se dibujan con las funciones de `includes/tarjetas.php`; ninguna página arma su propia tarjeta (#60, #59).

### Tarjeta de producto

![Tarjetas de producto](capturas/tarjetas-producto.png)

`tarjetaProductoHtml($producto, ['guardado' => …])`, en el catálogo del local, la búsqueda, Favoritos y «Más de este local».

- Foto en proporción 4:5 (`.tarjeta-producto-foto`), con la imagen de respaldo si no hay foto.
- Insignia sobre la foto: «Nuevo» (`.insignia-nuevo`, coral) si se publicó hace menos de 7 días, o «Agotado» (`.insignia-agotado`, oscuro). Agotado manda sobre Nuevo, y la foto se ve en gris.
- Nombre (dos líneas como máximo), precio en coral y negrita de 20 px (18 px en el celular), tallas y nombre del local.
- Con sesión, botón «Guardar» o «Guardado» arriba a la derecha (`.tarjeta-guardar`, con `aria-pressed`). En el celular queda como un círculo de 44 px con el corazón.
- En el celular van dos tarjetas por fila.

### Tarjeta de local

![Tarjetas de local](capturas/tarjetas-local.png)

`tarjetaLocalHtml($local)`, en el inicio, Locales y Favoritos. Los datos que necesita los agrega `completarLocales($db, $locales)`.

- Imagen con la inicial del local sobre el color de su categoría y el toldo arriba. Los colores son los del mapa (`--cat-mujer`, `--cat-hombre`, `--cat-ninos`, `--cat-acces`, `--cat-calzado`, `--cat-deport`, `--cat-otra`), todos con texto blanco de 5,6:1 o más.
- Insignia «Abierto ahora» (`.insignia-abierto`, verde) o «Cerrado» (`.insignia-cerrado`), calculada con el horario y la hora de Colombia. Sin horario no lleva insignia.
- Categoría, nombre, ubicación y «24 productos» o «Pronto con productos».

### Tarjeta base

- `.card`: tarjeta genérica para lo demás (panel del vendedor y del administrador). Con `.card-producto` el título va un poco más pequeño.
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

Las decisiones de letra, íconos y movimiento se tomaron con el plugin **UI/UX Pro Max**: la pareja Poppins para títulos con la letra del sistema para el cuerpo, una sola familia de íconos SVG (nada de emojis como íconos), íconos decorativos con `aria-hidden`, animaciones de 150 a 300 ms en uno o dos elementos por vista, respeto de `prefers-reduced-motion` y nada que dependa solo del hover. La paleta «Coral y durazno» la eligió el equipo y se verificó con las mediciones de contraste de arriba.
