<?php
/**
 * ============================================================================
 *  config.php  ·  AJUSTES DE LA WEB  (el archivo que más vas a tocar)
 * ============================================================================
 *  Aquí están los textos y opciones que cambian con frecuencia. No hace falta
 *  tocar el resto del código para personalizar la web.
 *
 *  Cada ajuste tiene un comentario que explica qué hace.
 *  Si cambias algo y la web se rompe, revisa que no falten comas ni comillas.
 */

return [

    // ---------- Identidad de la comunidad ----------
    'nombre'      => 'Máquina de escribir',                       // Nombre que sale en la cabecera y en la pestaña
    'subtitulo'   => 'Comunidad de lectores y escritores',        // Frase bajo el nombre
    'lema'        => 'El archivo de todos los relatos que hemos leído juntos. '
                   . 'Toca una portada para leer el relato y su conversación en Discord.',

    // ---------- Logo (círculo con las letras) ----------
    // Pon tu imagen en la carpeta img/ y escribe aquí su nombre.
    // Ideal: PNG o SVG cuadrado (mínimo 256×256 px), con fondo transparente.
    // Si el archivo no existe, se muestra un círculo con las iniciales de 'logo_iniciales'.
    'logo'           => 'img/logo.png',               // Versión para fondo claro (círculo negro)
    'logo_oscuro'    => 'img/logo-modo-oscuro.png',   // Versión para cuando el lector usa modo oscuro (vacío = no usar)
    'logo_iniciales' => 'ME',

    // ---------- Enlaces opcionales ----------
    'url_invitacion' => '',   // Enlace de invitación a tu Discord. Si lo dejas vacío, el botón no aparece.

    // ---------- Qué se muestra ----------
    // Autor real de cada relato. Ponlo en false para mostrar solo el pseudónimo.
    // IMPORTANTE: publica los autores solo cuando ya se hayan revelado y con su consentimiento.
    'mostrar_autores'   => true,
    'mostrar_resenas'   => true,   // Número de reseñas (solo aparece si el bot ya aportó ese dato)
    'mostrar_premios'   => true,   // Insignias de premios y nominaciones
    'caracteres_vista'  => 200,    // Largo de la vista previa de la sinopsis antes de "leer más"

    // ---------- Archivos de datos (rutas relativas a esta carpeta) ----------
    'archivo_datos' => 'datos/relatos.json',   // Lo genera construir_web.py a partir del Excel y del bot

    // ---------- Pie de página ----------
    'pie' => 'Los enlaces a Discord solo se abren si ya eres parte del servidor.',

    // Zona horaria usada para mostrar la fecha de actualización.
    'zona_horaria' => 'America/Bogota',
];
