(function () {
  if (!window.WPFastSetupYoastAi) return;

  const nonce = window.WPFastSetupYoastAi.nonce;
  const endpointPreview = window.WPFastSetupYoastAi.endpoint_preview || window.WPFastSetupYoastAi.endpointPreview;
  const endpointSave = window.WPFastSetupYoastAi.endpoint_save || window.WPFastSetupYoastAi.endpointSave;
  const endpointBulkPreview = window.WPFastSetupYoastAi.endpoint_bulk_preview || window.WPFastSetupYoastAi.endpointBulkPreview;
  const endpointBulkSave = window.WPFastSetupYoastAi.endpoint_bulk_save || window.WPFastSetupYoastAi.endpointBulkSave;
  const endpointAutofill = window.WPFastSetupYoastAi.endpoint_autofill || window.WPFastSetupYoastAi.endpointAutofill;
  const supportsBrowsing = !!window.WPFastSetupYoastAi.supports_browsing;
  const modelId = window.WPFastSetupYoastAi.model_id || '';

  if (!endpointPreview) {
    console.error('[WP Fast Setup Yoast AI] endpoint_preview no definido');
    return;
  }

  function getPostId() {
    try {
      if (window.elementor && elementor.config?.document?.id) return parseInt(elementor.config.document.id, 10);
    } catch (e) {}
    try {
      const url = new URL(window.location.href);
      const p = url.searchParams.get('post') || url.searchParams.get('post_id') || url.searchParams.get('id');
      return p ? parseInt(p, 10) : null;
    } catch (e) {}
    return null;
  }

  function createUI() {
    const wrap = document.createElement('div');
    wrap.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:999999;max-width:390px;font-family:inherit;';

    const card = document.createElement('div');
    card.style.cssText = 'background:#fff;border:1px solid rgba(0,0,0,.12);border-radius:12px;padding:12px;box-shadow:0 6px 18px rgba(0,0,0,.14);';

    const title = document.createElement('div');
    title.textContent = 'Yoast AI (WP Fast Setup)';
    title.style.cssText = 'font-weight:800;margin-bottom:8px;';

    const kw = document.createElement('input');
    kw.placeholder = 'Keyword objetivo (esta página)';
    kw.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;margin-bottom:8px;';

    const extra = document.createElement('textarea');
    extra.placeholder = 'Contexto extra (esta página)';
    extra.rows = 3;
    extra.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:10px;';

    const advancedToggleWrap = document.createElement('label');
    advancedToggleWrap.style.cssText = 'display:flex;gap:8px;align-items:center;margin-bottom:10px;font-size:13px;';
    const advancedToggle = document.createElement('input');
    advancedToggle.type = 'checkbox';
    const advancedToggleTxt = document.createElement('span');
    advancedToggleTxt.textContent = 'Modo avanzado (opcional)';
    advancedToggleWrap.appendChild(advancedToggle);
    advancedToggleWrap.appendChild(advancedToggleTxt);

    const advancedFields = document.createElement('div');
    advancedFields.style.cssText = 'display:none;';

    const competitors = document.createElement('textarea');
    competitors.placeholder = 'URLs de competidores (1 por línea)';
    competitors.rows = 3;
    competitors.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:8px;';

    const referenceTitles = document.createElement('textarea');
    referenceTitles.placeholder = 'Meta titles de referencia (1 por línea)';
    referenceTitles.rows = 3;
    referenceTitles.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:8px;';

    const referenceDescriptions = document.createElement('textarea');
    referenceDescriptions.placeholder = 'Meta descriptions de referencia (1 por línea)';
    referenceDescriptions.rows = 3;
    referenceDescriptions.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:8px;';

    const valueProp = document.createElement('textarea');
    valueProp.placeholder = 'Propuesta de valor diferencial';
    valueProp.rows = 2;
    valueProp.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:8px;';

    const pageIntent = document.createElement('input');
    pageIntent.placeholder = 'Objetivo / intención por defecto (auto)';
    pageIntent.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;margin-bottom:8px;';

    const browsingWrap = document.createElement('label');
    browsingWrap.style.cssText = 'display:flex;gap:8px;align-items:center;margin-bottom:8px;font-size:12px;';
    const browsingInput = document.createElement('input');
    browsingInput.type = 'checkbox';
    browsingInput.disabled = !supportsBrowsing;
    const browsingTxt = document.createElement('span');
    browsingTxt.textContent = 'Usar browsing del modelo (si está disponible)';
    browsingWrap.appendChild(browsingInput);
    browsingWrap.appendChild(browsingTxt);

    const autofillBtn = document.createElement('button');
    autofillBtn.type = 'button';
    autofillBtn.textContent = 'Autorrellenar con IA';
    autofillBtn.style.cssText = 'width:100%;background:#f6f7f7;color:#1d2327;border:1px solid rgba(0,0,0,.2);border-radius:10px;padding:8px 12px;cursor:pointer;font-weight:700;margin-bottom:8px;';

    const autofillNote = document.createElement('div');
    autofillNote.style.cssText = 'margin-bottom:8px;font-size:12px;color:#646970;white-space:pre-wrap;';


    advancedFields.appendChild(competitors);
    advancedFields.appendChild(referenceTitles);
    advancedFields.appendChild(referenceDescriptions);
    advancedFields.appendChild(valueProp);
    advancedFields.appendChild(pageIntent);
    if (supportsBrowsing) {
      advancedFields.appendChild(browsingWrap);
    }
    advancedFields.appendChild(autofillBtn);
    advancedFields.appendChild(autofillNote);

    const btnSingle = document.createElement('button');
    btnSingle.type = 'button';
    btnSingle.textContent = 'Previsualizar (esta página)';
    btnSingle.style.cssText = 'width:100%;background:#2271b1;color:#fff;border:none;border-radius:10px;padding:10px 12px;cursor:pointer;font-weight:800;margin-bottom:8px;';

    const btnSaveSingle = document.createElement('button');
    btnSaveSingle.type = 'button';
    btnSaveSingle.textContent = 'Guardar en Yoast';
    btnSaveSingle.disabled = true;
    btnSaveSingle.style.cssText = 'width:100%;background:#1d2327;color:#fff;border:none;border-radius:10px;padding:10px 12px;cursor:pointer;font-weight:800;margin-bottom:8px;';

    const sep = document.createElement('div');
    sep.style.cssText = 'height:1px;background:rgba(0,0,0,.1);margin:10px 0;';

    const bulkKeyword = document.createElement('input');
    bulkKeyword.placeholder = 'Frase clave objetivo (base) - todas';
    bulkKeyword.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;margin-bottom:8px;';

    const bulkCtx = document.createElement('textarea');
    bulkCtx.placeholder = 'Contexto global (todas las páginas). Ej: Bernadi Cabanellas (Mallorca), jardinero…';
    bulkCtx.rows = 3;
    bulkCtx.style.cssText = 'width:100%;padding:8px 10px;border:1px solid rgba(0,0,0,.2);border-radius:10px;resize:vertical;margin-bottom:8px;';

    const overwriteWrap = document.createElement('label');
    overwriteWrap.style.cssText = 'display:flex;gap:8px;align-items:center;margin-bottom:10px;font-size:13px;';
    const overwrite = document.createElement('input');
    overwrite.type = 'checkbox';
    overwrite.checked = true;
    const overwriteTxt = document.createElement('span');
    overwriteTxt.textContent = 'Sobrescribir existentes';
    overwriteWrap.appendChild(overwrite);
    overwriteWrap.appendChild(overwriteTxt);

    const btnBulk = document.createElement('button');
    btnBulk.type = 'button';
    btnBulk.textContent = 'Previsualizar (TODAS las páginas)';
    btnBulk.style.cssText = 'width:100%;background:#1d2327;color:#fff;border:none;border-radius:10px;padding:10px 12px;cursor:pointer;font-weight:800;';

    const btnSaveBulk = document.createElement('button');
    btnSaveBulk.type = 'button';
    btnSaveBulk.textContent = 'Guardar en Yoast';
    btnSaveBulk.disabled = true;
    btnSaveBulk.style.cssText = 'width:100%;background:#2271b1;color:#fff;border:none;border-radius:10px;padding:10px 12px;cursor:pointer;font-weight:800;margin-top:8px;';

    const msg = document.createElement('div');
    msg.style.cssText = 'margin-top:10px;padding:10px 12px;border-radius:10px;display:none;border:1px solid rgba(0,0,0,.1);line-height:1.35;';

    function show(text, kind) {
      msg.style.display = 'block';
      msg.textContent = text;
      msg.style.borderLeft = '5px solid ' + (kind === 'ok' ? '#00a32a' : kind === 'warn' ? '#dba617' : '#d63638');
    }

    async function postJson(url, payload) {
      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
        body: JSON.stringify(payload),
      });
      let data = null;
      try {
        data = await res.json();
      } catch (e) {
        throw new Error('Respuesta no JSON (¿caché/403?).');
      }
      if (!res.ok) throw new Error(data?.error || 'Error desconocido');
      return data;
    }

    let lastSinglePreview = null;
    let lastBulkPreview = null;

    function getAdvancedPayload() {
      return {
        advanced_mode: !!advancedToggle.checked,
        competitors_urls: competitors.value || '',
        reference_titles: referenceTitles.value || '',
        reference_descriptions: referenceDescriptions.value || '',
        value_proposition: valueProp.value || '',
        page_intent_default: pageIntent.value || 'auto'
      };
    }

    function buildAutofillNote(suggestions) {
      const lines = [];
      const competitorsList = Array.isArray(suggestions?.competitors_urls) ? suggestions.competitors_urls : [];
      const titlesList = Array.isArray(suggestions?.reference_titles) ? suggestions.reference_titles : [];
      const descriptionsList = Array.isArray(suggestions?.reference_descriptions) ? suggestions.reference_descriptions : [];
      const intent = suggestions?.page_intent_default || '';
      const valuePropNote = suggestions?.value_proposition || '';

      if (competitorsList.length) {
        lines.push('Competidores sugeridos:');
        competitorsList.forEach(url => {
          if (url) {
            lines.push(`- ${url}`);
          }
        });
      }

      if (titlesList.length) {
        lines.push('Meta titles de referencia:');
        titlesList.slice(0, 6).forEach(title => {
          if (title) {
            lines.push(`- ${title}`);
          }
        });
      }

      if (descriptionsList.length) {
        lines.push('Meta descriptions de referencia:');
        descriptionsList.slice(0, 6).forEach(desc => {
          if (desc) {
            lines.push(`- ${desc}`);
          }
        });
      }

      if (valuePropNote) {
        lines.push(`Propuesta de valor: ${valuePropNote}`);
      }

      if (intent) {
        lines.push(`Intención por defecto: ${intent}`);
      }

      if (suggestions?.notes) {
        lines.push(`Notas: ${suggestions.notes}`);
      }

      return lines.join('\n');
    }

    advancedToggle.addEventListener('change', () => {
      advancedFields.style.display = advancedToggle.checked ? 'block' : 'none';
    });

    autofillBtn.addEventListener('click', async () => {
      if (!endpointAutofill) return show('No se encontró endpoint de autorrellenado.', 'err');

      const hasExisting = [competitors, referenceTitles, referenceDescriptions, valueProp, pageIntent].some(field => field && field.value && field.value.trim() !== '');
      if (hasExisting) {
        const ok = window.confirm('Esto reemplazará los valores actuales de los campos avanzados. ¿Continuar?');
        if (!ok) return;
      }

      autofillBtn.disabled = true;
      autofillBtn.style.opacity = '0.7';
      autofillNote.textContent = 'Autorrellenando con IA…';

      try {
        const data = await postJson(endpointAutofill, {
          bulk_keyword: bulkKeyword.value || '',
          global_context: bulkCtx.value || '',
          use_browsing: !!(supportsBrowsing && browsingInput && browsingInput.checked),
          model_id: modelId || ''
        });

        const suggestions = data?.suggestions || {};
        const competitorsList = Array.isArray(suggestions.competitors_urls) ? suggestions.competitors_urls : [];
        const titlesList = Array.isArray(suggestions.reference_titles) ? suggestions.reference_titles : [];
        const descriptionsList = Array.isArray(suggestions.reference_descriptions) ? suggestions.reference_descriptions : [];

        competitors.value = competitorsList.filter(Boolean).join('\n');
        referenceTitles.value = titlesList.filter(Boolean).join('\n');
        referenceDescriptions.value = descriptionsList.filter(Boolean).join('\n');
        valueProp.value = suggestions.value_proposition || '';
        pageIntent.value = suggestions.page_intent_default || 'auto';

        autofillNote.textContent = buildAutofillNote(suggestions) || 'Sugerencias listas. Revisa y edita.';
      } catch (e) {
        autofillNote.textContent = 'Error: ' + (e.message || e);
      } finally {
        autofillBtn.disabled = false;
        autofillBtn.style.opacity = '1';
      }
    });

    btnSingle.addEventListener('click', async () => {
      const postId = getPostId();
      if (!postId) return show('No pude detectar el ID del documento.', 'err');

      btnSingle.disabled = true;
      btnSingle.style.opacity = '0.7';
      show('Generando SEO para esta página…', 'warn');

      try {
        const data = await postJson(endpointPreview, {
          post_id: postId,
          keyword: kw.value || '',
          extra_context: extra.value || '',
          ...getAdvancedPayload()
        });
        lastSinglePreview = data?.preview || null;
        if (lastSinglePreview) {
          btnSaveSingle.disabled = false;
          show('Previsualización lista. Revisa y guarda si estás conforme.', 'ok');
        } else {
          show('No se pudo generar previsualización.', 'err');
        }
      } catch (e) {
        show('Error: ' + (e.message || e), 'err');
      } finally {
        btnSingle.disabled = false;
        btnSingle.style.opacity = '1';
      }
    });

    btnSaveSingle.addEventListener('click', async () => {
      if (!endpointSave) return show('No se encontró endpoint de guardado.', 'err');
      if (!lastSinglePreview) return show('Primero genera la previsualización.', 'err');

      btnSaveSingle.disabled = true;
      btnSaveSingle.style.opacity = '0.7';
      show('Guardando en Yoast…', 'warn');

      try {
        await postJson(endpointSave, {
          post_id: lastSinglePreview.post_id,
          seo_title: lastSinglePreview.seo_title,
          meta_description: lastSinglePreview.meta_description,
          focus_keyphrase: lastSinglePreview.focus_keyphrase
        });
        show('Guardado en Yoast. Si no lo ves, recarga.', 'ok');
      } catch (e) {
        show('Error: ' + (e.message || e), 'err');
      } finally {
        btnSaveSingle.disabled = false;
        btnSaveSingle.style.opacity = '1';
      }
    });

    btnBulk.addEventListener('click', async () => {
      if (!endpointBulkPreview) return show('No se encontró endpoint de previsualización masiva.', 'err');

      const ok = window.confirm('¿Generar SEO para TODAS las páginas? Puede tardar un poco si hay muchas.');
      if (!ok) return;

      btnBulk.disabled = true;
      btnBulk.style.opacity = '0.7';
      show('Generando SEO para todas las páginas… (se hace en lotes)', 'warn');

      try {
        const data = await postJson(endpointBulkPreview, {
          bulk_keyword: bulkKeyword.value || '',
          global_context: bulkCtx.value || '',
          overwrite: !!overwrite.checked,
          ...getAdvancedPayload()
        });
        lastBulkPreview = data?.preview || [];
        btnSaveBulk.disabled = !lastBulkPreview.length;
        show(`Previsualización lista ✅ (${lastBulkPreview.length} páginas)`, 'ok');
      } catch (e) {
        show('Error: ' + (e.message || e), 'err');
      } finally {
        btnBulk.disabled = false;
        btnBulk.style.opacity = '1';
      }
    });

    btnSaveBulk.addEventListener('click', async () => {
      if (!endpointBulkSave) return show('No se encontró endpoint de guardado masivo.', 'err');
      if (!Array.isArray(lastBulkPreview) || !lastBulkPreview.length) return show('Primero genera la previsualización.', 'err');

      btnSaveBulk.disabled = true;
      btnSaveBulk.style.opacity = '0.7';
      show('Guardando metas en bloque…', 'warn');

      try {
        await postJson(endpointBulkSave, {
          pages: lastBulkPreview.map(row => ({
            post_id: row.post_id,
            seo_title: row.seo_title,
            meta_description: row.meta_description,
            focus_keyphrase: row.focus_keyphrase
          }))
        });
        show('Guardado ✅', 'ok');
      } catch (e) {
        show('Error: ' + (e.message || e), 'err');
      } finally {
        btnSaveBulk.disabled = false;
        btnSaveBulk.style.opacity = '1';
      }
    });

    card.appendChild(title);
    card.appendChild(kw);
    card.appendChild(extra);
    card.appendChild(advancedToggleWrap);
    card.appendChild(advancedFields);
    card.appendChild(btnSingle);
    card.appendChild(btnSaveSingle);
    card.appendChild(sep);
    card.appendChild(bulkKeyword);
    card.appendChild(bulkCtx);
    card.appendChild(overwriteWrap);
    card.appendChild(btnBulk);
    card.appendChild(btnSaveBulk);
    card.appendChild(msg);
    wrap.appendChild(card);
    document.body.appendChild(wrap);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', createUI);
  else createUI();
})();
