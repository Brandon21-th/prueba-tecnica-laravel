Resumen de documentación — Proyecto ventas_prueba_tecnica

Alcance: resúmenes concisos y relevantes de los ficheros principales adjuntos. No se modifica ningún código.

**Instrucciones**
- Este documento recoge la finalidad y los puntos importantes de los ficheros para facilitar mantenimiento y revisión rápida.

---

**resources/js/Pages/Vendedores/Index.vue**
- Propósito: Interfaz Inertia + Vue para listar, buscar, importar y eliminar vendedores.
- Puntos clave:
  - Usa `useForm` e `Inertia router` para operaciones server-side (importar, eliminar).
  - Búsqueda reactiva: `watch(search)` que ejecuta `router.get` con `preserveState`.
  - Importación: envía `lote_id` al endpoint `vendedores.importar` y muestra alertas con SweetAlert2.
  - Paginación: `vendedores` proviene del backend como objeto paginado.
- Notas: validar que `lotes` esté disponible para el selector de importación; mensajes flash manejados via `page.props.flash`.

Archivo: [resources/js/Pages/Vendedores/Index.vue](resources/js/Pages/Vendedores/Index.vue)

---

**resources/js/Pages/Vendedores/Edit.vue**
- Propósito: Formulario para editar un `Vendedor` (nombre, email, asignar lote) usando Inertia + Vue.
- Puntos clave:
  - Inicializa el `form` con `useForm` usando `props.vendedor`.
  - `submit()` realiza `form.put` a la ruta `vendedores.update`.
  - Controles con validación HTML (`required`) y botones que usan `form.processing`.
- Notas: El backend valida unicidad de email y existencia de `lote_id`.

Archivo: [resources/js/Pages/Vendedores/Edit.vue](resources/js/Pages/Vendedores/Edit.vue)

---

**resources/js/Pages/Dashboard.vue**
- Propósito: Panel de control que muestra contadores (`countLotes`, `countVendedores`) y enlaces a secciones.
- Puntos clave:
  - Recibe `countLotes` y `countVendedores` como props (renderizadas por Inertia desde backend).
  - Muestra un overlay de carga controlado por eventos del router Inertia (`router.on('start'|'finish')`).
  - Navegación con `Link` hacia `lotes.index` y `vendedores.index`.

Archivo: [resources/js/Pages/Dashboard.vue](resources/js/Pages/Dashboard.vue)

---

**resources/js/Layouts/AuthenticatedLayout.vue**
- Propósito: Layout compartido para vistas autenticadas (navbar, dropdown de usuario, enlaces a secciones).
- Puntos clave:
  - Dropdown con enlaces a `profile.edit` y `logout` (método POST).
  - Incluye navegación condicional y versión responsive (hamburger).
- Notas: Usar `{{ $page.props.auth.user.name }}` para mostrar nombre; mantener consistencia en rutas usadas por la app.

Archivo: [resources/js/Layouts/AuthenticatedLayout.vue](resources/js/Layouts/AuthenticatedLayout.vue)

---

**routes/web.php**
- Propósito: Definición de rutas principales del proyecto.
- Puntos clave:
  - Rutas públicas: `/` (Welcome) y `/dashboard` protegido con `auth, verified`.
  - Recursos `lotes` y `vendedores` declarados con `Route::resource` y rutas adicionales para `importar` y API JSON de vendedores por lote.
  - `vendedores.importar` es POST y apunta al método `importar` del `VendedorController`.

Archivo: [routes/web.php](routes/web.php)

---

**app/Http/Controllers/DashboardController.php**
- Propósito: Controlador que prepara datos para la vista `Dashboard` (conteos).
- Puntos clave: devuelve `countLotes` y `countVendedores` usando modelos `Lote::count()` y `Vendedor::count()`.

Archivo: [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)

---

**app/Http/Controllers/LoteController.php**
- Propósito: CRUD de `Lote` con paginación, validación y protección al eliminar.
- Puntos clave:
  - `index(Request $request)`: busca por `nombre` o `identificador_unico`, usa paginación (`paginate(10)->withQueryString()`).
  - `store` y `update`: validaciones de campos y unicidad de `identificador_unico`.
  - `destroy`: evita eliminar si el lote tiene `vendedores` relacionados (comprueba `vendedores()->count() > 0`).

Archivo: [app/Http/Controllers/LoteController.php](app/Http/Controllers/LoteController.php)

---

**app/Http/Controllers/VendedorController.php**
- Propósito: Gestión de `Vendedor` (listado con búsqueda, importación, edición, actualización y eliminación).
- Puntos clave:
  - `index(Request $request)`: usa `with('lote')`, búsqueda sobre `nombre`, `email` y relación `lote` mediante `orWhereHas` y paginación.
  - `importar(Request $request, VendedorService $service)`: valida `lote_id` y delega la importación al servicio `VendedorService`, devuelve mensaje con número importado.
  - `edit/update/destroy`: búsquedas por id, validaciones (unicidad de email al actualizar), manejo de excepciones en `destroy`.
- Notas: Lógica de importación reside en `App\Services\VendedorService` (no modificado aquí).

Archivo: [app/Http/Controllers/VendedorController.php](app/Http/Controllers/VendedorController.php)

---

**app/Models/Lote.php**
- Propósito: Modelo Eloquent `Lote` con relación a `Vendedor`.
- Puntos clave:
  - `$fillable` contiene `nombre`, `direccion`, `identificador_unico`.
  - Relación `vendedores()` definida como `hasMany(Vendedor::class)`.

Archivo: [app/Models/Lote.php](app/Models/Lote.php)

---

**app/Models/Vendedor.php**
- Propósito: Modelo Eloquent `Vendedor`.
- Puntos clave:
  - Tabla `vendedores`, `$fillable` incluye `nombre`, `email`, `external_id`, `lote_id`.
  - Relación `lote()` con `belongsTo(Lote::class)`.

Archivo: [app/Models/Vendedor.php](app/Models/Vendedor.php)

---

Si quieres, puedo:
- generar archivos README por carpeta con extractos de esta documentación, o
- añadir comentarios (no intrusivos) en los ficheros como archivos .md separados por fichero.

Siguiente paso: ya generé este archivo en `docs/CODE_DOCUMENTATION.md`. ¿Deseas que cree también READMEs por carpeta o archivos por fichero individuales? 
