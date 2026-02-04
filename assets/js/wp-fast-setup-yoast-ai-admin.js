(function () {
  if (!window.WPFastSetupYoastAi) return;

  const nonce = window.WPFastSetupYoastAi.nonce;
  const endpointPreview = window.WPFastSetupYoastAi.endpoint_preview || window.WPFastSetupYoastAi.endpointPreview;
  const endpointSave = window.WPFastSetupYoastAi.endpoint_save || window.WPFastSetupYoastAi.endpointSave;
  const endpointBulkPreview = window.WPFastSetupYoastAi.endpoint_bulk_preview || window.WPFastSetupYoastAi.endpointBulkPreview;
  const endpointBulkSave = window.WPFastSetupYoastAi.endpoint_bulk_save || window.WPFastSetupYoastAi.endpointBulkSave;
  const endpointAutofill = window.WPFastSetupYoastAi.endpoint_autofill || window.WPFastSetupYoastAi.endpointAutofill;

  if (!endpointPreview) {
    console.error('[WP Fast Setup Yoast AI] endpoint_preview no definido');
    return;
  }

  if (!(window.wp && wp.plugins && wp.editPost && wp.data && wp.element && wp.components)) return;

  const { registerPlugin } = wp.plugins;
  const { PluginDocumentSettingPanel } = wp.editPost;
  const { Button, Notice, TextControl, TextareaControl, CheckboxControl } = wp.components;
  const { useState } = wp.element;
  const { select } = wp.data;

  const Panel = () => {
    const [isBusy, setIsBusy] = useState(false);
    const [msg, setMsg] = useState(null);
    const [msgType, setMsgType] = useState('info');

    const [keyword, setKeyword] = useState('');
    const [extra, setExtra] = useState('');

    const [bulkKeyword, setBulkKeyword] = useState('');
    const [bulkContext, setBulkContext] = useState('');
    const [overwrite, setOverwrite] = useState(true);
    const [advancedEnabled, setAdvancedEnabled] = useState(false);
    const [competitors, setCompetitors] = useState('');
    const [referenceTitle, setReferenceTitle] = useState('');
    const [referenceDescription, setReferenceDescription] = useState('');
    const [siteSlugs, setSiteSlugs] = useState('');
    const [valueProp, setValueProp] = useState('');
    const [pageIntent, setPageIntent] = useState('');

    const postId = select('core/editor')?.getCurrentPostId?.();

    const [previewData, setPreviewData] = useState(null);
    const [bulkPreviewData, setBulkPreviewData] = useState(null);
    const [autofillNote, setAutofillNote] = useState('');
    const [autofillBusy, setAutofillBusy] = useState(false);

    const runSinglePreview = async () => {
      setIsBusy(true);
      setMsg('Generando previsualización…');
      setMsgType('info');

      try {
        const res = await fetch(endpointPreview, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
          body: JSON.stringify({
            post_id: postId,
            keyword: keyword || '',
            extra_context: extra || '',
            advanced_mode: !!advancedEnabled,
            competitors: competitors || '',
            reference_title: referenceTitle || '',
            reference_description: referenceDescription || '',
            site_slugs: siteSlugs || '',
            value_prop: valueProp || '',
            page_intent: pageIntent || ''
          }),
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data?.error || 'Error desconocido');

        setPreviewData(data?.preview || null);
        setMsg('Previsualización lista. Revisa y guarda si estás conforme.');
        setMsgType('success');
      } catch (e) {
        setMsg('Error: ' + (e.message || e));
        setMsgType('error');
      } finally {
        setIsBusy(false);
      }
    };

    const runSingleSave = async () => {
      if (!endpointSave) {
        setMsg('No se encontró endpoint de guardado.');
        setMsgType('error');
        return;
      }
      if (!previewData) {
        setMsg('Primero genera la previsualización.');
        setMsgType('warning');
        return;
      }

      setIsBusy(true);
      setMsg('Guardando en Yoast…');
      setMsgType('info');

      try {
        const res = await fetch(endpointSave, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
          body: JSON.stringify({
            post_id: previewData.post_id,
            seo_title: previewData.seo_title,
            meta_description: previewData.meta_description,
            focus_keyphrase: previewData.focus_keyphrase
          })
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data?.error || 'Error desconocido');

        setMsg('Guardado en Yoast. (Si no actualiza, recarga).');
        setMsgType('success');
      } catch (e) {
        setMsg('Error: ' + (e.message || e));
        setMsgType('error');
      } finally {
        setIsBusy(false);
      }
    };

    const runBulkPreview = async () => {
      if (!endpointBulkPreview) {
        setMsg('No se encontró endpoint de previsualización masiva.');
        setMsgType('error');
        return;
      }

      setIsBusy(true);
      setMsg('Generando SEO para TODAS las páginas… (se hace en lotes)');
      setMsgType('info');

      try {
        const res = await fetch(endpointBulkPreview, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
          body: JSON.stringify({
            bulk_keyword: bulkKeyword || '',
            global_context: bulkContext || '',
            overwrite: !!overwrite,
            advanced_mode: !!advancedEnabled,
            competitors: competitors || '',
            reference_title: referenceTitle || '',
            reference_description: referenceDescription || '',
            site_slugs: siteSlugs || '',
            value_prop: valueProp || '',
            page_intent: pageIntent || ''
          }),
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data?.error || 'Error desconocido');

        setBulkPreviewData(data?.preview || null);
        setMsg(`Previsualización lista ✅ (${(data?.preview || []).length} páginas)`);
        setMsgType('success');
      } catch (e) {
        setMsg('Error: ' + (e.message || e));
        setMsgType('error');
      } finally {
        setIsBusy(false);
      }
    };

    const runBulkSave = async () => {
      if (!endpointBulkSave) {
        setMsg('No se encontró endpoint de guardado masivo.');
        setMsgType('error');
        return;
      }
      if (!bulkPreviewData || !Array.isArray(bulkPreviewData) || !bulkPreviewData.length) {
        setMsg('Primero genera la previsualización masiva.');
        setMsgType('warning');
        return;
      }

      setIsBusy(true);
      setMsg('Guardando metas en bloque…');
      setMsgType('info');

      try {
        const res = await fetch(endpointBulkSave, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
          body: JSON.stringify({
            pages: bulkPreviewData.map(row => ({
              post_id: row.post_id,
              seo_title: row.seo_title,
              meta_description: row.meta_description,
              focus_keyphrase: row.focus_keyphrase
            }))
          })
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data?.error || 'Error desconocido');

        setMsg(`Guardado ✅ ${data.saved_count} páginas`);
        setMsgType('success');
      } catch (e) {
        setMsg('Error: ' + (e.message || e));
        setMsgType('error');
      } finally {
        setIsBusy(false);
      }
    };

    const buildAutofillNote = (suggestions) => {
      const lines = [];
      const competitorsList = Array.isArray(suggestions?.competitors) ? suggestions.competitors : [];
      const slugsList = Array.isArray(suggestions?.site_slugs) ? suggestions.site_slugs : [];
      const intent = suggestions?.page_intent || {};

      if (competitorsList.length) {
        lines.push('Competidores sugeridos:');
        competitorsList.forEach(item => {
          if (item?.url) {
            lines.push(`- ${item.url}${item.reason ? ' — ' + item.reason : ''}`);
          }
        });
      }

      if (intent?.value) {
        lines.push(`Intención: ${intent.value}${intent.reason ? ' — ' + intent.reason : ''}`);
      }

      if (slugsList.length) {
        lines.push('Slugs sugeridos:');
        slugsList.forEach(item => {
          if (item?.slug) {
            lines.push(`- ${item.slug}${item.reason ? ' — ' + item.reason : ''}`);
          }
        });
      }

      if (suggestions?.note) {
        lines.push(`Nota: ${suggestions.note}`);
      }

      return lines.join('\n');
    };

    const runAutofill = async () => {
      if (!endpointAutofill) {
        setMsg('No se encontró endpoint de autorrellenado.');
        setMsgType('error');
        return;
      }

      const hasExisting = [competitors, siteSlugs, pageIntent].some(value => (value || '').trim() !== '');
      if (hasExisting) {
        const ok = window.confirm('Esto reemplazará los valores actuales de los campos avanzados. ¿Continuar?');
        if (!ok) return;
      }

      setAutofillBusy(true);
      setAutofillNote('Autorrellenando con IA…');

      try {
        const res = await fetch(endpointAutofill, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': nonce },
          body: JSON.stringify({
            post_id: postId,
            keyword: keyword || '',
            extra_context: extra || ''
          }),
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data?.error || 'Error desconocido');

        const suggestions = data?.suggestions || {};
        const competitorsList = Array.isArray(suggestions.competitors) ? suggestions.competitors : [];
        const slugsList = Array.isArray(suggestions.site_slugs) ? suggestions.site_slugs : [];
        const intent = suggestions.page_intent || {};

        setCompetitors(competitorsList.map(item => item.url).filter(Boolean).join('\n'));
        setSiteSlugs(slugsList.map(item => item.slug).filter(Boolean).join('\n'));
        setPageIntent(intent.value || '');

        setAutofillNote(buildAutofillNote(suggestions) || 'Sugerencias listas. Revisa y edita.');
      } catch (e) {
        setAutofillNote('Error: ' + (e.message || e));
      } finally {
        setAutofillBusy(false);
      }
    };

    return wp.element.createElement(
      PluginDocumentSettingPanel,
      { name: 'wp-fast-setup-yoast-ai', title: 'Yoast AI (WP Fast Setup)' },
      msg ? wp.element.createElement(Notice, { status: msgType, isDismissible: true }, msg) : null,

      wp.element.createElement(TextControl, {
        label: 'Keyword objetivo (esta página)',
        value: keyword,
        onChange: setKeyword,
      }),
      wp.element.createElement(TextareaControl, {
        label: 'Contexto extra (esta página)',
        value: extra,
        onChange: setExtra,
      }),
      wp.element.createElement(CheckboxControl, {
        label: 'Modo avanzado (opcional)',
        checked: advancedEnabled,
        onChange: setAdvancedEnabled,
      }),
      advancedEnabled ? wp.element.createElement(TextareaControl, {
        label: 'URLs de competidores',
        value: competitors,
        onChange: setCompetitors,
        help: 'Una URL por línea.'
      }) : null,
      advancedEnabled ? wp.element.createElement(TextControl, {
        label: 'Meta title de referencia',
        value: referenceTitle,
        onChange: setReferenceTitle,
      }) : null,
      advancedEnabled ? wp.element.createElement(TextareaControl, {
        label: 'Meta description de referencia',
        value: referenceDescription,
        onChange: setReferenceDescription,
      }) : null,
      advancedEnabled ? wp.element.createElement(TextareaControl, {
        label: 'Estructura del sitio (slugs)',
        value: siteSlugs,
        onChange: setSiteSlugs,
      }) : null,
      advancedEnabled ? wp.element.createElement(TextareaControl, {
        label: 'Propuesta de valor diferencial',
        value: valueProp,
        onChange: setValueProp,
      }) : null,
      advancedEnabled ? wp.element.createElement(TextareaControl, {
        label: 'Objetivo / intención de la página',
        value: pageIntent,
        onChange: setPageIntent,
      }) : null,
      advancedEnabled ? wp.element.createElement(
        Button,
        { isSecondary: true, isBusy: autofillBusy, disabled: isBusy || autofillBusy || !postId, onClick: runAutofill },
        'Autorrellenar con IA'
      ) : null,
      advancedEnabled && autofillNote ? wp.element.createElement('div', { style: { marginTop: '8px', whiteSpace: 'pre-wrap', fontSize: '12px', color: '#646970' } }, autofillNote) : null,
      wp.element.createElement(
        Button,
        { isPrimary: true, isBusy, disabled: !postId || isBusy, onClick: runSinglePreview },
        'Previsualizar (solo esta página)'
      ),
      wp.element.createElement(
        Button,
        { isSecondary: true, isBusy, disabled: !previewData || isBusy, onClick: runSingleSave, style: { marginTop: '8px' } },
        'Guardar en Yoast'
      ),
      previewData ? wp.element.createElement('div', { style: { marginTop: '10px', fontSize: '13px' } },
        wp.element.createElement('strong', null, 'Preview:'),
        wp.element.createElement('div', null, previewData.preview_title || previewData.seo_title || ''),
        wp.element.createElement('div', null, previewData.preview_description || previewData.meta_description || ''),
        wp.element.createElement('div', null, previewData.focus_keyphrase || '')
      ) : null,

      wp.element.createElement('hr', null),

      wp.element.createElement(TextControl, {
        label: 'Frase clave objetivo (base) - todas las páginas',
        value: bulkKeyword,
        onChange: setBulkKeyword,
        help: 'Ej: jardinería Mallorca (se adapta por página: contacto/servicios/…).',
      }),
      wp.element.createElement(TextareaControl, {
        label: 'Contexto global (todas las páginas)',
        value: bulkContext,
        onChange: setBulkContext,
        help: 'Ej: Bernadi Cabanellas (Mallorca), jardinero. Servicios: mantenimiento, poda…',
      }),
      wp.element.createElement(CheckboxControl, {
        label: 'Sobrescribir existentes',
        checked: overwrite,
        onChange: setOverwrite,
      }),
      wp.element.createElement(
        Button,
        { isSecondary: true, isBusy, disabled: isBusy, onClick: runBulkPreview },
        'Previsualizar (todas las páginas)'
      ),
      wp.element.createElement(
        Button,
        { isPrimary: true, isBusy, disabled: !bulkPreviewData || isBusy, onClick: runBulkSave, style: { marginTop: '8px' } },
        'Guardar en Yoast'
      )
    );
  };

  registerPlugin('wp-fast-setup-yoast-ai', { render: Panel });
})();
