// ============================================================
//  GALEZARZAL — Botón «Compartir» (#63)
//  En el celular abre el menú de compartir del teléfono
//  (WhatsApp, Instagram, etc.); en escritorio copia el enlace.
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.btn-compartir').forEach(function (boton) {
    var estado = boton.parentNode.querySelector('.compartir-estado');

    function avisar(texto) {
      if (!estado) return;
      estado.textContent = texto;
      setTimeout(function () { estado.textContent = ''; }, 4000);
    }

    function copiar(url) {
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url)
          .then(function () { avisar('Enlace copiado. Pégalo en WhatsApp.'); })
          .catch(function () { copiarAntiguo(url); });
      } else {
        copiarAntiguo(url);
      }
    }

    // Para navegadores sin portapapeles moderno (o el sitio en http://localhost)
    function copiarAntiguo(url) {
      var campo = document.createElement('textarea');
      campo.value = url;
      campo.setAttribute('readonly', '');
      campo.style.position = 'fixed';
      campo.style.opacity = '0';
      document.body.appendChild(campo);
      campo.select();
      var ok = false;
      try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
      document.body.removeChild(campo);
      avisar(ok ? 'Enlace copiado. Pégalo en WhatsApp.' : 'Copia este enlace: ' + url);
    }

    boton.addEventListener('click', function () {
      var url = boton.dataset.url || window.location.href;
      var datos = { title: boton.dataset.titulo || document.title, text: boton.dataset.texto || '', url: url };

      var esCelular = window.matchMedia('(pointer: coarse)').matches;
      if (navigator.share && esCelular) {
        navigator.share(datos).catch(function (error) {
          // Si la persona cierra el menú no se hace nada
          if (error && error.name !== 'AbortError') copiar(url);
        });
      } else {
        copiar(url);
      }
    });
  });
});
