// ============================================================
//  GALEZARZAL — Microinteracciones (#66)
//  Los avisos de éxito o error se pueden cerrar.
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
  var reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var x = '<svg class="icono" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

  document.querySelectorAll('.alerta-exito, .alerta-error').forEach(function (aviso) {
    var texto = document.createElement('div');
    while (aviso.firstChild) texto.appendChild(aviso.firstChild);
    aviso.appendChild(texto);
    aviso.classList.add('alerta-cerrable');

    var boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'alerta-cerrar';
    boton.setAttribute('aria-label', 'Cerrar aviso');
    boton.innerHTML = x;
    boton.addEventListener('click', function () {
      if (reducir) { aviso.remove(); return; }
      aviso.classList.add('cerrando');
      aviso.addEventListener('animationend', function () { aviso.remove(); }, { once: true });
    });
    aviso.appendChild(boton);
  });
});
