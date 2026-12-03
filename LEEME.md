# Web «Máquina de escribir» — catálogo de relatos (PHP)

Catálogo de todos los relatos de la comunidad, con portada, sinopsis, autor, dinámica,
reseñas y premios. Hecho en **PHP simple** (sin framework, sin base de datos, sin JavaScript).
Los datos viven en un archivo (`datos/relatos.json`) y la página los lee en cada visita.

---

## 1. Qué hay en cada carpeta

```
index.php               Página principal. Lee datos, aplica filtros y arma el HTML.
config.php              AJUSTES: nombre, lema, logo, mostrar/ocultar autores… (el que más vas a tocar)
includes/
  datos.php             Lógica: leer el JSON, filtrar, ordenar, agrupar. Sin HTML.
  vistas.php            Piezas de HTML: logo, tarjeta, portada, premios, cabecera de dinámica.
css/estilo.css          Toda la estética (colores arriba del archivo, en :root).
img/                    Aquí va el logo (logo.png). Hay un logo.svg de ejemplo.
datos/relatos.json      Los relatos. Lo GENERA construir_web.py; no se edita a mano (aunque se puede).
portadas/               Imágenes de portada, una por relato (las trae el bot).
.htaccess               Seguridad básica en Apache (no listar carpetas, no abrir .json directo).
```

---

## 2. Cómo verla en tu computador o publicarla

**Requisito:** hosting con PHP 7.4 o superior (casi cualquiera). Extensión `mbstring` (viene activada normalmente).

- **Publicar:** sube la carpeta completa por FTP / administrador de archivos del hosting.
  `index.php` debe quedar en la raíz de la carpeta pública (por ejemplo `public_html/`).
- **Probar en tu PC** (si tienes PHP o XAMPP): dentro de la carpeta ejecuta
  `php -S localhost:8000` y abre <http://localhost:8000>. Con XAMPP, copia la carpeta a `htdocs/`.

---

## 3. Poner el logo

(Ya viene puesto el logo MDE: `img/logo.png` para modo claro e `img/logo-modo-oscuro.png` para modo oscuro. Para cambiarlo:)

1. Guarda tu logo como **`img/logo.png`** (cuadrado, mínimo 256×256 px, fondo transparente).
2. Listo. Si usas otro nombre o formato (SVG, JPG…), cambia `'logo'` en `config.php`.

Mientras no exista el archivo, se muestra un círculo con las letras de `'logo_iniciales'` (ahora «ME»).
El logo se recorta en círculo automáticamente (`border-radius: 50%` en `.logo`, `css/estilo.css`).
Si quieres que sea más grande, cambia `width` y `height` de `.logo` y el `width/height` de `html_logo()` en `includes/vistas.php`.

---

## 4. Cosas que querrás cambiar (receta rápida)

| Quiero…                                         | Dónde                                                        |
|-------------------------------------------------|--------------------------------------------------------------|
| Cambiar nombre, subtítulo o texto de bienvenida | `config.php` → `nombre`, `subtitulo`, `lema`                 |
| Ocultar los autores (solo seudónimo)            | `config.php` → `'mostrar_autores' => false`                  |
| Ocultar reseñas o premios                       | `config.php` → `mostrar_resenas`, `mostrar_premios`          |
| Poner botón «Únete a la comunidad»              | `config.php` → `url_invitacion`                              |
| Cambiar colores                                 | `css/estilo.css` → bloque `:root` (sección 1)                |
| Quitar el modo oscuro automático                | `css/estilo.css` → borrar el bloque `@media (prefers-color-scheme: dark)` |
| Cambiar tipografías                             | `css/estilo.css` (`--fuente-titulo`, `--fuente-texto`) y el `<link>` de Google Fonts en `index.php` |
| Quitar el cursor parpadeante                    | `index.php` → borrar `<span class="cursor">`                 |
| Cambiar cuánto texto de sinopsis se ve          | `config.php` → `caracteres_vista`                            |
| Cambiar cómo se ve una tarjeta                  | `includes/vistas.php` → `html_tarjeta()` (y estilos `.tarjeta` en el CSS) |
| Añadir un filtro nuevo                          | `leer_filtros()` y `filtrar()` en `includes/datos.php` + un `<select>` en `index.php` |
| Cambiar el orden de los relatos dentro de una dinámica | `ordenar()` en `includes/datos.php`                    |

---

## 5. Cómo funciona (para cuando algo falle)

1. `index.php` carga `config.php` y lee `datos/relatos.json` con `cargar_datos()`.
2. Los filtros llegan por la URL (`?q=tiempo&anio=2026&ganadores=1`). `leer_filtros()` los limpia,
   `filtrar()` deja solo los relatos que cumplen, `ordenar()` los ordena.
3. Con orden «Más recientes» se agrupan por dinámica (`agrupar_por_dinamica()`); con los otros órdenes
   se muestra una lista plana y cada tarjeta indica su dinámica.
4. Cada relato se dibuja con `html_tarjeta()`. **Todo texto que viene del JSON pasa por `e()`**
   (escapa HTML): no lo quites, protege la página de textos con símbolos raros o código.
5. El «leer más» de la sinopsis usa la etiqueta `<details>` de HTML: no necesita JavaScript.

**Si ves una pantalla en blanco:** activa los errores un momento poniendo al inicio de `index.php`
`ini_set('display_errors', 1); error_reporting(E_ALL);` y recarga. Quítalo después.

**Si dice «No encuentro datos/relatos.json»:** la carpeta `datos/` no se subió o el archivo no se generó.

**Si las portadas no salen:** revisa que la carpeta `portadas/` se subió y que el relato tiene su `portada`
en el JSON. Los nombres son el ID del hilo de Discord (`portadas/123456789.jpg`).

### Formato de `datos/relatos.json`
(los `//` son solo explicaciones; el JSON real no lleva comentarios)

```json
{
  "generado": "2026-12-03",
  "relatos": [
    {
      "id": "2026-12", "anio": 2026, "mes": "Noviembre",
      "dinamica": "Viaje en el tiempo fallido", "anfitrion": "Nathalie",
      "orden": 202610,                      // identifica y ordena la dinámica (año*100 + n.º)
      "titulo": "…", "nota": null, "sinopsis": "…",
      "pseudonimo": "…", "autor": "…",
      "nominaciones": ["Mejor frase: …"],
      "premios": [{"categoria": "Mejor relato", "detalle": ""}],
      "ganador": true,                      // ganó la dinámica
      "resenas": 12,                        // null si no hay dato del bot
      "url": "https://discord.com/channels/…",   // hilo en Discord, o null
      "portada": "portadas/123.jpg"         // o null
    }
  ]
}
```

---

## 6. Actualizar la web cada mes (portadas, reseñas, enlaces)

La web se regenera con **`construir_web.py`** (Python 3 con `openpyxl`). Si no tienes Python en tu
equipo, puedes enviarme el Excel y los zips y te devuelvo la carpeta lista.

1. En Discord, una moderadora usa **`/exportar`** (sin filtros descarga todos los relatos; si pesa mucho,
   el bot lo parte en varios zips). Guarda los `.zip`.
2. Actualiza el Excel `Dinámica mensual` con la dinámica nueva (autor, sinopsis, premios…).
3. Ejecuta:
   ```
   python construir_web.py --excel Dinamica_mensual.xlsx --export parte1.zip parte2.zip --salida sitio
   ```
   Se crea la carpeta `sitio/` con la web completa (copia de `plantilla_php/` + datos + portadas).
4. Sube `sitio/` al hosting (reemplaza `datos/` y `portadas/`; el resto solo si cambiaste código).

> El Excel y Discord se emparejan por **año y título**: el programa busca el título del Excel dentro del nombre
> del hilo (sirve «Seudónimo - Título», «Título por Seudónimo», «3-Título»…) y tolera pequeños errores de tipeo.
> Al final lista lo que no pudo unir. Para arreglarlo, corrige el título en el Excel para que coincida con el hilo
> (tildes y mayúsculas no importan) y vuelve a generar. Los hilos «Compilado», «Antología», etc. no tienen fila en el Excel y se ignoran.

**Si personalizaste `config.php`, `css/` o el logo:** al regenerar con el comando anterior se sobrescriben
con los de `plantilla_php/`. Tus cambios deben hacerse en `plantilla_php/` (así se heredan siempre),
o bien sube solo `datos/` y `portadas/` al hosting y deja el resto como está.

---

## 7. Privacidad y seguridad

- Los relatos son anónimos durante la dinámica. **Publica la web solo después de revelar a los autores**
  y con su consentimiento. Para no mostrarlos: `'mostrar_autores' => false`
  (ojo: el nombre sigue dentro de `relatos.json`, aunque `.htaccess` impide abrirlo directamente en Apache;
  para que no esté en absoluto, genera la web con `python construir_web.py … --sin-autores`).
- Los enlaces a Discord solo funcionan para quienes ya están en el servidor.
- La web solo lee datos; no tiene formularios que guarden información ni base de datos.
- Los enlaces solo se aceptan si empiezan por `https://discord.com/…` (`url_segura()` en `datos.php`).
