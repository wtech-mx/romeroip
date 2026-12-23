# Revisión del documento 21-12-2026

Documento original releído desde Word: el contenido coincide con la extracción anterior (las diferencias eran únicamente líneas vacías).

| Punto | Resultado y comprobación |
| --- | --- |
| Enter en fechas | Los 23 campos del formulario New Trademark se probaron en Opera con `2 14 25`: todos mostraron `Feb/14/2025` y conservaron la URL de creación. El caso inválido permanece en edición y muestra el error. |
| Contenedor de imagen | Fondo blanco confirmado en navegador; conserva dimensiones y proporciones. El control de quitar permanece oculto cuando no existe imagen. |
| Quitar imagen | Icono sin fondo permanente; círculo gris en hover e icono giratorio independiente, 200 ms como Search. Lógica de eliminación conservada y cubierta por pruebas PHP. |
| Filters, New, Notifications | Área uniforme de 36 × 36 px, iconos de 20 px, trazo 1.5, sin borde ni fondo permanente. Mismo círculo y transición de 200 ms. Se corrigió la diferencia que causaban reglas anteriores en la pulsación. |
| Columns | Conserva el icono, utiliza la misma interacción. Export conserva su botón. |
| Our Ref. | Centro vertical medido igual al de Selection, Edit y Trademark en las filas. Encabezado y animación de subrayado conservados. |
| Select All | Punto negro central y borde fino gris; los registros conservan círculo negro con palomita. Se comprobó selección de los 50 registros de la página. |
| Column Settings | 24 opciones en el orden horizontal exacto de la referencia, tres columnas iguales y ocho renglones en escritorio, dos divisores. Componente compartido con Account Settings. Adaptación a dos/una columna en espacios pequeños. |
| Design | Usa la imagen ya vinculada al expediente, centrada, sin recortar y con fondo blanco. Es opcional y visible inicialmente. Prueba PHP cubre expediente con imagen y celda vacía sin imagen. |
| Owner Address / Estab. Address | Columnas independientes. Owner Address usa Address del titular seleccionado; Estab. Address usa el valor del expediente `industrial_address`. Se conservó la clave histórica de preferencias de Estab. Address. |
| Preferencias y Reset | Nuevo orden para Reset o usuarios sin personalización. Configuraciones anteriores conservan anchuras, visibilidad y orden relativo. Sincronización entre pestañas identificada por usuario, con prueba de aislamiento entre usuarios. |
| Breadcrumb | Search, File No. y New Trademark son mutuamente excluyentes. Número dinámico desde Our Ref. Fuente Inter Display real incorporada localmente con licencia SIL; carga confirmada en Opera. |
| Cortinillas Owner / Client | Cierres y eliminación de adicionales utilizan icono sin fondo permanente y animación de giro independiente de 200 ms; Company e Individual comparten estos controles y lógica previa. |
| Menús del encabezado | New, Notifications y Profile alineados a su botón: separación 8 px y extremos derechos coincidentes. La interacción del perfil ya no desplaza el botón un píxel. |
| Transparencia | Encabezado y menús de referencia New/Profile: rgba(255,255,255,.88) y blur(20px), confirmado en navegador. Se conserva la opacidad de los elementos hijos. No se modificó la transparencia previa de los menús. |
| Wallpaper | JPG/PNG/WebP, máximo 20 MB, mensaje exacto de exceso. Verificación de tamaño/tipo y decodificación antes de sustituir la vista previa; archivos dañados conservan el wallpaper anterior. Validación también en servidor. Optimización WebP, calidad 88, máximo 4096 px sin ampliar imágenes pequeñas; protección de recursos de 40 megapíxeles. |

## Ajustes completados en esta segunda revisión

- Pulsación uniforme de los cuatro controles, evitando que las reglas anteriores dieran intensidades distintas.
- Carga efectiva de Inter Display desde un archivo local con su licencia.
- Decodificación del wallpaper antes de reemplazar la vista previa y bloqueo del envío mientras se comprueba.
- Nuevas pruebas de archivos inválidos, máximo de tamaño, respuestas de imágenes fuera de orden y sincronización privada de columnas.

## Verificación

- PHP: 58 pruebas y 850 comprobaciones, todas correctas.
- JavaScript: 13 pruebas, todas correctas.
- Revisión en Opera mediante base SQLite desechable, sin modificar expedientes reales.
- `git diff --check`: correcto.
- Cambios locales; sin despliegue al servidor ni migraciones nuevas.
