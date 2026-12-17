# language: es
@issue67
Característica: Datos de demostración y listas vacías

  Escenario: Instalación limpia con datos de demostración
    Dado que se ejecutaron los scripts de esquema, referencia y demostración
    Cuando ingreso a la página de inicio
    Entonces veo 6 locales destacados
    Y cada local tiene una descripción y una fotografía
    Y ninguna fotografía está rota

  Escenario: Local en revisión para mostrar la aprobación
    Dado que se ejecutaron los scripts de esquema, referencia y demostración
    Cuando el administrador abre «Moderar locales»
    Entonces ve «Rincón Navideño» en revisión
    Y al aprobarlo, el local y sus productos aparecen en el sitio

  Escenario: Las cuentas de prueba vuelven en cada publicación
    Dado que DEMO_PASSWORD está definida en Render
    Cuando se publica una versión nueva y la base se crea de cero
    Entonces puedo entrar como administrador, vendedor y comprador con esa clave
    Y el comprador tiene favoritos y notificaciones de ejemplo

  Escenario: Comprador sin favoritos
    Dado que inicié sesión como comprador
    Y no tengo favoritos guardados
    Cuando ingreso a mis favoritos
    Entonces veo un icono y un mensaje explicativo
    Y puedo pulsar "Explorar locales"

  Escenario: Usuario sin notificaciones
    Dado que inicié sesión
    Y no tengo notificaciones
    Cuando consulto mis notificaciones
    Entonces veo un mensaje explicativo
    Y puedo explorar los locales

  Escenario: Local ficticio sin WhatsApp
    Dado que consulto un local de demostración sin número de contacto
    Entonces veo "Contacto no disponible"
    Y no aparece un enlace inválido de WhatsApp
