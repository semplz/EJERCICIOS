# Kit de práctica gradual · UD2 (PHP, POO, sesiones, cookies y PDO)

Mismo formato que tus relaciones: cada ejercicio tiene

- `ENUNCIADO.md`: objetivo, preparación, requisitos, pistas y pruebas.
- `base/`: archivos de arranque con comentarios `COMPLETAR`. **Trabaja aquí.**
- `solucion/`: solución completa. **No la mires antes de intentarlo.**

Los ejercicios van de menos a más y cada uno se apoya en el anterior.

| # | Ejercicio | Temario | Cae en el Kebab |
|---|---|---|---|
| 01 | Formularios y validación | `$_POST`, `trim`, `filter_var`, `in_array`, `e()` | Pedido y validaciones |
| 02 | Login con sesiones | 4.1 Sesiones | Login, páginas protegidas, logout |
| 03 | Cookies y JSON | 4.2 Cookies | Preferencias (salsa y favoritos) |
| 04 | PDO y SQL | 5.1 – 5.4 | Las 4 consultas del repositorio |
| 05 | Clases y objetos | 1.1 – 1.5 | La clase `KebabRepositorio` |
| 06 | Herencia, interfaces, excepciones, namespaces | 2.1 – 2.3, 3.1, 3.2 | (teoría y POO) |

Si vas justo de tiempo, **haz 01 → 02 → 03 → 04 en ese orden**: es el esqueleto completo del repaso del Kebab. El 05 y el 06 son la parte de POO.

## Cómo trabajar cada ejercicio

1. Lee el `ENUNCIADO.md` entero.
2. Copia `base/` a `htdocs/ejNN/` (XAMPP) y ábrelo en `http://localhost/ejNN/...`.
3. Completa los `COMPLETAR`, de arriba abajo.
4. Prueba con la tabla de **Pruebas** del enunciado, incluidos los casos malos.
5. Si te atascas más de 10 minutos, relee la pista; solo entonces abre el archivo concreto de `solucion/`. Intenta entender cada línea, no copiarla.
6. Si lo has resuelto, cierra el archivo de la solución y **reescribe el ejercicio de memoria**: ahí se nota qué has aprendido.

## Requisitos

- XAMPP con Apache y PHP 8.1 o superior.
- MySQL activo solo para el ejercicio 04 (importa su `schema.sql` en phpMyAdmin).

Mira también `CHULETA.md`: los patrones que se repiten en todos los ejercicios.
