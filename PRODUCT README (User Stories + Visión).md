# Yoast AI Filler — Advanced SEO Workflow (README)

## Visión del plugin

Este plugin extiende Yoast SEO para generar meta titles y meta descriptions con IA.
Su objetivo NO es “automatizar el SEO”, sino **acelerar el trabajo de un SEO humano**, usando IA como asistente.

El plugin debe poder usarse:
- De forma rápida (modo base)
- De forma avanzada (modo estratégico)
- En single y bulk
- Con Yoast o sin Yoast

La IA:
- Nunca inventa datos
- Autorrellena campos cuando puede
- El humano siempre revisa antes de guardar

---

## Modos de funcionamiento

### 1. Modo Base (default)
Uso rápido, pocos inputs, resultados correctos.

### 2. Modo Avanzado (opt-in)
Más contexto, mejor CTR, diferenciación competitiva.

Todos los campos avanzados son **opcionales**.

---

## USER STORIES — MODO BASE

### US-01 · Generación rápida de metas (modo base)

**Como** editor  
**Quiero** generar meta title y meta description con IA usando solo keyword y contexto global  
**Para** agilizar el SEO básico de páginas simples

**Inputs**
- Focus keyphrase (opcional)
- Contexto global del negocio (opcional)
- Contenido de la página (automático)

**Comportamiento**
- Si hay keyword → usarla tal cual
- Si no hay → inferir desde título y contenido
- Usar variables Yoast cuando sea posible:
  - %%sitename%%
  - %%sep%%
  - %%title%%
  - %%page%%

**Output**
- seo_title
- meta_description
- focus_keyphrase

**DoD**
- Metas dentro de límites Yoast
- No inventa datos
- Resultado usable sin edición manual
- Compatible con single y bulk

---

### US-02 · Preview universal (con o sin Yoast)

**Como** usuario  
**Quiero** ver los metas generados aunque no use Yoast  
**Para** poder copiarlos o usar otro plugin SEO

**Comportamiento**
- Tabla con:
  - Página
  - Meta Title
  - Meta Description
  - Focus keyphrase
- Indicadores de longitud

**DoD**
- Funciona sin Yoast activo
- Preview antes de guardar
- Copiable manualmente

---

## USER STORIES — MODO AVANZADO

### US-03 · Activar modo avanzado

**Como** SEO / developer  
**Quiero** activar un modo avanzado  
**Para** aportar contexto estratégico adicional

**Inputs adicionales (opcionales)**
- URLs de competidores
- Metas de referencia (title + description)
- Estructura del sitio (slugs)
- Propuesta de valor diferencial
- Objetivo / intención de la página

**DoD**
- No rompe modo base
- Inputs colapsables
- Totalmente opcional

---

### US-04 · Autorrellenado asistido por IA

**Como** usuario  
**Quiero** que la IA sugiera valores para los campos avanzados  
**Para** ahorrar tiempo en análisis manual

**Flujo**
1. Botón “Autorrellenar con IA”
2. IA propone:
   - Competidores probables
   - Intención de la página
   - Slugs sugeridos
3. Usuario revisa y edita

**DoD**
- Nada se guarda automáticamente
- Todos los campos son editables
- La IA explica brevemente cada sugerencia

---

### US-05 · Generación de metas basada en competencia

**Como** SEO  
**Quiero** generar metas comparándome con competidores  
**Para** mejorar CTR real en SERP

**Comportamiento**
- Analiza patrones comunes
- Evita copiar títulos existentes
- Diferencia tono y enfoque

**DoD**
- No hay duplicados
- No hay copy genérico
- Diferenciación clara y honesta

---

### US-06 · Uso de variables Yoast en los resultados

**Como** developer  
**Quiero** que los metas usen variables Yoast  
**Para** mantener consistencia escalable

**Variables permitidas**
- %%sitename%%
- %%sep%%
- %%title%%
- %%page%%
- %%primary_category%% (si aplica)

**DoD**
- Variables válidas para Yoast
- Fallback a texto plano si Yoast no está activo
- No rompe el schema JSON

---

### US-07 · Flujo por pasos (wizard)

**Como** usuario  
**Quiero** un flujo guiado por pasos  
**Para** no olvidar inputs importantes

**Pasos**
1. Contexto básico
2. Contexto avanzado (opcional)
3. Revisión de inputs
4. Generación
5. Preview + guardado

**DoD**
- Se pueden saltar pasos
- Estado persistente
- UX clara para no SEOs

---

## USER STORIES — BULK

### US-08 · Bulk inteligente con diferenciación

**Como** SEO  
**Quiero** generar metas en bloque sin duplicados  
**Para** optimizar webs grandes rápidamente

**Comportamiento**
- Variantes de keyword por página
- Intención distinta por tipo de página
- Evita títulos repetidos

**DoD**
- No duplicados
- Cada página tiene rol semántico claro
- Preview antes de guardar

---

## Principios clave del plugin

- La IA asiste, no decide
- El humano valida siempre
- Inputs opcionales, nunca obligatorios
- Mejor SEO > más contexto, no más tokens
