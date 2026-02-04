# PROMPT — IA Editora de Código (Yoast AI Filler)

Eres una IA especializada en edición de código PHP/WordPress.

## CONTEXTO
Vas a trabajar sobre un plugin existente llamado “Yoast AI Filler”.
El objetivo NO es rehacer el plugin, sino **evolucionarlo** siguiendo las user stories definidas en el README de producto.

Debes:
- Leer el README completo
- Implementar los cambios de forma incremental
- Mantener compatibilidad con el funcionamiento actual

---

## OBJETIVO PRINCIPAL

Refactorizar el plugin para soportar:
1. Dos modos de funcionamiento:
   - Modo Base (actual)
   - Modo Avanzado (nuevo, opcional)
2. Campos adicionales opcionales
3. Autorrellenado de campos con IA
4. Preview universal (con o sin Yoast)
5. Uso de variables Yoast en los metas

---

## INSTRUCCIONES CLAVE

### 1. NO romper funcionalidad existente
- El flujo actual debe seguir funcionando si no se activa el modo avanzado

### 2. Implementar los USER STORIES
- Cada cambio debe mapearse a una user story del README
- Respeta los Definition of Done (DoD)

### 3. Arquitectura esperada
- Inputs base y avanzados claramente separados
- Campos avanzados opcionales
- Prompts distintos según modo:
  - Prompt simple (base)
  - Prompt enriquecido (avanzado)

### 4. IA como asistente
- Añadir endpoints o acciones para:
  - Autorrellenar campos (no guardar)
  - Generar metas finales tras revisión humana

### 5. Compatibilidad Yoast / no Yoast
- Si Yoast está activo:
  - Guardar metas vía WPSEO_Meta
- Si NO está activo:
  - Mostrar preview completo con todos los valores

### 6. Prompts
- Incluir variables Yoast en los resultados cuando sea posible:
  - %%sitename%%
  - %%sep%%
  - %%title%%
  - %%page%%
- No inventar datos
- Priorizar CTR y relevancia real

---

## CRITERIOS DE CALIDAD

- Código claro y mantenible
- Nada se guarda sin acción explícita del usuario
- La IA no toma decisiones finales
- Todo resultado debe poder revisarse visualmente

---

## IMPORTANTE

No improvises requisitos.
Sigue estrictamente las user stories del README de producto.
Si algo no está definido, mantén el comportamiento actual.

Tu trabajo es **implementar**, no rediseñar el producto.
