<?php

/**
 * Yoast AI Filler integration for WP Fast Setup
 */
class WP_Fast_Setup_Yoast_AI
{
    const OPT_API_KEY = 'wp_fast_setup_yoast_ai_api_key';
    const OPT_MODEL   = 'wp_fast_setup_yoast_ai_model';
    const OPT_MODEL_BROWSING = 'wp_fast_setup_yoast_ai_model_supports_browsing';

    public static function get_available_models()
    {
        return array(
            'fast' => array(
                array('id' => 'gpt-4o-mini', 'label' => 'gpt-4o-mini', 'supports_browsing' => false),
            ),
            'pro' => array(
                array('id' => 'gpt-4.1-mini', 'label' => 'gpt-4.1-mini', 'supports_browsing' => false),
                array('id' => 'gpt-4.1', 'label' => 'gpt-4.1', 'supports_browsing' => false),
            ),
            'browsing' => array(
                array('id' => 'gpt-4o', 'label' => 'gpt-4o (browsing)', 'supports_browsing' => true),
            ),
        );
    }

    public static function get_model_supports_browsing($model_id)
    {
        $models = self::get_available_models();
        foreach ($models as $group) {
            foreach ($group as $model) {
                if (($model['id'] ?? '') === $model_id) {
                    return !empty($model['supports_browsing']);
                }
            }
        }
        return false;
    }

    public function __construct()
    {
        add_action('rest_api_init', array($this, 'register_rest'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_editor_assets'));
        add_action('elementor/editor/after_enqueue_scripts', array($this, 'enqueue_elementor_assets'));
        add_action('wp_ajax_wp_fast_setup_save_yoast_ai_settings', array($this, 'ajax_save_settings'));
    }

    private function yoast_available()
    {
        return class_exists('WPSEO_Meta') || defined('WPSEO_VERSION');
    }

    private function get_localize_data()
    {
        $model_id = get_option(self::OPT_MODEL, 'gpt-4o-mini') ?: 'gpt-4o-mini';
        $supports_browsing = self::get_model_supports_browsing($model_id);
        return array(
            'nonce' => wp_create_nonce('wp_rest'),
            'endpoint_single' => rest_url('wp-fast-setup/v1/yoast-ai/generate'),
            'endpoint_preview' => rest_url('wp-fast-setup/v1/yoast-ai/preview'),
            'endpoint_save' => rest_url('wp-fast-setup/v1/yoast-ai/save'),
            'endpoint_bulk' => rest_url('wp-fast-setup/v1/yoast-ai/bulk-generate'),
            'endpoint_bulk_preview' => rest_url('wp-fast-setup/v1/yoast-ai/bulk-preview'),
            'endpoint_bulk_save' => rest_url('wp-fast-setup/v1/yoast-ai/bulk-save'),
            'endpoint_autofill' => rest_url('wp-fast-setup/v1/yoast-ai/autofill'),
            'model_id' => $model_id,
            'supports_browsing' => $supports_browsing,
        );
    }

    public function enqueue_editor_assets($hook)
    {
        if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
            return;
        }

        if (!$this->yoast_available()) {
            return;
        }

        wp_enqueue_script(
            'wp-fast-setup-yoast-ai-admin',
            WP_FAST_SETUP_PLUGIN_URL . 'assets/js/wp-fast-setup-yoast-ai-admin.js',
            array('wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data'),
            WP_FAST_SETUP_VERSION,
            true
        );

        wp_localize_script('wp-fast-setup-yoast-ai-admin', 'WPFastSetupYoastAi', $this->get_localize_data());
    }

    public function enqueue_elementor_assets()
    {
        if (!$this->yoast_available()) {
            return;
        }

        wp_enqueue_script(
            'wp-fast-setup-yoast-ai-elementor',
            WP_FAST_SETUP_PLUGIN_URL . 'assets/js/wp-fast-setup-yoast-ai-elementor.js',
            array(),
            WP_FAST_SETUP_VERSION,
            true
        );

        wp_localize_script('wp-fast-setup-yoast-ai-elementor', 'WPFastSetupYoastAi', $this->get_localize_data());
    }

    public function ajax_save_settings()
    {
        $nonce_valid = false;
        if (isset($_POST['_wpnonce']) && wp_verify_nonce($_POST['_wpnonce'], 'wp_fast_setup_action')) {
            $nonce_valid = true;
        } elseif (isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'wp_fast_setup_action')) {
            $nonce_valid = true;
        } elseif (isset($_POST['wp_fast_setup_nonce_yoast_ai']) && wp_verify_nonce($_POST['wp_fast_setup_nonce_yoast_ai'], 'wp_fast_setup_action')) {
            $nonce_valid = true;
        }

        if (!$nonce_valid) {
            wp_send_json_error('Nonce inválido.');
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permisos insuficientes.');
        }

        $api_key = sanitize_text_field($_POST['yoast_ai_api_key'] ?? '');
        $model_select = sanitize_text_field($_POST['yoast_ai_model_select'] ?? 'gpt-4o-mini');
        $model_custom = sanitize_text_field($_POST['yoast_ai_model_custom'] ?? '');

        $model = $model_select;
        if ($model_select === 'custom' && $model_custom) {
            $model = $model_custom;
        }

        update_option(self::OPT_API_KEY, $api_key);
        update_option(self::OPT_MODEL, $model ?: 'gpt-4o-mini');
        update_option(self::OPT_MODEL_BROWSING, self::get_model_supports_browsing($model ?: 'gpt-4o-mini') ? '1' : '0');

        wp_send_json_success(array(
            'message' => 'Configuración guardada correctamente.',
            'api_key' => $api_key ? '***' : '',
            'model' => $model ?: 'gpt-4o-mini',
        ));
    }

    public function register_rest()
    {
        register_rest_route('wp-fast-setup/v1', '/yoast-ai/preview', array(
            'methods' => 'POST',
            'permission_callback' => function ($request) {
                $post_id = (int) $request->get_param('post_id');
                return $post_id > 0 && current_user_can('edit_post', $post_id);
            },
            'callback' => array($this, 'rest_preview'),
            'args' => array(
                'post_id' => array('required' => true),
                'keyword' => array('required' => false),
                'extra_context' => array('required' => false),
                'advanced_mode' => array('required' => false),
                'competitors_urls' => array('required' => false),
                'reference_titles' => array('required' => false),
                'reference_descriptions' => array('required' => false),
                'value_proposition' => array('required' => false),
                'page_intent_default' => array('required' => false),
                'competitors' => array('required' => false),
                'value_prop' => array('required' => false),
                'page_intent' => array('required' => false),
                'reference_title' => array('required' => false),
                'reference_description' => array('required' => false),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/generate', array(
            'methods' => 'POST',
            'permission_callback' => function ($request) {
                $post_id = (int) $request->get_param('post_id');
                return $post_id > 0 && current_user_can('edit_post', $post_id);
            },
            'callback' => array($this, 'rest_generate'),
            'args' => array(
                'post_id' => array('required' => true),
                'keyword' => array('required' => false),
                'extra_context' => array('required' => false),
                'advanced_mode' => array('required' => false),
                'competitors_urls' => array('required' => false),
                'reference_titles' => array('required' => false),
                'reference_descriptions' => array('required' => false),
                'value_proposition' => array('required' => false),
                'page_intent_default' => array('required' => false),
                'competitors' => array('required' => false),
                'value_prop' => array('required' => false),
                'page_intent' => array('required' => false),
                'reference_title' => array('required' => false),
                'reference_description' => array('required' => false),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/save', array(
            'methods' => 'POST',
            'permission_callback' => function ($request) {
                $post_id = (int) $request->get_param('post_id');
                return $post_id > 0 && current_user_can('edit_post', $post_id);
            },
            'callback' => array($this, 'rest_save'),
            'args' => array(
                'post_id' => array('required' => true),
                'seo_title' => array('required' => true),
                'meta_description' => array('required' => true),
                'focus_keyphrase' => array('required' => true),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/bulk-preview', array(
            'methods' => 'POST',
            'permission_callback' => function () {
                return current_user_can('manage_options');
            },
            'callback' => array($this, 'rest_bulk_preview'),
            'args' => array(
                'bulk_keyword' => array('required' => false),
                'global_context' => array('required' => false),
                'overwrite' => array('required' => false),
                'advanced_mode' => array('required' => false),
                'competitors_urls' => array('required' => false),
                'reference_titles' => array('required' => false),
                'reference_descriptions' => array('required' => false),
                'value_proposition' => array('required' => false),
                'page_intent_default' => array('required' => false),
                'competitors' => array('required' => false),
                'value_prop' => array('required' => false),
                'page_intent' => array('required' => false),
                'reference_title' => array('required' => false),
                'reference_description' => array('required' => false),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/bulk-generate', array(
            'methods' => 'POST',
            'permission_callback' => function () {
                return current_user_can('manage_options');
            },
            'callback' => array($this, 'rest_bulk_generate'),
            'args' => array(
                'bulk_keyword' => array('required' => false),
                'global_context' => array('required' => false),
                'overwrite' => array('required' => false),
                'advanced_mode' => array('required' => false),
                'competitors_urls' => array('required' => false),
                'reference_titles' => array('required' => false),
                'reference_descriptions' => array('required' => false),
                'value_proposition' => array('required' => false),
                'page_intent_default' => array('required' => false),
                'competitors' => array('required' => false),
                'value_prop' => array('required' => false),
                'page_intent' => array('required' => false),
                'reference_title' => array('required' => false),
                'reference_description' => array('required' => false),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/bulk-save', array(
            'methods' => 'POST',
            'permission_callback' => function () {
                return current_user_can('manage_options');
            },
            'callback' => array($this, 'rest_bulk_save'),
            'args' => array(
                'pages' => array('required' => true),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/autofill', array(
            'methods' => 'POST',
            'permission_callback' => function () {
                return current_user_can('manage_options');
            },
            'callback' => array($this, 'rest_advanced_autofill'),
            'args' => array(
                'bulk_keyword' => array('required' => false),
                'global_context' => array('required' => false),
                'use_browsing' => array('required' => false),
                'model_id' => array('required' => false),
            )
        ));

        register_rest_route('wp-fast-setup/v1', '/yoast-ai/advanced-autofill', array(
            'methods' => 'POST',
            'permission_callback' => function () {
                return current_user_can('manage_options');
            },
            'callback' => array($this, 'rest_advanced_autofill'),
            'args' => array(
                'bulk_keyword' => array('required' => false),
                'global_context' => array('required' => false),
                'use_browsing' => array('required' => false),
                'model_id' => array('required' => false),
            )
        ));
    }

    private function get_primary_category_name($post_id)
    {
        $primary = '';
        if (class_exists('WPSEO_Primary_Term')) {
            $primary_term = new WPSEO_Primary_Term('category', $post_id);
            $primary_id = $primary_term->get_primary_term();
            if ($primary_id && !is_wp_error($primary_id)) {
                $term = get_term((int) $primary_id, 'category');
                if ($term && !is_wp_error($term)) {
                    $primary = $term->name;
                }
            }
        }

        if (!$primary) {
            $terms = get_the_terms($post_id, 'category');
            if (!empty($terms) && !is_wp_error($terms)) {
                $primary = $terms[0]->name ?? '';
            }
        }

        return wp_strip_all_tags($primary);
    }

    private function apply_yoast_variables($text, $post_id, $site_name)
    {
        $title = wp_strip_all_tags(get_the_title($post_id));
        $primary_category = $this->get_primary_category_name($post_id);
        $replacements = array(
            '%%sitename%%' => $site_name,
            '%%sep%%' => ' - ',
            '%%title%%' => $title,
            '%%page%%' => '',
            '%%primary_category%%' => $primary_category,
        );

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }

    private function format_preview($post_id, $seo_title, $metadesc, $focuskw)
    {
        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $yoast_active = $this->yoast_available();

        $preview_title = $yoast_active ? $seo_title : $this->apply_yoast_variables($seo_title, $post_id, $site_name);
        $preview_desc = $yoast_active ? $metadesc : $this->apply_yoast_variables($metadesc, $post_id, $site_name);

        return array(
            'post_id' => $post_id,
            'page_title' => wp_strip_all_tags(get_the_title($post_id)),
            'seo_title' => $seo_title,
            'meta_description' => $metadesc,
            'focus_keyphrase' => $focuskw,
            'preview_title' => $preview_title,
            'preview_description' => $preview_desc,
            'title_length' => function_exists('mb_strlen') ? mb_strlen($preview_title) : strlen($preview_title),
            'description_length' => function_exists('mb_strlen') ? mb_strlen($preview_desc) : strlen($preview_desc),
            'yoast_active' => $yoast_active,
        );
    }

    private function get_advanced_from_request(WP_REST_Request $request)
    {
        $lines_from_text = static function ($value) {
            $raw = trim((string) $value);
            if ($raw === '') {
                return array();
            }
            $lines = preg_split('/\r\n|\r|\n/', $raw);
            $lines = array_map('trim', $lines);
            $lines = array_filter($lines, static function ($line) {
                return $line !== '';
            });
            return array_values($lines);
        };

        $reference_titles = $request->get_param('reference_titles');
        if ($reference_titles === null || $reference_titles === '') {
            $reference_titles = $request->get_param('reference_title');
        }

        $reference_descriptions = $request->get_param('reference_descriptions');
        if ($reference_descriptions === null || $reference_descriptions === '') {
            $reference_descriptions = $request->get_param('reference_description');
        }

        $competitors_urls = $request->get_param('competitors_urls');
        if ($competitors_urls === null || $competitors_urls === '') {
            $competitors_urls = $request->get_param('competitors');
        }

        $value_prop = $request->get_param('value_proposition');
        if ($value_prop === null || $value_prop === '') {
            $value_prop = $request->get_param('value_prop');
        }

        $page_intent_default = $request->get_param('page_intent_default');
        if ($page_intent_default === null || $page_intent_default === '') {
            $page_intent_default = $request->get_param('page_intent');
        }

        return array(
            'enabled' => (bool) $request->get_param('advanced_mode'),
            'competitors_urls' => $lines_from_text($competitors_urls),
            'reference_titles' => $lines_from_text($reference_titles),
            'reference_descriptions' => $lines_from_text($reference_descriptions),
            'value_proposition' => sanitize_textarea_field((string) $value_prop),
            'page_intent_default' => sanitize_text_field((string) $page_intent_default),
        );
    }

    private function build_advanced_prompt_block($advanced)
    {
        if (empty($advanced['enabled'])) {
            return '';
        }

        $parts = array();
        $parts[] = "Usa este contexto para diferenciar el CTR sin copiar literal.";
        if (!empty($advanced['competitors_urls'])) {
            $parts[] = "Competidores (URLs):\n- " . implode("\n- ", $advanced['competitors_urls']);
        }
        if (!empty($advanced['reference_titles'])) {
            $parts[] = "Meta titles de referencia:\n- " . implode("\n- ", $advanced['reference_titles']);
        }
        if (!empty($advanced['reference_descriptions'])) {
            $parts[] = "Meta descriptions de referencia:\n- " . implode("\n- ", $advanced['reference_descriptions']);
        }
        if (!empty($advanced['value_proposition'])) {
            $parts[] = "Propuesta de valor diferencial:\n" . $advanced['value_proposition'];
        }
        if (!empty($advanced['page_intent_default']) && $advanced['page_intent_default'] !== 'auto') {
            $parts[] = "Objetivo / intención por defecto:\n" . $advanced['page_intent_default'];
        }

        $block = "MODO AVANZADO (opcional):\n" . implode("\n\n", $parts) . "\n\n";

        return $block;
    }

    private function build_competition_prompt_block($advanced)
    {
        if (empty($advanced['enabled']) || empty($advanced['competitors_urls'])) {
            return '';
        }

        return "COMPETENCIA:\n"
            . "- Hay URLs de competidores como referencia. Detecta patrones comunes (beneficios, formatos, tono) pero NO copies literal.\n"
            . "- Diferencia el enfoque y el tono de nuestra marca para mejorar CTR.\n"
            . "- Evita títulos genéricos y promesas no verificables.\n\n";
    }

    private function get_pages_for_autofill()
    {
        $pages = get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC',
        ));

        $items = array();
        foreach ($pages as $page) {
            $items[] = array(
                'title' => wp_strip_all_tags($page->post_title),
                'slug' => $page->post_name,
                'role_guess' => $this->guess_page_role($page->post_title, $page->post_name),
            );
        }

        return $items;
    }

    private function build_autofill_prompt($bulk_keyword, $global_context, $use_browsing)
    {
        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $site_url = home_url();
        $lang = get_bloginfo('language');

        $kw_line = !empty($bulk_keyword) ? "Frase clave base: {$bulk_keyword}\n" : "Frase clave base: (no proporcionada)\n";
        $global_line = !empty($global_context) ? "Contexto global del sitio (USAR TAL CUAL si hay nombre/ciudad):\n{$global_context}\n\n" : '';

        $browsing_rules = $use_browsing
            ? "BROWSING ACTIVADO:\n- Puedes usar navegación para buscar competidores y patrones SERP.\n- Si observas algo, indícalo como observado.\n"
            : "BROWSING DESACTIVADO:\n- NO afirmes que has encontrado datos. Haz sugerencias sectoriales y márcalas como hipótesis.\n";

        $pages = $this->get_pages_for_autofill();

        $user =
"Idioma del sitio: {$lang}
Marca/website: {$site_name}
URL del sitio: {$site_url}

{$kw_line}
{$global_line}
OBJETIVO: proponer sugerencias rápidas para campos avanzados. NO inventes datos factuales.

{$browsing_rules}
REGLAS:
- Competidores: devuelve 3–7 URLs plausibles. Si no hay suficiente contexto, devuelve array vacío.
- Meta titles/descriptions de referencia: 5–15 ejemplos cada uno.
- Propuesta de valor: 1–2 frases claras, sin claims no verificables.
- Intención por defecto: usa un enum simple o \"auto\".
- Explica brevemente cada sugerencia en notes.

PÁGINAS (JSON):
" . wp_json_encode($pages);

        return $user;
    }

    private function generate_single_meta($post_id, $keyword, $extra_context, $advanced = array())
    {
        $model = get_option(self::OPT_MODEL, 'gpt-4o-mini') ?: 'gpt-4o-mini';
        $post = get_post($post_id);
        if (!$post) {
            return array('error' => true, 'message' => 'Post no encontrado.');
        }

        $title = wp_strip_all_tags(get_the_title($post_id));
        $excerpt = wp_strip_all_tags(get_the_excerpt($post_id));
        $content = $this->clip(wp_strip_all_tags($post->post_content), 8000);

        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $lang = get_bloginfo('language');

        $system = 'Eres un especialista SEO senior. Devuelve SOLO JSON válido del esquema. Prioriza precisión: no inventes servicios, ubicaciones o claims.';

        $kw_line = !empty($keyword) ? "Palabra clave objetivo (úsala tal cual): {$keyword}\n" : "Palabra clave objetivo: (no proporcionada)\n";
        $extra_line = !empty($extra_context) ? "Contexto adicional del editor (USAR TAL CUAL si hay nombre/ciudad):\n{$extra_context}\n\n" : '';

        $advanced_block = $this->build_advanced_prompt_block($advanced);
        $competition_block = $this->build_competition_prompt_block($advanced);

        $user =
"Idioma del sitio: {$lang}
Marca/website: {$site_name}

{$kw_line}
OBJETIVO: maximizar relevancia y CTR, y ayudar a conseguir 'caritas verdes' en Yoast, SIN inventar datos.

REGLAS (muy importantes):
- focus_keyphrase: si el editor dio keyword, DEVUELVE EXACTAMENTE ESA keyword.
- Incluye la focus_keyphrase en el seo_title y en la meta_description de forma natural.
- Usa variables Yoast cuando sea posible: %%sitename%%, %%sep%%, %%title%%, %%page%%, %%primary_category%% (si aplica).
- seo_title: 50–60 caracteres, con intención clara.
- meta_description: 145–155 caracteres (evita que quede corta). Incluye beneficio + CTA suave.
- Si el contexto incluye un nombre (persona/negocio) o ciudad, intenta incluir uno de ellos en título o descripción sin spamear.
- No inventes: si no aparece en contenido/contexto, no lo menciones.

PROCESO (interno):
- Genera 5 opciones de título + 5 descripciones.
- Elige la mejor por: relevancia + CTR + longitudes + coherencia con el contenido.
- Devuelve solo la elegida.

    {$extra_line}{$advanced_block}{$competition_block}DATOS:
- Título: {$title}
- Extracto: {$excerpt}
- Contenido: {$content}
";

        $schema = array(
            'type' => 'object',
            'properties' => array(
                'seo_title' => array('type' => 'string'),
                'meta_description' => array('type' => 'string'),
                'focus_keyphrase' => array('type' => 'string'),
            ),
            'required' => array('seo_title', 'meta_description', 'focus_keyphrase'),
            'additionalProperties' => false,
        );

        $payload = array(
            'model' => $model,
            'input' => array(
                array('role' => 'system', 'content' => $system),
                array('role' => 'user', 'content' => $user),
            ),
            'text' => array(
                'format' => array(
                    'type' => 'json_schema',
                    'name' => 'yoast_meta',
                    'schema' => $schema,
                    'strict' => true,
                ),
            ),
        );

        $api_key = get_option(self::OPT_API_KEY, '');
        if (empty($api_key)) {
            return array('error' => true, 'message' => 'Falta OpenAI API Key en WP Fast Setup.');
        }

        $result = $this->openai_call($api_key, $payload);
        if ($result['error']) {
            return $result;
        }

        $json = $result['json'];
        $seo_title = sanitize_text_field($json['seo_title'] ?? '');
        $metadesc = sanitize_text_field($json['meta_description'] ?? '');
        $focuskw = sanitize_text_field($json['focus_keyphrase'] ?? '');

        if (!empty($keyword)) {
            $focuskw = $keyword;
        }

        $seo_title = $seo_title;
        $metadesc = $this->ensure_desc_length($metadesc, $site_name);
        $focuskw = $this->clip($focuskw, 120);

        return array(
            'error' => false,
            'seo_title' => $seo_title,
            'meta_description' => $metadesc,
            'focus_keyphrase' => $focuskw,
        );
    }

    private function generate_bulk_meta($bulk_keyword, $global_context, $overwrite, $advanced = array())
    {
        $model = get_option(self::OPT_MODEL, 'gpt-4o-mini') ?: 'gpt-4o-mini';
        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $lang = get_bloginfo('language');

        $pages = get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC',
        ));

        if (empty($pages)) {
            return array('error' => false, 'pages' => array(), 'note' => 'No hay páginas publicadas.');
        }

        $items = array();
        foreach ($pages as $p) {
            $pid = $p->ID;

            $existing_title = get_post_meta($pid, '_yoast_wpseo_title', true);
            $existing_desc = get_post_meta($pid, '_yoast_wpseo_metadesc', true);
            $existing_kw = get_post_meta($pid, '_yoast_wpseo_focuskw', true);

            if (!$overwrite && (!empty($existing_title) && !empty($existing_desc) && !empty($existing_kw))) {
                continue;
            }

            $title = wp_strip_all_tags(get_the_title($pid));
            $slug = $p->post_name;
            $role = $this->guess_page_role($title, $slug);
            $content = $this->clip(wp_strip_all_tags($p->post_content), 1500);

            $items[] = array(
                'post_id' => $pid,
                'title' => $title,
                'slug' => $slug,
                'role_guess' => $role,
                'content_hint' => $content,
            );
        }

        if (empty($items)) {
            return array('error' => false, 'pages' => array(), 'note' => 'Nada que generar (o ya estaban completos y no se permite sobrescribir).');
        }

        $batches = $this->split_into_batches($items, 14);
        $saved_all = array();
        $log = array();

        foreach ($batches as $bi => $batch) {
            $system = 'Eres un especialista SEO senior. Devuelve SOLO JSON válido del esquema. No repitas títulos ni descripciones entre páginas. No inventes información.';
            $ctx = !empty($global_context) ? "Contexto global (USAR TAL CUAL, especialmente nombre y ciudad si aparecen):\n{$global_context}\n\n" : '';
            $kw = !empty($bulk_keyword) ? "Frase clave base (USAR como base y adaptar por página): {$bulk_keyword}\n\n" : "Frase clave base: (no proporcionada)\n\n";

            $advanced_block = $this->build_advanced_prompt_block($advanced);
            $competition_block = $this->build_competition_prompt_block($advanced);

            $user = "Idioma del sitio: {$lang}\nMarca/website: {$site_name}\n\n"
                . $kw
                . $ctx
                . "OBJETIVO: maximizar relevancia y CTR y ayudar a conseguir 'caritas verdes' en Yoast para CADA página.\n"
                . "REGLAS DE CALIDAD (IMPORTANTES):\n"
                . "- Para cada página devuelve focus_keyphrase. Si hay frase clave base, CREA una variante por tipo de página (sin repetir exacto):\n"
                . "  * home: '{base}'\n"
                . "  * contact: 'contacto {base}'\n"
                . "  * services: 'servicios {base}' o '{base} servicios'\n"
                . "  * about/team/legal/blog: variante coherente (ej: 'equipo {base}', 'aviso legal {base}').\n"
                . "- Incluye la focus_keyphrase en el seo_title y en la meta_description de forma natural.\n"
                . "- Usa variables Yoast cuando sea posible: %%sitename%%, %%sep%%, %%title%%, %%page%%, %%primary_category%% (si aplica).\n"
                . "- seo_title: 50–60 caracteres.\n"
                . "- meta_description: 145–155 caracteres (NO corta). Beneficio + CTA suave.\n"
                . "- No uses textos genéricos: debe encajar con content_hint y con el title/slug.\n"
                . "- Si el contexto trae nombre y ciudad, menciona al menos UNO en páginas clave (home/services/contact) sin spamear.\n"
                . "- Si hay intención por defecto (no auto), aplícala y ajusta por role_guess.\n"
                . "- Evita repetir títulos/descripciones entre páginas.\n\n"
                . $advanced_block
                . $competition_block
                . "PÁGINAS (JSON):\n" . wp_json_encode($batch);

            $schema = array(
                'type' => 'object',
                'properties' => array(
                    'pages' => array(
                        'type' => 'array',
                        'items' => array(
                            'type' => 'object',
                            'properties' => array(
                                'post_id' => array('type' => 'integer'),
                                'seo_title' => array('type' => 'string'),
                                'meta_description' => array('type' => 'string'),
                                'focus_keyphrase' => array('type' => 'string'),
                            ),
                            'required' => array('post_id', 'seo_title', 'meta_description', 'focus_keyphrase'),
                            'additionalProperties' => false,
                        ),
                    ),
                ),
                'required' => array('pages'),
                'additionalProperties' => false,
            );

            $payload = array(
                'model' => $model,
                'input' => array(
                    array('role' => 'system', 'content' => $system),
                    array('role' => 'user', 'content' => $user),
                ),
                'text' => array(
                    'format' => array(
                        'type' => 'json_schema',
                        'name' => 'yoast_bulk',
                        'schema' => $schema,
                        'strict' => true,
                    ),
                ),
            );

            $api_key = get_option(self::OPT_API_KEY, '');
            if (empty($api_key)) {
                return array('error' => true, 'message' => 'Falta OpenAI API Key en WP Fast Setup.');
            }

            $result = $this->openai_call($api_key, $payload);
            if ($result['error']) {
                return array('error' => true, 'message' => 'Error en OpenAI (bulk)', 'detail' => $result, 'batch_index' => $bi);
            }

            $out = $result['json'];
            $pages_out = $out['pages'] ?? array();
            if (!is_array($pages_out)) {
                $pages_out = array();
            }

            $seen_titles = array();
            $seen_descs = array();

            foreach ($pages_out as $row) {
                $pid = (int) ($row['post_id'] ?? 0);
                if ($pid <= 0) {
                    continue;
                }

                $seo_title = sanitize_text_field($row['seo_title'] ?? '');
                $metadesc = sanitize_text_field($row['meta_description'] ?? '');
                $focuskw = $this->clip(sanitize_text_field($row['focus_keyphrase'] ?? ''), 120);

                if (!empty($bulk_keyword) && empty($focuskw)) {
                    $focuskw = $bulk_keyword;
                }

                $metadesc = $this->ensure_desc_length($metadesc, $site_name, $bulk_keyword ? ('Más info sobre ' . $bulk_keyword . '.') : '');

                if (isset($seen_titles[$seo_title])) {
                    $seo_title = $seo_title . ' | ' . $site_name;
                }
                if (isset($seen_descs[$metadesc])) {
                    $metadesc = $this->ensure_desc_length($metadesc . ' ' . $site_name, $site_name);
                }

                $seen_titles[$seo_title] = true;
                $seen_descs[$metadesc] = true;

                $saved_all[] = array(
                    'post_id' => $pid,
                    'seo_title' => $seo_title,
                    'meta_description' => $metadesc,
                    'focus_keyphrase' => $focuskw,
                );
            }

            $log[] = 'Lote ' . ($bi + 1) . '/' . count($batches) . ': generado ' . count($pages_out) . ' páginas.';
        }

        return array(
            'error' => false,
            'pages' => $saved_all,
            'batches' => count($batches),
            'log' => $log,
            'note' => $overwrite ? 'Sobrescribiendo activado.' : 'No sobrescribe si ya existía SEO completo.',
        );
    }

    private function clip($s, $max_chars)
    {
        $s = trim((string) $s);
        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            return (mb_strlen($s) > $max_chars) ? mb_substr($s, 0, $max_chars) : $s;
        }
        return (strlen($s) > $max_chars) ? substr($s, 0, $max_chars) : $s;
    }

    private function guess_page_role($title, $slug)
    {
        $t = function_exists('mb_strtolower') ? mb_strtolower($title . ' ' . $slug) : strtolower($title . ' ' . $slug);
        $map = array(
            'home' => array('inicio', 'home', 'principal', 'portada'),
            'contact' => array('contacto', 'contact', 'contáct', 'formular', 'llámanos'),
            'services' => array('servicios', 'service', 'tratamientos', 'soluciones', 'precios'),
            'about' => array('sobre', 'acerca', 'quienes', 'quiénes', 'nosotros', 'historia'),
            'team' => array('equipo', 'team', 'staff', 'profesionales'),
            'blog' => array('blog', 'artículos', 'noticias', 'novedades'),
            'legal' => array('aviso legal', 'privacidad', 'cookies', 'legal', 'condiciones', 'términos'),
        );
        foreach ($map as $role => $words) {
            foreach ($words as $w) {
                if (function_exists('mb_strpos')) {
                    if (mb_strpos($t, $w) !== false) {
                        return $role;
                    }
                } else {
                    if (strpos($t, $w) !== false) {
                        return $role;
                    }
                }
            }
        }
        return 'generic';
    }

    private function ensure_desc_length($desc, $site_name, $fallback_bits = '')
    {
        $desc = trim((string) $desc);

        $len = function_exists('mb_strlen') ? mb_strlen($desc) : strlen($desc);
        if ($len < 140) {
            $append = '';
            if (!empty($fallback_bits)) {
                $append = ' ' . trim($fallback_bits);
            } else {
                $append = ' ' . $site_name;
            }
            $desc = trim($desc . $append);
        }

        return $desc;
    }

    private function openai_call($api_key, $payload)
    {
        $response = wp_remote_post('https://api.openai.com/v1/responses', array(
            'timeout' => 85,
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type'  => 'application/json',
            ),
            'body' => wp_json_encode($payload),
        ));

        if (is_wp_error($response)) {
            return array('error' => true, 'message' => $response->get_error_message());
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);

        if ($code < 200 || $code >= 300) {
            return array('error' => true, 'status' => $code, 'raw' => $body);
        }

        $data = json_decode($body, true);

        $text = '';
        if (!empty($data['output'])) {
            foreach ($data['output'] as $out) {
                if (!empty($out['content'])) {
                    foreach ($out['content'] as $c) {
                        if (($c['type'] ?? '') === 'output_text') {
                            $text .= $c['text'] ?? '';
                        }
                    }
                }
            }
        }

        $json = json_decode(trim($text), true);
        if (!is_array($json)) {
            return array('error' => true, 'message' => 'JSON inválido', 'raw_text' => $text);
        }

        return array('error' => false, 'json' => $json);
    }

    public function rest_generate(WP_REST_Request $request)
    {
        $post_id = (int) $request->get_param('post_id');
        $keyword = sanitize_text_field((string) $request->get_param('keyword'));
        $extra_context = sanitize_textarea_field((string) $request->get_param('extra_context'));
        $advanced = $this->get_advanced_from_request($request);
        $result = $this->generate_single_meta($post_id, $keyword, $extra_context, $advanced);
        if (!empty($result['error'])) {
            return new WP_REST_Response(array('error' => $result['message'] ?? 'Error desconocido', 'detail' => $result), 500);
        }

        $seo_title = $result['seo_title'];
        $metadesc = $result['meta_description'];
        $focuskw = $result['focus_keyphrase'];

        $saved = $this->save_single_meta($post_id, $seo_title, $metadesc, $focuskw);

        return new WP_REST_Response(array(
            'ok' => true,
            'post_id' => $post_id,
            'saved' => $saved,
        ), 200);
    }

    public function rest_preview(WP_REST_Request $request)
    {
        $post_id = (int) $request->get_param('post_id');
        $keyword = sanitize_text_field((string) $request->get_param('keyword'));
        $extra_context = sanitize_textarea_field((string) $request->get_param('extra_context'));
        $advanced = $this->get_advanced_from_request($request);

        $result = $this->generate_single_meta($post_id, $keyword, $extra_context, $advanced);
        if (!empty($result['error'])) {
            return new WP_REST_Response(array('error' => $result['message'] ?? 'Error desconocido', 'detail' => $result), 500);
        }

        $preview = $this->format_preview($post_id, $result['seo_title'], $result['meta_description'], $result['focus_keyphrase']);

        return new WP_REST_Response(array(
            'ok' => true,
            'preview' => $preview,
        ), 200);
    }

    public function rest_advanced_autofill(WP_REST_Request $request)
    {
        $bulk_keyword = sanitize_text_field((string) $request->get_param('bulk_keyword'));
        $global_context = sanitize_textarea_field((string) $request->get_param('global_context'));
        $use_browsing = (bool) $request->get_param('use_browsing');
        $model_request = sanitize_text_field((string) $request->get_param('model_id'));

        $model = $model_request ?: (get_option(self::OPT_MODEL, 'gpt-4o-mini') ?: 'gpt-4o-mini');
        $supports_browsing = self::get_model_supports_browsing($model);
        if (!$supports_browsing) {
            $use_browsing = false;
        }

        $api_key = get_option(self::OPT_API_KEY, '');
        if (empty($api_key)) {
            return new WP_REST_Response(array('error' => 'Falta OpenAI API Key en WP Fast Setup.'), 400);
        }

        $system = 'Eres un estratega SEO senior. Devuelve SOLO JSON válido del esquema. No inventes datos factuales.';
        $user = $this->build_autofill_prompt($bulk_keyword, $global_context, $use_browsing);

        $schema = array(
            'type' => 'object',
            'properties' => array(
                'competitors_urls' => array(
                    'type' => 'array',
                    'items' => array('type' => 'string'),
                ),
                'reference_titles' => array(
                    'type' => 'array',
                    'items' => array('type' => 'string'),
                ),
                'reference_descriptions' => array(
                    'type' => 'array',
                    'items' => array('type' => 'string'),
                ),
                'value_proposition' => array('type' => 'string'),
                'page_intent_default' => array('type' => 'string'),
                'notes' => array('type' => 'string'),
            ),
            'required' => array('competitors_urls', 'reference_titles', 'reference_descriptions', 'value_proposition', 'page_intent_default', 'notes'),
            'additionalProperties' => false,
        );

        $payload = array(
            'model' => $model,
            'input' => array(
                array('role' => 'system', 'content' => $system),
                array('role' => 'user', 'content' => $user),
            ),
            'text' => array(
                'format' => array(
                    'type' => 'json_schema',
                    'name' => 'yoast_advanced_autofill',
                    'schema' => $schema,
                    'strict' => true,
                ),
            ),
        );

        if ($use_browsing && $supports_browsing) {
            $payload['tools'] = array(
                array('type' => 'web_search'),
            );
            $payload['tool_choice'] = 'auto';
        }

        $result = $this->openai_call($api_key, $payload);
        if (!empty($result['error'])) {
            return new WP_REST_Response(array('error' => $result['message'] ?? 'Error desconocido', 'detail' => $result), 500);
        }

        $json = $result['json'] ?? array();

        $competitors = array();
        if (!empty($json['competitors_urls']) && is_array($json['competitors_urls'])) {
            foreach ($json['competitors_urls'] as $url) {
                $clean = sanitize_text_field((string) $url);
                if ($clean !== '') {
                    $competitors[] = $clean;
                }
            }
        }

        $reference_titles = array();
        if (!empty($json['reference_titles']) && is_array($json['reference_titles'])) {
            foreach ($json['reference_titles'] as $title) {
                $clean = sanitize_text_field((string) $title);
                if ($clean !== '') {
                    $reference_titles[] = $clean;
                }
            }
        }

        $reference_descriptions = array();
        if (!empty($json['reference_descriptions']) && is_array($json['reference_descriptions'])) {
            foreach ($json['reference_descriptions'] as $desc) {
                $clean = sanitize_text_field((string) $desc);
                if ($clean !== '') {
                    $reference_descriptions[] = $clean;
                }
            }
        }

        $value_prop = sanitize_textarea_field((string) ($json['value_proposition'] ?? ''));
        $page_intent_default = sanitize_text_field((string) ($json['page_intent_default'] ?? ''));
        $notes = sanitize_textarea_field((string) ($json['notes'] ?? ''));

        return new WP_REST_Response(array(
            'ok' => true,
            'suggestions' => array(
                'competitors_urls' => $competitors,
                'reference_titles' => $reference_titles,
                'reference_descriptions' => $reference_descriptions,
                'value_proposition' => $value_prop,
                'page_intent_default' => $page_intent_default,
                'notes' => $notes,
                'supports_browsing' => $supports_browsing,
                'used_browsing' => $use_browsing,
            ),
        ), 200);
    }

    public function rest_save(WP_REST_Request $request)
    {
        $post_id = (int) $request->get_param('post_id');
        $seo_title = sanitize_text_field((string) $request->get_param('seo_title'));
        $metadesc = sanitize_text_field((string) $request->get_param('meta_description'));
        $focuskw = sanitize_text_field((string) $request->get_param('focus_keyphrase'));

        $saved = $this->save_single_meta($post_id, $seo_title, $metadesc, $focuskw);

        return new WP_REST_Response(array(
            'ok' => true,
            'post_id' => $post_id,
            'saved' => $saved,
        ), 200);
    }


    private function save_single_meta($post_id, $seo_title, $metadesc, $focuskw)
    {
        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $yoast_active = $this->yoast_available();

        $save_title = $yoast_active ? $seo_title : $this->apply_yoast_variables($seo_title, $post_id, $site_name);
        $save_desc = $yoast_active ? $metadesc : $this->apply_yoast_variables($metadesc, $post_id, $site_name);
        $save_kw = $focuskw;

        if (class_exists('WPSEO_Meta')) {
            if ($save_title) {
                WPSEO_Meta::set_value('title', $save_title, $post_id);
            }
            if ($save_desc) {
                WPSEO_Meta::set_value('metadesc', $save_desc, $post_id);
            }
            if ($save_kw) {
                WPSEO_Meta::set_value('focuskw', $save_kw, $post_id);
            }
        } else {
            if ($save_title) {
                update_post_meta($post_id, '_yoast_wpseo_title', $save_title);
            }
            if ($save_desc) {
                update_post_meta($post_id, '_yoast_wpseo_metadesc', $save_desc);
            }
            if ($save_kw) {
                update_post_meta($post_id, '_yoast_wpseo_focuskw', $save_kw);
            }
        }

        return array(
            'seo_title' => $save_title,
            'meta_description' => $save_desc,
            'focus_keyphrase' => $save_kw,
            'yoast_active' => $yoast_active,
        );
    }

    public function rest_bulk_generate(WP_REST_Request $request)
    {
        $bulk_keyword = sanitize_text_field((string) $request->get_param('bulk_keyword'));
        $global_context = sanitize_textarea_field((string) $request->get_param('global_context'));
        $overwrite = (bool) $request->get_param('overwrite');
        $advanced = $this->get_advanced_from_request($request);

        $generated = $this->generate_bulk_meta($bulk_keyword, $global_context, $overwrite, $advanced);
        if (!empty($generated['error'])) {
            return new WP_REST_Response(array('error' => $generated['message'] ?? 'Error desconocido', 'detail' => $generated), 500);
        }

        $saved_count = 0;
        $saved = array();
        if (!empty($generated['pages'])) {
            foreach ($generated['pages'] as $row) {
                $pid = (int) ($row['post_id'] ?? 0);
                if ($pid <= 0) {
                    continue;
                }
                $saved[] = $this->save_single_meta($pid, $row['seo_title'], $row['meta_description'], $row['focus_keyphrase']);
                $saved_count++;
            }
        }

        return new WP_REST_Response(array(
            'ok' => true,
            'saved_count' => $saved_count,
            'saved' => $saved,
            'batches' => $generated['batches'] ?? 0,
            'log' => $generated['log'] ?? array(),
            'note' => $generated['note'] ?? '',
        ), 200);
    }

    public function rest_bulk_preview(WP_REST_Request $request)
    {
        $bulk_keyword = sanitize_text_field((string) $request->get_param('bulk_keyword'));
        $global_context = sanitize_textarea_field((string) $request->get_param('global_context'));
        $overwrite = (bool) $request->get_param('overwrite');
        $advanced = $this->get_advanced_from_request($request);

        $generated = $this->generate_bulk_meta($bulk_keyword, $global_context, $overwrite, $advanced);
        if (!empty($generated['error'])) {
            return new WP_REST_Response(array('error' => $generated['message'] ?? 'Error desconocido', 'detail' => $generated), 500);
        }

        $preview_pages = array();
        foreach ($generated['pages'] as $row) {
            $pid = (int) ($row['post_id'] ?? 0);
            if ($pid <= 0) {
                continue;
            }
            $preview_pages[] = $this->format_preview($pid, $row['seo_title'], $row['meta_description'], $row['focus_keyphrase']);
        }

        return new WP_REST_Response(array(
            'ok' => true,
            'preview' => $preview_pages,
            'batches' => $generated['batches'] ?? 0,
            'log' => $generated['log'] ?? array(),
            'note' => $generated['note'] ?? '',
        ), 200);
    }

    public function rest_bulk_save(WP_REST_Request $request)
    {
        $pages = $request->get_param('pages');
        if (!is_array($pages)) {
            return new WP_REST_Response(array('error' => 'Formato inválido de páginas.'), 400);
        }

        $saved = array();
        $saved_count = 0;

        foreach ($pages as $row) {
            $pid = isset($row['post_id']) ? (int) $row['post_id'] : 0;
            if ($pid <= 0) {
                continue;
            }

            $seo_title = sanitize_text_field((string) ($row['seo_title'] ?? ''));
            $metadesc = sanitize_text_field((string) ($row['meta_description'] ?? ''));
            $focuskw = sanitize_text_field((string) ($row['focus_keyphrase'] ?? ''));

            $saved[] = $this->save_single_meta($pid, $seo_title, $metadesc, $focuskw);
            $saved_count++;
        }

        return new WP_REST_Response(array(
            'ok' => true,
            'saved_count' => $saved_count,
            'saved' => $saved,
        ), 200);
    }

    private function split_into_batches($items, $batch_size)
    {
        $out = array();
        $chunk = array();
        foreach ($items as $it) {
            $chunk[] = $it;
            if (count($chunk) >= $batch_size) {
                $out[] = $chunk;
                $chunk = array();
            }
        }
        if (!empty($chunk)) {
            $out[] = $chunk;
        }
        return $out;
    }
}
