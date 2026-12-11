// ============================================================
//  GALEZARZAL — Mapa de la Galería (#71)
//  Tarjeta del puesto, filtros «Solo abiertos ahora» y categoría,
//  zoom con rueda, botones y dos dedos, y arrastre para moverse.
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
  var lienzo = document.getElementById('mapa-lienzo');
  if (!lienzo) return;
  var svg = lienzo.querySelector('.mapa-svg');
  var tarjeta = document.getElementById('mapa-tarjeta');
  var base = (document.querySelector('link[href*="/assets/css/mapa.css"]').getAttribute('href') || '').replace(/\/assets\/css\/mapa\.css.*$/, '');
  var reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ── Vista (viewBox) ──────────────────────────────────────
  var completo = { x: 0, y: 0, w: 120, h: 126 };
  // En el celular se abre acercado al edificio para que los puestos se puedan tocar
  var inicial = window.matchMedia('(max-width: 768px)').matches
    ? { x: 17, y: 17, w: 86, h: 86 * 126 / 120 }
    : Object.assign({}, completo);
  var vista = Object.assign({}, inicial);
  var ZOOM_MAX = 4;

  function aplicar() {
    svg.setAttribute('viewBox', vista.x + ' ' + vista.y + ' ' + vista.w + ' ' + vista.h);
  }
  function limitar() {
    vista.w = Math.min(completo.w, Math.max(completo.w / ZOOM_MAX, vista.w));
    vista.h = vista.w * completo.h / completo.w;
    vista.x = Math.min(completo.w - vista.w, Math.max(0, vista.x));
    vista.y = Math.min(completo.h - vista.h, Math.max(0, vista.y));
  }
  // Acerca o aleja manteniendo fijo el punto (px, py) del plano
  function zoom(factor, px, py) {
    if (px === undefined) { px = vista.x + vista.w / 2; py = vista.y + vista.h / 2; }
    var nw = vista.w / factor;
    var nh = nw * completo.h / completo.w;
    vista.x = px - (px - vista.x) * (nw / vista.w);
    vista.y = py - (py - vista.y) * (nh / vista.h);
    vista.w = nw; vista.h = nh;
    limitar(); aplicar();
  }
  // Coordenadas del plano bajo un punto de la pantalla
  function puntoPlano(clientX, clientY) {
    var r = svg.getBoundingClientRect();
    return {
      x: vista.x + (clientX - r.left) / r.width * vista.w,
      y: vista.y + (clientY - r.top) / r.height * vista.h
    };
  }

  aplicar();

  document.querySelectorAll('.mapa-zoom [data-zoom]').forEach(function (b) {
    b.addEventListener('click', function () {
      var accion = b.dataset.zoom;
      if (accion === 'acercar') zoom(1.4);
      else if (accion === 'alejar') zoom(1 / 1.4);
      else { vista = Object.assign({}, inicial); aplicar(); }
    });
  });

  lienzo.addEventListener('wheel', function (e) {
    e.preventDefault();
    var p = puntoPlano(e.clientX, e.clientY);
    zoom(e.deltaY < 0 ? 1.15 : 1 / 1.15, p.x, p.y);
  }, { passive: false });

  // ── Arrastre y dos dedos (Pointer Events) ─────────────────
  var punteros = new Map();
  var movido = false;
  var inicioDistancia = 0;

  lienzo.addEventListener('pointerdown', function (e) {
    if (e.target.closest('.mapa-zoom')) return;
    punteros.set(e.pointerId, { x: e.clientX, y: e.clientY });
    movido = false;
    if (punteros.size === 2) {
      var p = Array.from(punteros.values());
      inicioDistancia = Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y);
    }
  });

  lienzo.addEventListener('pointermove', function (e) {
    if (!punteros.has(e.pointerId)) return;
    var antes = punteros.get(e.pointerId);
    var ahora = { x: e.clientX, y: e.clientY };

    if (punteros.size === 1) {
      var dx = ahora.x - antes.x, dy = ahora.y - antes.y;
      if (!movido && Math.hypot(dx, dy) < 4) return;   // todavía es un toque
      if (!movido) lienzo.setPointerCapture(e.pointerId);
      movido = true;
      lienzo.classList.add('arrastrando');
      var r = svg.getBoundingClientRect();
      vista.x -= dx / r.width * vista.w;
      vista.y -= dy / r.height * vista.h;
      limitar(); aplicar();
    } else if (punteros.size === 2) {
      movido = true;
      punteros.set(e.pointerId, ahora);
      var p = Array.from(punteros.values());
      var distancia = Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y);
      if (inicioDistancia > 0) {
        var centro = puntoPlano((p[0].x + p[1].x) / 2, (p[0].y + p[1].y) / 2);
        zoom(distancia / inicioDistancia, centro.x, centro.y);
      }
      inicioDistancia = distancia;
      return;
    }
    punteros.set(e.pointerId, ahora);
  });

  function soltar(e) {
    punteros.delete(e.pointerId);
    if (punteros.size < 2) inicioDistancia = 0;
    if (punteros.size === 0) lienzo.classList.remove('arrastrando');
  }
  lienzo.addEventListener('pointerup', soltar);
  lienzo.addEventListener('pointercancel', soltar);

  // ── Tarjeta del puesto ───────────────────────────────────
  var seleccionado = null;

  function abrir(puesto) {
    if (seleccionado) seleccionado.classList.remove('seleccionado');
    seleccionado = puesto;
    puesto.classList.add('seleccionado');

    var d = puesto.dataset;
    tarjeta.querySelector('.mapa-tarjeta-puesto').textContent = 'Puesto ' + d.puesto;
    tarjeta.querySelector('.mapa-tarjeta-nombre').textContent = d.nombre;
    var cat = tarjeta.querySelector('.mapa-tarjeta-categoria');
    cat.textContent = d.categoria;
    cat.className = 'card-badge mapa-tarjeta-categoria cat-' + d.clase;
    var estado = tarjeta.querySelector('.mapa-tarjeta-estado');
    estado.textContent = d.abierto === '1' ? 'Abierto ahora' : 'Cerrado';
    estado.className = 'estado-local mapa-tarjeta-estado ' + (d.abierto === '1' ? 'abierto' : 'cerrado');
    tarjeta.querySelector('.mapa-tarjeta-horario').textContent = d.horario || '';
    tarjeta.querySelector('.mapa-tarjeta-boton').href = base + '/local/verLocal.php?id=' + encodeURIComponent(d.id);
    tarjeta.hidden = false;

    // En el celular la tarjeta queda debajo del plano: se lleva a la vista
    if (window.matchMedia('(max-width: 768px)').matches) {
      tarjeta.scrollIntoView({ behavior: reducir ? 'auto' : 'smooth', block: 'nearest' });
    }
  }

  function cerrar() {
    tarjeta.hidden = true;
    if (seleccionado) {
      seleccionado.classList.remove('seleccionado');
      seleccionado.focus();
      seleccionado = null;
    }
  }

  svg.querySelectorAll('.puesto-local').forEach(function (puesto) {
    puesto.addEventListener('click', function () {
      if (movido) return;   // fue un arrastre, no un toque
      abrir(puesto);
    });
    puesto.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        abrir(puesto);
        tarjeta.querySelector('.mapa-tarjeta-boton').focus();
      }
    });
  });

  tarjeta.querySelector('.mapa-tarjeta-cerrar').addEventListener('click', cerrar);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !tarjeta.hidden) cerrar();
  });

  // ── Filtros ──────────────────────────────────────────────
  var soloAbiertos = document.getElementById('solo-abiertos');
  var filtroCategoria = document.getElementById('filtro-categoria');

  function filtrar() {
    svg.classList.toggle('solo-abiertos', soloAbiertos.checked);
    var cat = filtroCategoria.value;
    svg.querySelectorAll('.puesto-local').forEach(function (p) {
      p.classList.toggle('atenuado', cat !== '' && p.dataset.clase !== cat);
    });
  }
  soloAbiertos.addEventListener('change', filtrar);
  filtroCategoria.addEventListener('change', filtrar);
  filtrar();
});
