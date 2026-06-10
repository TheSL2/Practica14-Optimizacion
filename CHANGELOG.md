# CHANGELOG

## [2.0.0] - 2026-06-01
### Añadido
- Búsqueda avanzada full-text en el recurso de productos (`GET /api/v2/productos?q=`) utilizando índices combinados en MySQL.

### Cambiado
- La paginación por defecto en el listado de productos de la versión 2 cambia de 15 a 20 elementos por página.

---

## [1.0.0] - 2026-01-15
### Añadido
- CRUD completo e independiente de productos y categorías (`/api/v1/productos`).
- Sistema de autenticación de usuarios mediante tokens Bearer con Laravel Sanctum.
- Filtros y paginación básica (15 elementos por página) para el catálogo de la tienda.
- Soporte para subida y almacenamiento de imágenes de productos en el disco `public` a través de Storage.