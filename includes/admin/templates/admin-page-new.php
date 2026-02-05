<?php defined('ABSPATH') || exit; ?>

<style>
    /* Modern WP Fast Setup Styles */
    :root {
        --wpfs-primary: #2271b1;
        --wpfs-secondary: #135e96;
        --wpfs-accent: #00a32a;
        --wpfs-warning: #d63638;
        --wpfs-light: #f6f7f7;
        --wpfs-border: #c3c4c7;
        --wpfs-text: #1d2327;
        --wpfs-text-light: #646970;
        --wpfs-white: #ffffff;
        --wpfs-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        --wpfs-shadow-hover: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .wpf-setup-wrapper {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Header */
    .wpf-header {
        background: linear-gradient(135deg, var(--wpfs-primary), var(--wpfs-secondary));
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: var(--wpfs-shadow);
        text-align: center;
    }

    .wpf-header h1 {
        margin: 0 0 10px 0;
        font-size: 2.5em;
        font-weight: 700;
    }

    .wpf-header p {
        margin: 0;
        font-size: 1.1em;
        opacity: 0.9;
    }

    /* Navigation Tabs */
    .wpf-tabs {
        display: flex;
        background: var(--wpfs-white);
        border-radius: 12px 12px 0 0;
        box-shadow: var(--wpfs-shadow);
        margin-bottom: 0;
        overflow: hidden;
    }

    .wpf-tab {
        flex: 1;
        padding: 20px 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
        position: relative;
    }

    .wpf-tab:hover {
        background: var(--wpfs-light);
    }

    .wpf-tab.active {
        background: var(--wpfs-primary);
        color: white;
        border-bottom-color: var(--wpfs-accent);
    }

    .wpf-tab-icon {
        display: block;
        font-size: 24px;
        margin-bottom: 8px;
    }

    .wpf-tab-title {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    /* Tab Content */
    .wpf-tab-content {
        background: var(--wpfs-white);
        border-radius: 0 0 12px 12px;
        box-shadow: var(--wpfs-shadow);
        padding: 30px;
        width: 100%;
        box-sizing: border-box;
        display: none;
    }

    .wpf-tab-content.active {
        display: block;
    }

    /* Cards */
    .wpf-card {
        background: var(--wpfs-white);
        border: 1px solid var(--wpfs-border);
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: var(--wpfs-shadow);
        transition: all 0.3s ease;
    }

    .wpf-card:hover {
        box-shadow: var(--wpfs-shadow-hover);
        transform: translateY(-2px);
    }

    .wpf-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--wpfs-light);
    }

    .wpf-card-icon {
        font-size: 28px;
        color: var(--wpfs-primary);
        margin-right: 15px;
        background: var(--wpfs-light);
        padding: 10px;
        border-radius: 8px;
    }

    .wpf-card-title {
        margin: 0;
        font-size: 1.4em;
        font-weight: 600;
        color: var(--wpfs-text);
    }

    .wpf-card-description {
        margin: 0 0 20px 0;
        color: var(--wpfs-text-light);
        font-size: 14px;
    }

    /* Form Elements */
    .wpf-form-group {
        margin-bottom: 20px;
    }

    .wpf-form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--wpfs-text);
    }

    .wpf-form-group input[type="text"],
    .wpf-form-group input[type="url"],
    .wpf-form-group select,
    .wpf-form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid var(--wpfs-border);
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .wpf-form-group input[type="text"]:focus,
    .wpf-form-group input[type="url"]:focus,
    .wpf-form-group select:focus,
    .wpf-form-group textarea:focus {
        border-color: var(--wpfs-primary);
        box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        outline: none;
    }

    .wpf-form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    /* Checkboxes */
    .wpf-checkbox-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .wpf-checkbox-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: var(--wpfs-light);
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .wpf-checkbox-item:hover {
        background: #e9ecef;
    }

    .wpf-checkbox-item input[type="checkbox"] {
        margin-right: 12px;
        transform: scale(1.2);
    }

    .wpf-checkbox-item label {
        margin: 0;
        font-weight: 500;
        cursor: pointer;
        flex: 1;
    }

    /* Buttons */
    .wpf-button-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .wpf-btn {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .wpf-btn-primary {
        background: var(--wpfs-primary);
        color: white;
    }

    .wpf-btn-primary:hover {
        background: var(--wpfs-secondary);
        transform: translateY(-1px);
        box-shadow: var(--wpfs-shadow);
    }

    .wpf-btn-secondary {
        background: var(--wpfs-light);
        color: var(--wpfs-text);
        border: 2px solid var(--wpfs-border);
    }

    .wpf-btn-secondary:hover {
        background: var(--wpfs-white);
        border-color: var(--wpfs-primary);
    }

    .wpf-btn-success {
        background: var(--wpfs-accent);
        color: white;
    }

    .wpf-btn-success:hover {
        background: #028a1e;
    }

    .wpf-btn-warning {
        background: var(--wpfs-warning);
        color: white;
    }

    .wpf-btn-warning:hover {
        background: #b32d2e;
    }

    /* Fixed Progress Bar */
    .wpf-fixed-progress {
        display: none;
        margin-top: 20px;
        padding: 20px;
        background: var(--wpfs-white);
        border-radius: 8px;
        box-shadow: var(--wpfs-shadow);
        border-left: 4px solid var(--wpfs-primary);
    }

    .wpf-fixed-progress.show {
        display: block;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .wpf-fixed-progress-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }

    .wpf-fixed-progress-icon {
        font-size: 24px;
        margin-right: 15px;
    }

    .wpf-fixed-progress-title {
        margin: 0;
        font-size: 1.2em;
        font-weight: 600;
        color: var(--wpfs-text);
    }

    .wpf-fixed-progress-message {
        margin: 0 0 15px 0;
        color: var(--wpfs-text-light);
        font-size: 0.9em;
    }

    .wpf-fixed-progress-bar {
        width: 100%;
        height: 8px;
        background: var(--wpfs-light);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 10px;
    }

    .wpf-fixed-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--wpfs-primary), var(--wpfs-accent));
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 4px;
    }

    .wpf-fixed-progress-status {
        font-size: 0.85em;
        color: var(--wpfs-text-light);
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .wpf-setup-wrapper {
            padding: 10px;
        }

        .wpf-header {
            padding: 20px;
        }

        .wpf-header h1 {
            font-size: 2em;
        }

        .wpf-tabs {
            flex-direction: column;
        }

        .wpf-tab {
            padding: 15px;
        }

        .wpf-tab-content {
            padding: 20px;
        }

        .wpf-checkbox-group {
            grid-template-columns: 1fr;
        }

        .wpf-button-group {
            flex-direction: column;
        }

        .wpf-btn {
            justify-content: center;
        }
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .wpf-card {
        animation: slideIn 0.5s ease;
    }

    /* Status Messages */
    .wpf-notice {
        padding: 15px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .wpf-notice-success {
        background: #d1f2eb;
        border-left: 4px solid var(--wpfs-accent);
        color: #0a5d3a;
    }

    .wpf-notice-error {
        background: #f8d7da;
        border-left: 4px solid var(--wpfs-warning);
        color: #721c24;
    }

    .wpf-notice-warning {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        color: #856404;
    }

    .wpf-notice-icon {
        font-size: 20px;
    }

    /* Plugin List */
    .wpf-plugin-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .wpf-plugin-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: var(--wpfs-light);
        border-radius: 6px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .wpf-plugin-item:hover {
        background: #e9ecef;
    }

    .wpf-plugin-item.wpf-plugin-item--installed {
        background: #eaf7ed;
        border-color: rgba(0, 163, 42, 0.4);
        box-shadow: inset 0 0 0 1px rgba(0, 163, 42, 0.15);
        position: relative;
    }

    .wpf-plugin-item.wpf-plugin-item--installed:hover {
        background: #def0e2;
    }

    .wpf-plugin-item.wpf-plugin-item--active {
        border-color: rgba(34, 113, 177, 0.45);
        box-shadow: inset 0 0 0 1px rgba(34, 113, 177, 0.2);
    }

    .wpf-plugin-item input[type="checkbox"] {
        margin-right: 12px;
        transform: scale(1.2);
    }

    .wpf-plugin-item label {
        margin: 0;
        font-weight: 500;
        cursor: pointer;
        flex: 1;
    }

    .wpf-plugin-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .wpf-plugin-search {
        flex: 1;
        min-width: 240px;
    }

    .wpf-plugin-search input[type="search"] {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid var(--wpfs-border);
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .wpf-plugin-search input[type="search"]:focus {
        border-color: var(--wpfs-primary);
        box-shadow: 0 0 0 3px rgba(34, 113, 177, 0.1);
        outline: none;
    }

    .wpf-plugin-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .wpf-plugin-actions .wpf-btn {
        padding: 10px 16px;
    }

    .wpf-favorite-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }

    .wpf-installed-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0, 163, 42, 0.12);
        color: #046c1c;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        margin-left: 12px;
        white-space: nowrap;
    }

    .wpf-installed-badge::before {
        content: '✅';
    }

    .wpf-footer {
        margin-top: 40px;
        background: var(--wpfs-white);
        border-radius: 12px;
        box-shadow: var(--wpfs-shadow);
        border: 1px solid var(--wpfs-border);
        padding: 24px 30px;
    }

    .wpf-footer-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--wpfs-text);
        margin: 0 0 12px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .wpf-footer-title span {
        font-size: 22px;
    }

    .wpf-footer-links {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    .wpf-footer-links a {
        color: var(--wpfs-primary);
        font-weight: 600;
        text-decoration: underline;
    }

    .wpf-footer-links a:hover {
        color: var(--wpfs-secondary);
    }

    .wpf-footer-actions {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .wpf-footer-status {
        font-size: 13px;
        color: var(--wpfs-text-light);
    }

    .wpf-maintenance-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 20px;
    }

    .wpf-maintenance-action {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .wpf-maintenance-action .wpf-footer-status {
        margin-left: 0;
    }

    .wpf-feature-note {
        margin-top: 8px;
        font-size: 12px;
        color: var(--wpfs-text-light);
    }

    /* Drive Settings */
    .wpf-drive-settings {
        background: #f0f8ff;
        border: 1px solid #b3d9ff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .wpf-drive-settings h4 {
        margin: 0 0 15px 0;
        color: var(--wpfs-primary);
        font-size: 1.1em;
    }

    .wpf-drive-settings small {
        display: block;
        color: var(--wpfs-text-light);
        margin-top: 8px;
        font-size: 12px;
    }

    /* Page Creator */
    .wpf-page-creator {
        background: var(--wpfs-light);
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .wpf-page-creator h4 {
        margin: 0 0 15px 0;
        color: var(--wpfs-text);
    }

    .wpf-template-options {
        display: flex;
        gap: 20px;
        margin: 15px 0;
        flex-wrap: wrap;
    }

    .wpf-template-options label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .wpf-template-options input[type="radio"] {
        margin: 0;
    }

    .wpf-media-preview {
        margin-top: 12px;
        display: none;
        background: var(--wpfs-light);
        border: 1px dashed var(--wpfs-border);
        padding: 12px;
        border-radius: 8px;
        max-width: 220px;
    }

    .wpf-media-preview img {
        display: block;
        max-width: 100%;
        height: auto;
    }

    .wpf-media-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    /* Grid de 3 columnas para la pestaña de contenido */
    .wpf-content-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }

    @media (max-width: 1200px) {
        .wpf-content-grid {
            grid-template-columns: 1fr;
        }
    }

    .wpf-content-grid .wpf-card {
        margin-bottom: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .wpf-content-grid .wpf-card form {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .wpf-content-grid .wpf-button-group {
        margin-top: auto;
    }

    .wpf-legal-pages-list {
        border: 1px solid var(--wpfs-border, #dcdcdc);
        border-radius: 12px;
        padding: 12px;
        max-height: 320px;
        overflow: auto;
        background: #fff;
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
    }

    .wpf-legal-page {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid var(--wpfs-border, #e2e4e7);
        border-radius: 10px;
        align-items: center;
        background: #fdfdfd;
    }

    .wpf-legal-page label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        flex: 1;
    }

    .wpf-legal-tags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        font-size: 12px;
    }

    .wpf-legal-tag {
        background: #eef1f6;
        color: #1d2327;
        border-radius: 999px;
        padding: 3px 10px;
        font-weight: 600;
    }

    .wpf-legal-tag--highlight {
        background: #d9f1db;
        color: #0a6b1b;
    }

    .wpf-legal-tag--warning {
        background: #fff4db;
        color: #7a3a00;
    }
</style>

<div class="wpf-setup-wrapper">
    <!-- Header -->
    <div class="wpf-header">
        <h1>🚀 WP Fast Setup</h1>
        <p>Configura tu sitio WordPress en minutos con herramientas profesionales</p>

        <!-- Fixed Progress Bar -->
        <div id="wpf-fixed-progress" class="wpf-fixed-progress">
            <div class="wpf-fixed-progress-header">
                <div class="wpf-fixed-progress-icon">📦</div>
                <h3 class="wpf-fixed-progress-title">Instalando Plugins...</h3>
            </div>
            <p class="wpf-fixed-progress-message">Por favor espera mientras se instalan los plugins seleccionados.</p>
            <div class="wpf-fixed-progress-bar">
                <div id="wpf-fixed-progress-fill" class="wpf-fixed-progress-fill"></div>
            </div>
            <div class="wpf-fixed-progress-status">Preparando instalación...</div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="wpf-tabs">
        <div class="wpf-tab <?php echo ($active_tab === 'site') ? 'active' : ''; ?>" data-tab="site">
            <span class="wpf-tab-icon">⚙️</span>
            <h3 class="wpf-tab-title">Configuración del Sitio</h3>
        </div>
        <div class="wpf-tab <?php echo ($active_tab === 'plugins') ? 'active' : ''; ?>" data-tab="plugins">
            <span class="wpf-tab-icon">📦</span>
            <h3 class="wpf-tab-title">Plugins</h3>
        </div>
        <div class="wpf-tab <?php echo ($active_tab === 'content') ? 'active' : ''; ?>" data-tab="content">
            <span class="wpf-tab-icon">📄</span>
            <h3 class="wpf-tab-title">Contenido</h3>
        </div>
        <div class="wpf-tab <?php echo ($active_tab === 'seo') ? 'active' : ''; ?>" data-tab="seo">
            <span class="wpf-tab-icon">🔍</span>
            <h3 class="wpf-tab-title">SEO</h3>
        </div>
        <div class="wpf-tab <?php echo ($active_tab === 'templates') ? 'active' : ''; ?>" data-tab="templates">
            <span class="wpf-tab-icon">🎨</span>
            <h3 class="wpf-tab-title">Templates</h3>
        </div>
    </div>

    <!-- Tab Content: Site Configuration -->
    <div id="site" class="wpf-tab-content <?php echo ($active_tab === 'site') ? 'active' : ''; ?>">
        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🌐</span>
                <h2 class="wpf-card-title">Configuración Básica del Sitio</h2>
            </div>
            <p class="wpf-card-description">Configura los ajustes principales de tu sitio WordPress</p>

            <form id="site-settings-form" method="POST" action="">
                <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_site'); ?>

                <div class="wpf-form-group">
                    <label for="site_name">Nombre del Sitio</label>
                    <input type="text" id="site_name" name="nombre_sitio" value="<?php echo esc_attr($current_site_name); ?>" placeholder="Mi Sitio Web">
                </div>

                <div class="wpf-form-group">
                    <label for="site_tagline">Descripción Corta</label>
                    <input type="text" id="site_tagline" name="site_tagline" value="<?php echo esc_attr(get_bloginfo('description')); ?>" placeholder="Una breve descripción de tu sitio">
                    <small style="color: var(--wpfs-text-light);">Esta descripción aparece en los resultados de búsqueda y el título del navegador.</small>
                </div>

                <div class="wpf-form-group">
                    <label for="admin_email">Correo del Administrador</label>
                    <input type="email" id="admin_email" name="admin_email" value="<?php echo esc_attr($current_admin_email); ?>" placeholder="admin@misitio.com">
                    <small style="color: var(--wpfs-text-light);">Actualiza el correo principal del sitio inmediatamente, sin procesos de confirmación por email.</small>
                </div>

                <div class="wpf-form-group">
                    <label for="site_language">Idioma del Sitio</label>
                    <select id="site_language" name="idioma_sitio">
                        <option value="es_ES" <?php selected($current_language, 'es_ES'); ?>>Español</option>
                        <option value="en_US" <?php selected($current_language, 'en_US'); ?>>English</option>
                        <option value="fr_FR" <?php selected($current_language, 'fr_FR'); ?>>Français</option>
                        <option value="de_DE" <?php selected($current_language, 'de_DE'); ?>>Deutsch</option>
                    </select>
                </div>

                <div class="wpf-form-group">
                    <label for="site_url">URL del Sitio</label>
                    <input type="url" id="site_url" name="url_sitio" value="<?php echo esc_url($current_url); ?>" placeholder="https://misitio.com">
                </div>

                <div class="wpf-button-group">
                    <button type="submit" name="save_site_settings" class="wpf-btn wpf-btn-primary" title="Guardar todos los cambios de configuración del sitio (título, URL, idioma, etc.)">
                        💾 Guardar Configuración
                    </button>
                </div>
            </form>
        </div>

        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🔗</span>
                <h2 class="wpf-card-title">Configuración de Google Drive</h2>
            </div>
            <p class="wpf-card-description">Configura tu API Key y Folder ID de Google Drive para acceder a plugins adicionales</p>

            <form id="google-drive-form" method="POST" action="">
                <div class="wpf-form-group">
                    <label for="wpfs_google_drive_api_key">API Key de Google Drive</label>
                    <input type="password" id="wpfs_google_drive_api_key" name="google_drive_api_key" autocomplete="new-password" value="<?php echo esc_attr(get_option('wp_fast_setup_google_drive_api_key', WP_FAST_SETUP_DEFAULT_API_KEY)); ?>" style="width: 100%; max-width: 600px;">
                </div>
                <div class="wpf-form-group">
                    <label for="wpfs_google_drive_folder_id">ID de la Carpeta de Google Drive</label>
                    <input type="password" id="wpfs_google_drive_folder_id" name="google_drive_folder_id" autocomplete="new-password" value="<?php echo esc_attr(get_option('wp_fast_setup_google_drive_folder_id', WP_FAST_SETUP_DEFAULT_FOLDER_ID)); ?>" style="width: 100%; max-width: 600px;">
                </div>
                <small class="wpf-form-help">Por defecto usa la configuración predefinida. Puedes personalizarla con tu propia API Key y Folder ID si lo deseas.</small>

                <div class="wpf-button-group">
                    <button type="submit" class="wpf-btn wpf-btn-secondary" title="Guardar la configuración de API Key y Folder ID de Google Drive">
                        💾 Guardar Configuración de Google Drive
                    </button>
                </div>
            </form>
        </div>

        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🔧</span>
                <h2 class="wpf-card-title">Características Avanzadas</h2>
            </div>
            <p class="wpf-card-description">Activa o desactiva características avanzadas de WordPress</p>

            <form id="features-form" method="POST" action="">
                <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_features'); ?>

                <div class="wpf-checkbox-group">
                    <div class="wpf-checkbox-item">
                        <input type="checkbox" id="feature_permalinks" class="wpf-feature-checkbox" name="features[]" value="set_permalinks">
                        <label for="feature_permalinks">🔗 Permalinks amigables</label>
                    </div>
                    <div class="wpf-checkbox-item">
                        <input type="checkbox" id="feature_hello_elementor" class="wpf-feature-checkbox" name="features[]" value="hello_elementor">
                        <label for="feature_hello_elementor">🎨 Activar tema Hello Elementor</label>
                    </div>
                    <div class="wpf-checkbox-item">
                        <input type="checkbox" id="feature_disable_comments" class="wpf-feature-checkbox" name="features[]" value="disable_comments">
                        <label for="feature_disable_comments">🚫 Desactivar comentarios globalmente</label>
                    </div>
                    <div class="wpf-checkbox-item">
                        <input type="checkbox" id="feature_enable_svg" class="wpf-feature-checkbox" name="features[]" value="enable_svg_upload">
                        <label for="feature_enable_svg">🖼️ Permitir subida de archivos SVG</label>
                    </div>
                    <div class="wpf-checkbox-item">
                        <input type="checkbox" id="feature_create_admin" class="wpf-feature-checkbox" name="features[]" value="create_admin">
                        <label for="feature_create_admin">👤 Crear usuario administrador auxiliar</label>
                    </div>
                </div>

                <p class="wpf-feature-note" id="feature_create_admin_summary"></p>
                <input type="hidden" name="feature_create_admin_username" id="feature_create_admin_username" value="">
                <input type="hidden" name="feature_create_admin_email" id="feature_create_admin_email" value="">

                <div class="wpf-button-group">
                    <button type="submit" class="wpf-btn wpf-btn-success" title="Aplicar las características avanzadas seleccionadas (permalinks, tema, comentarios, usuario admin, etc.)">
                        ⚡ Aplicar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab Content: Plugins -->
    <div id="plugins" class="wpf-tab-content <?php echo ($active_tab === 'plugins') ? 'active' : ''; ?>">
        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">📦</span>
                <h2 class="wpf-card-title">Instalación de Plugins</h2>
            </div>
            <p class="wpf-card-description">Instala plugins desde el repositorio oficial de WordPress o desde archivos ZIP</p>

            <form id="plugin-install-form" method="POST" action="">
                <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_plugins'); ?>

                <div class="wpf-plugin-toolbar">
                    <div class="wpf-plugin-search">
                        <label for="plugin-search" class="screen-reader-text">Buscar plugins</label>
                        <input type="search" id="plugin-search" placeholder="Buscar plugins..." aria-label="Buscar plugins">
                    </div>
                    <div class="wpf-plugin-actions">
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="select-all-plugins">Seleccionar todo</button>
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="deselect-all-plugins">Deseleccionar</button>
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="clear-all-plugins">Limpiar filtros</button>
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="sort-asc">Ordenar A-Z</button>
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="sort-desc">Ordenar Z-A</button>
                    </div>
                </div>

                <?php if (!empty($drive_error)) : ?>
                    <div class="wpf-notice wpf-notice-warning">
                        <span class="wpf-notice-icon">⚠️</span>
                        <span><?php echo esc_html($drive_error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $json_file = WP_FAST_SETUP_PLUGIN_DIR . 'includes/plugins-list.json';
                $plugin_entries = array();
                $favorites_repo = $favorites_local = $favorites_drive = array();
                $data = array();

                if (file_exists($json_file)) {
                    $json_data = file_get_contents($json_file);
                    $data = json_decode($json_data, true);

                    if (!empty($data['favoritos']) && is_array($data['favoritos'])) {
                        foreach ($data['favoritos'] as $fav) {
                            $source = isset($fav['source']) ? $fav['source'] : 'repo';
                            $slug = isset($fav['slug']) ? $fav['slug'] : '';
                            if (!$slug) {
                                continue;
                            }
                            switch ($source) {
                                case 'repo':
                                    $favorites_repo[] = $slug;
                                    break;
                                case 'local':
                                    $favorites_local[] = $slug;
                                    break;
                                case 'drive':
                                    $favorites_drive[] = $slug;
                                    break;
                            }
                        }
                    }

                    if (!empty($data['plugins']) && is_array($data['plugins'])) {
                        foreach ($data['plugins'] as $slug => $post_key) {
                            $label = ucwords(str_replace(array('-', '_'), ' ', $slug));
                            $is_favorite = in_array($slug, $favorites_repo, true);
                            $plugin_entries[] = array(
                                'id' => 'repo_' . sanitize_title($slug),
                                'name' => 'plugins[]',
                                'value' => $slug,
                                'label' => $label,
                                'icon' => $is_favorite ? '⭐' : '📚',
                                'source' => 'repo',
                                'effective_type' => 'repo',
                                'slug' => $slug,
                                'zip' => '',
                                'drive_id' => '',
                                'is_favorite' => $is_favorite,
                            );
                        }
                    }
                }

                if (!empty($local_zip_files)) {
                    $local_labels = isset($data['locales']) && is_array($data['locales']) ? $data['locales'] : array();
                    foreach ($local_zip_files as $zip_file) {
                        $friendly_name = isset($local_labels[$zip_file]) ? $local_labels[$zip_file] : pathinfo($zip_file, PATHINFO_FILENAME);
                        $slug = pathinfo($zip_file, PATHINFO_FILENAME);
                        $is_favorite = in_array($zip_file, $favorites_local, true) || in_array($friendly_name, $favorites_local, true);
                        $plugin_entries[] = array(
                            'id' => 'local_' . sanitize_title($zip_file),
                            'name' => 'local_zips[]',
                            'value' => $zip_file,
                            'label' => $friendly_name,
                            'icon' => $is_favorite ? '⭐' : '💾',
                            'source' => 'local',
                            'effective_type' => 'local',
                            'slug' => $slug,
                            'zip' => $zip_file,
                            'drive_id' => '',
                            'is_favorite' => $is_favorite,
                        );
                    }
                }

                if (!empty($drive_zip_files)) {
                    foreach ($drive_zip_files as $file) {
                        $drive_id = isset($file['id']) ? $file['id'] : '';
                        $name = isset($file['name']) ? $file['name'] : $drive_id;
                        if (!$drive_id) {
                            continue;
                        }
                        $is_favorite = in_array($drive_id, $favorites_drive, true) || in_array($name, $favorites_drive, true);
                        $plugin_entries[] = array(
                            'id' => 'drive_' . sanitize_title($drive_id),
                            'name' => 'drive_files[' . $drive_id . ']',
                            'value' => $drive_id,
                            'label' => $name,
                            'icon' => $is_favorite ? '⭐' : '☁️',
                            'source' => 'drive',
                            'effective_type' => 'drive',
                            'slug' => $name,
                            'zip' => '',
                            'drive_id' => $drive_id,
                            'is_favorite' => $is_favorite,
                        );
                    }
                }

                if (!function_exists('get_plugins')) {
                    require_once ABSPATH . 'wp-admin/includes/plugin.php';
                }

                $installed_plugins = function_exists('get_plugins') ? get_plugins() : array();
                $active_plugin_files = function_exists('get_option') ? (array) get_option('active_plugins', array()) : array();

                $normalize_plugin_identifier = static function ($value) {
                    $value = strtolower((string) $value);
                    return preg_replace('/[^a-z0-9]/', '', $value);
                };

                $installed_lookup = array();
                foreach ($installed_plugins as $plugin_file => $plugin_data) {
                    $candidates = array(
                        dirname($plugin_file),
                        basename($plugin_file, '.php'),
                        isset($plugin_data['TextDomain']) ? $plugin_data['TextDomain'] : '',
                        isset($plugin_data['Name']) ? $plugin_data['Name'] : '',
                    );

                    foreach ($candidates as $candidate) {
                        $normalized = $normalize_plugin_identifier($candidate);
                        if ($normalized) {
                            $installed_lookup[$normalized] = $plugin_file;
                        }
                    }
                }

                if (!empty($plugin_entries)) {
                    usort($plugin_entries, function ($a, $b) {
                        // Primero ordenar por tipo: drive (1), local (2), repo (3)
                        $type_order = array('drive' => 1, 'local' => 2, 'repo' => 3);
                        $a_type = isset($type_order[$a['effective_type']]) ? $type_order[$a['effective_type']] : 999;
                        $b_type = isset($type_order[$b['effective_type']]) ? $type_order[$b['effective_type']] : 999;

                        if ($a_type !== $b_type) {
                            return $a_type - $b_type;
                        }

                        // Dentro del mismo tipo, ordenar por favoritos
                        if (!empty($a['is_favorite']) && empty($b['is_favorite'])) {
                            return -1;
                        }
                        if (empty($a['is_favorite']) && !empty($b['is_favorite'])) {
                            return 1;
                        }

                        // Finalmente ordenar alfabéticamente por nombre
                        return strcasecmp($a['label'], $b['label']);
                    });
                }

                foreach ($plugin_entries as $index => $entry) {
                    $identifier_candidates = array_filter(array(
                        isset($entry['slug']) ? $entry['slug'] : '',
                        isset($entry['value']) ? $entry['value'] : '',
                        isset($entry['label']) ? $entry['label'] : '',
                    ));

                    $plugin_file_match = '';
                    foreach ($identifier_candidates as $candidate) {
                        $normalized_candidate = $normalize_plugin_identifier($candidate);
                        if ($normalized_candidate && isset($installed_lookup[$normalized_candidate])) {
                            $plugin_file_match = $installed_lookup[$normalized_candidate];
                            break;
                        }
                    }

                    $is_installed = !empty($plugin_file_match);
                    $is_active = $is_installed && in_array($plugin_file_match, $active_plugin_files, true);

                    $plugin_entries[$index]['installed'] = $is_installed;
                    $plugin_entries[$index]['active'] = $is_active;
                    $plugin_entries[$index]['plugin_file'] = $plugin_file_match;
                }

                echo '<div class="wpf-plugin-list">';
                foreach ($plugin_entries as $entry) {
                    $data_attributes = '';
                    $attributes_map = array(
                        'data-plugin-source' => $entry['source'],
                        'data-plugin-effective-type' => $entry['effective_type'],
                        'data-plugin-label' => $entry['label'],
                        'data-plugin-slug' => $entry['slug'],
                        'data-plugin-zip' => $entry['zip'],
                        'data-plugin-drive-id' => $entry['drive_id'],
                    );

                    if (!empty($entry['is_favorite'])) {
                        $attributes_map['data-plugin-favorite'] = '1';
                    }
                    if (!empty($entry['installed'])) {
                        $attributes_map['data-plugin-installed'] = '1';
                    }
                    if (!empty($entry['active'])) {
                        $attributes_map['data-plugin-active'] = '1';
                    }

                    foreach ($attributes_map as $attr_key => $attr_value) {
                        if ($attr_value !== '') {
                            $data_attributes .= sprintf(' %s="%s"', esc_attr($attr_key), esc_attr($attr_value));
                        }
                    }

                    $item_classes = array('wpf-plugin-item');
                    if (!empty($entry['installed'])) {
                        $item_classes[] = 'wpf-plugin-item--installed';
                    }
                    if (!empty($entry['active'])) {
                        $item_classes[] = 'wpf-plugin-item--active';
                    }

                    echo '<div class="' . esc_attr(implode(' ', $item_classes)) . '">';
                    printf(
                        '<input type="checkbox" class="wpf-plugin-checkbox" id="%1$s" name="%2$s" value="%3$s"%4$s>',
                        esc_attr($entry['id']),
                        esc_attr($entry['name']),
                        esc_attr($entry['value']),
                        $data_attributes
                    );
                    printf(
                        '<label for="%1$s">%2$s %3$s</label>',
                        esc_attr($entry['id']),
                        esc_html($entry['icon']),
                        esc_html($entry['label'])
                    );

                    if (empty($entry['is_favorite'])) {
                        echo '<button type="button" class="add-fav-btn" onclick="event.stopPropagation();" data-slug="' . esc_attr($entry['slug'] ?: $entry['value']) . '" data-source="' . esc_attr($entry['source']) . '">Añadir a Favoritos</button>';
                    } else {
                        echo '<span class="wpf-favorite-badge">⭐ Favorito</span>';
                    }

                    if (!empty($entry['installed'])) {
                        $status_label = !empty($entry['active']) ? 'Activo' : 'Instalado';
                        echo '<span class="wpf-installed-badge">' . esc_html($status_label) . '</span>';
                    }
                    echo '</div>';
                }
                echo '</div>';
                ?>

                <div class="wpf-button-group">
                    <button type="submit" name="install_plugins" class="wpf-btn wpf-btn-primary" title="Instalar todos los plugins seleccionados desde el repositorio de WordPress, archivos locales o Google Drive">
                        📦 Instalar Plugins Seleccionados
                    </button>
                    <a href="<?php echo esc_url(WP_FAST_SETUP_PLUGIN_URL . 'includes/plugins-list.json'); ?>" download="plugins-list.json" class="wpf-btn wpf-btn-secondary" title="Descargar el archivo de configuración de plugins">
                        💾 Descargar Listado de Plugins
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab Content: Content -->
    <div id="content" class="wpf-tab-content <?php echo ($active_tab === 'content') ? 'active' : ''; ?>">
        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">�️</span>
                <h2 class="wpf-card-title">Identidad visual de Elementor</h2>
            </div>
            <p class="wpf-card-description">Define el logo y favicon que Elementor utilizará en sus sitios y plantillas.</p>

            <?php if (did_action('elementor/loaded') && class_exists('\\Elementor\\Plugin')) : ?>
                <form id="elementor-branding-form" method="post" action="">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_elementor_branding'); ?>

                    <div class="wpf-form-group">
                        <label for="elementor_logo_id">Logo principal</label>
                        <input type="hidden" name="elementor_logo_id" id="elementor_logo_id" value="<?php echo esc_attr($elementor_logo_id); ?>">
                        <div id="elementor-logo-preview-container" class="wpf-media-preview" <?php echo $elementor_logo_url ? '' : ' style="display:none;"'; ?>>
                            <img id="elementor-logo-preview" src="<?php echo $elementor_logo_url ? esc_url($elementor_logo_url) : ''; ?>" alt="Logo de Elementor">
                        </div>
                        <div class="wpf-media-buttons">
                            <button type="button" class="wpf-btn wpf-btn-secondary" id="select-elementor-logo-btn">Seleccionar logo</button>
                            <button type="button" class="wpf-btn wpf-btn-secondary" id="remove-elementor-logo-btn" <?php echo $elementor_logo_id ? '' : ' style="display:none;"'; ?>>Quitar logo</button>
                        </div>
                    </div>

                    <div class="wpf-form-group">
                        <label for="elementor_favicon_id">Favicon</label>
                        <input type="hidden" name="elementor_favicon_id" id="elementor_favicon_id" value="<?php echo esc_attr($elementor_favicon_id); ?>">
                        <div id="elementor-favicon-preview-container" class="wpf-media-preview" <?php echo $elementor_favicon_url ? '' : ' style="display:none;"'; ?>>
                            <img id="elementor-favicon-preview" src="<?php echo $elementor_favicon_url ? esc_url($elementor_favicon_url) : ''; ?>" alt="Favicon de Elementor" style="max-width:64px;">
                        </div>
                        <div class="wpf-media-buttons">
                            <button type="button" class="wpf-btn wpf-btn-secondary" id="select-elementor-favicon-btn">Seleccionar favicon</button>
                            <button type="button" class="wpf-btn wpf-btn-secondary" id="remove-elementor-favicon-btn" <?php echo $elementor_favicon_id ? '' : ' style="display:none;"'; ?>>Quitar favicon</button>
                        </div>
                        <small class="wpf-form-help">Estos elementos se almacenan en el kit activo de Elementor. No modifican la identidad general de WordPress.</small>
                    </div>

                    <div class="wpf-button-group">
                        <button type="submit" class="wpf-btn wpf-btn-primary">💾 Guardar identidad Elementor</button>
                    </div>
                </form>
            <?php else : ?>
                <div class="wpf-notice wpf-notice-warning">
                    <span class="wpf-notice-icon">⚠️</span>
                    <div>
                        <strong>Elementor no está activo.</strong>
                        <div>Instala y activa Elementor para gestionar su identidad visual desde esta pestaña.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Grid de 3 columnas: Páginas, Menús y Homepage -->
        <div class="wpf-content-grid">
            <!-- Crear Páginas Personalizadas -->
            <div class="wpf-card">
                <div class="wpf-card-header">
                    <span class="wpf-card-icon">📄</span>
                    <h2 class="wpf-card-title">Crear Páginas Personalizadas</h2>
                </div>
                <p class="wpf-card-description">Crea páginas automáticamente con diferentes plantillas y estructuras</p>

                <form id="content-form" method="post" action="">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce'); ?>

                    <div class="wpf-page-creator">
                        <h4>🎯 Presets de Páginas</h4>
                        <select id="preset_pages_select" class="wpf-form-group">
                            <option value="">Seleccione un preset</option>
                            <option value="base">Base (Inicio, Servicios, Contacto)</option>
                            <option value="completo">Completo (Inicio, Nosotros, Servicios, Portfolio, Blog, Contacto)</option>
                            <option value="especial">Especial (Home, About Us, Products, FAQ, Support, Contact)</option>
                        </select>
                    </div>

                    <div class="wpf-form-group">
                        <label for="pages_input">Páginas a Crear</label>
                        <textarea name="pages_input" id="pages_input" placeholder="Ingrese una página por línea. Si la línea inicia con un espacio, se creará como subpágina de la línea anterior."></textarea>
                        <small style="color: var(--wpfs-text-light);">Ingrese una página por línea. Si la línea inicia con un espacio, se creará como subpágina de la línea anterior.</small>
                    </div>

                    <div class="wpf-template-options">
                        <label>
                            <input type="radio" name="page_template" value="elementor_header_footer" checked>
                            🎨 Elementor Full Width
                        </label>
                        <label>
                            <input type="radio" name="page_template" value="default">
                            📄 Default
                        </label>
                    </div>

                    <div class="wpf-button-group">
                        <button type="submit" name="create_pages" class="wpf-btn wpf-btn-primary" title="Crear páginas nuevas con la plantilla seleccionada sin afectar las existentes" onclick="setPageAction('create')">
                            📄 Crear Páginas
                        </button>
                        <button type="submit" name="delete_and_create_pages" class="wpf-btn wpf-btn-warning" title="Eliminar todas las páginas existentes y crear nuevas con la plantilla seleccionada" onclick="setPageAction('delete')">
                            🗑️ Borrar y Crear Nuevas
                        </button>
                        <button type="submit" name="create_pages_and_menu" class="wpf-btn wpf-btn-success" title="Crear páginas nuevas y agregarlas automáticamente al menú de navegación" onclick="setPageAction('create_menu')">
                            📄➕ Crear con Menú
                        </button>
                        <button type="submit" name="delete_and_create_pages_with_menu" class="wpf-btn wpf-btn-warning" title="Eliminar páginas existentes, crear nuevas y agregarlas al menú de navegación" onclick="setPageAction('delete_menu')">
                            🗑️➕ Borrar y Crear con Menú
                        </button>
                    </div>

                    <!-- Hidden fields for page actions -->
                    <input type="hidden" name="page_action" id="page_action" value="">
                    <input type="hidden" name="delete_existing" id="delete_existing" value="0">
                    <input type="hidden" name="create_menu" id="create_menu" value="0">
                </form>
            </div>

            <!-- Menu Creation Section -->
            <div class="wpf-card">
                <div class="wpf-card-header">
                    <span class="wpf-card-icon">🍽️</span>
                    <h2 class="wpf-card-title">Crear Menús de Navegación</h2>
                </div>
                <p class="wpf-card-description">Crea menús vacíos para organizar la navegación de tu sitio</p>

                <form id="menu-form" method="post" action="">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce'); ?>

                    <div class="wpf-form-group">
                        <label for="menu_presets_select">Presets de Menús</label>
                        <select id="menu_presets_select">
                            <option value="">-- Seleccionar preset --</option>
                            <option value="legal_footer_main">Legal + Footer + Principal</option>
                        </select>
                        <small style="color: var(--wpfs-text-light);">Elige un preset para autocompletar la lista de menús sugeridos.</small>
                    </div>

                    <div class="wpf-form-group">
                        <label for="menus_input">Menús a Crear</label>
                        <textarea name="menus_input" id="menus_input" placeholder="Ingrese un menú por línea."></textarea>
                        <small style="color: var(--wpfs-text-light);">Ingrese un menú por línea. Cada línea será un menú separado.</small>
                    </div>

                    <div class="wpf-button-group">
                        <button type="submit" name="create_menus" class="wpf-btn wpf-btn-primary" title="Crear menús vacíos">
                            🍽️ Crear Menús
                        </button>
                    </div>
                </form>
            </div>

            <!-- Homepage Settings Section -->
            <div class="wpf-card">
                <div class="wpf-card-header">
                    <span class="wpf-card-icon">🏠</span>
                    <h2 class="wpf-card-title">Configurar Página Principal y Blogs</h2>
                </div>
                <p class="wpf-card-description">Establece qué páginas usar como página principal y página de blogs</p>

                <form id="homepage-form" method="post" action="">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce'); ?>

                    <div class="wpf-form-group">
                        <label for="homepage_page">Página Principal</label>
                        <select name="homepage_page" id="homepage_page">
                            <option value="">-- Seleccionar Página --</option>
                            <?php
                            $pages = get_pages();
                            $current_homepage = get_option('page_on_front');
                            foreach ($pages as $page) {
                                $selected = ($page->ID == $current_homepage) ? 'selected' : '';
                                echo '<option value="' . esc_attr($page->ID) . '" ' . $selected . '>' . esc_html($page->post_title) . '</option>';
                            }
                            ?>
                        </select>
                        <small style="color: var(--wpfs-text-light);">Selecciona la página que quieres usar como página principal de tu sitio</small>
                    </div>

                    <div class="wpf-form-group">
                        <label for="blog_page">Página de Blogs</label>
                        <select name="blog_page" id="blog_page">
                            <option value="">-- Seleccionar Página --</option>
                            <?php
                            $current_blogpage = get_option('page_for_posts');
                            foreach ($pages as $page) {
                                $selected = ($page->ID == $current_blogpage) ? 'selected' : '';
                                echo '<option value="' . esc_attr($page->ID) . '" ' . $selected . '>' . esc_html($page->post_title) . '</option>';
                            }
                            ?>
                        </select>
                        <small style="color: var(--wpfs-text-light);">Selecciona la página donde se mostrarán tus entradas de blog</small>
                    </div>

                    <div class="wpf-button-group">
                        <button type="submit" name="set_homepage" class="wpf-btn wpf-btn-primary" title="Establecer las páginas seleccionadas como página principal y página de blogs">
                            🏠 Establecer Páginas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Tab Content: SEO -->
    <div id="seo" class="wpf-tab-content <?php echo ($active_tab === 'seo') ? 'active' : ''; ?>">
        <?php
        $yoast_ai_api_key = get_option('wp_fast_setup_yoast_ai_api_key', '');
        $yoast_ai_model = get_option('wp_fast_setup_yoast_ai_model', 'gpt-4o-mini');
        $yoast_ai_models = class_exists('WP_Fast_Setup_Yoast_AI') ? WP_Fast_Setup_Yoast_AI::get_available_models() : array();
        $yoast_model_supports_browsing = class_exists('WP_Fast_Setup_Yoast_AI') ? WP_Fast_Setup_Yoast_AI::get_model_supports_browsing($yoast_ai_model) : false;
        $known_model_ids = array();
        foreach ($yoast_ai_models as $group_models) {
            foreach ($group_models as $model) {
                $known_model_ids[] = $model['id'] ?? '';
            }
        }
        $is_custom_model = !in_array($yoast_ai_model, $known_model_ids, true);
        ?>
        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🤖</span>
                <h2 class="wpf-card-title">Yoast AI Filler</h2>
            </div>
            <p class="wpf-card-description">
                Genera con IA el título SEO, meta description y focus keyphrase y los guarda en Yoast SEO. Incluye generación masiva para todas las páginas.
                <?php if (!defined('WPSEO_VERSION')) : ?>
                    <br><small style="color: var(--wpfs-warning);">Yoast SEO no está activo actualmente. Actívalo para poder guardar los datos.</small>
                <?php endif; ?>
            </p>

            <form id="yoast-ai-settings-form" method="post" action="">
                <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_yoast_ai'); ?>

                <div class="wpf-form-group">
                    <label for="yoast_ai_api_key">OpenAI API Key</label>
                    <input type="password" id="yoast_ai_api_key" name="yoast_ai_api_key" autocomplete="new-password"
                        value="<?php echo esc_attr($yoast_ai_api_key); ?>" style="max-width: 600px;">
                </div>

                <div class="wpf-form-group">
                    <label for="yoast_ai_model_select">Modelo</label>
                    <select id="yoast_ai_model_select" name="yoast_ai_model_select" style="max-width: 340px;">
                        <optgroup label="Modelos rápidos">
                            <?php foreach (($yoast_ai_models['fast'] ?? array()) as $model) : ?>
                                <option value="<?php echo esc_attr($model['id']); ?>" data-browsing="<?php echo !empty($model['supports_browsing']) ? '1' : '0'; ?>" <?php selected($yoast_ai_model, $model['id']); ?>>
                                    <?php echo esc_html($model['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Modelos pro">
                            <?php foreach (($yoast_ai_models['pro'] ?? array()) as $model) : ?>
                                <option value="<?php echo esc_attr($model['id']); ?>" data-browsing="<?php echo !empty($model['supports_browsing']) ? '1' : '0'; ?>" <?php selected($yoast_ai_model, $model['id']); ?>>
                                    <?php echo esc_html($model['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Modelos con browsing">
                            <?php foreach (($yoast_ai_models['browsing'] ?? array()) as $model) : ?>
                                <option value="<?php echo esc_attr($model['id']); ?>" data-browsing="<?php echo !empty($model['supports_browsing']) ? '1' : '0'; ?>" <?php selected($yoast_ai_model, $model['id']); ?>>
                                    <?php echo esc_html($model['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <option value="custom" <?php selected($is_custom_model); ?>>Custom model</option>
                    </select>
                    <small style="color: var(--wpfs-text-light);">El browsing lo hace el modelo si lo soporta.</small>
                </div>

                <div class="wpf-form-group" id="yoast-ai-model-custom-wrapper" style="display: <?php echo $is_custom_model ? 'block' : 'none'; ?>;">
                    <label for="yoast_ai_model_custom">Modelo personalizado</label>
                    <input type="text" id="yoast_ai_model_custom" name="yoast_ai_model_custom"
                        value="<?php echo esc_attr($is_custom_model ? $yoast_ai_model : ''); ?>" style="max-width: 340px;">
                </div>

                <div class="wpf-button-group">
                    <button type="submit" class="wpf-btn wpf-btn-primary">💾 Guardar configuración</button>
                    <span id="yoast-ai-settings-status" class="wpf-footer-status"></span>
                </div>
            </form>

            <hr style="margin: 20px 0;">

            <div class="wpf-form-group">
                <label for="yoast-ai-bulk-context">Contexto global</label>
                <textarea id="yoast-ai-bulk-context" rows="4" style="max-width: 600px;" required></textarea>
                <small style="color: var(--wpfs-text-light);">Obligatorio. Si pones nombre + ciudad, se intentará mencionarlo en páginas clave.</small>
            </div>
            <div class="wpf-form-group">
                <label for="yoast-ai-bulk-keyword">Frase clave objetivo (base)</label>
                <input id="yoast-ai-bulk-keyword" class="regular-text" type="text" placeholder="Ej: jardinería Mallorca" style="max-width: 600px;">
                <small style="color: var(--wpfs-text-light);">Se adapta por página (ej: contacto/servicios/...).</small>
            </div>

            <div class="wpf-form-group">
                <label>
                    <input type="checkbox" id="yoast-ai-advanced-toggle">
                    Activar modo avanzado (opcional)
                </label>
                <small style="color: var(--wpfs-text-light);">Aporta contexto estratégico para mejorar CTR. No rompe el modo base.</small>
            </div>

            <div id="yoast-ai-advanced-fields" style="display:none;">
                <div class="wpf-form-group">
                    <button type="button" class="wpf-btn wpf-btn-secondary" id="yoast-ai-advanced-autofill">✨ Autorrellenar con IA</button>
                    <label style="display:block;margin-top:8px;opacity:<?php echo $yoast_model_supports_browsing ? '1' : '0.6'; ?>;">
                        <input type="checkbox" id="yoast-ai-autofill-browsing" <?php echo $yoast_model_supports_browsing ? '' : 'disabled'; ?>>
                        Usar browsing del modelo (si está disponible)
                    </label>
                    <span id="yoast-ai-advanced-autofill-status" class="wpf-footer-status"></span>
                    <div id="yoast-ai-advanced-autofill-explain" style="margin-top:8px;color:var(--wpfs-text-light);font-size:13px;white-space:pre-wrap;"></div>
                </div>

                <div class="wpf-form-group">
                    <label for="yoast-ai-competitors">URLs de competidores (1 por línea)</label>
                    <textarea id="yoast-ai-competitors" rows="3" placeholder="https://competidor1.com\nhttps://competidor2.com" style="max-width: 600px;"></textarea>
                </div>
                <div class="wpf-form-group">
                    <label for="yoast-ai-reference-titles">Meta titles de referencia (1 por línea)</label>
                    <textarea id="yoast-ai-reference-titles" rows="3" style="max-width: 600px;"></textarea>
                </div>
                <div class="wpf-form-group">
                    <label for="yoast-ai-reference-descriptions">Meta descriptions de referencia (1 por línea)</label>
                    <textarea id="yoast-ai-reference-descriptions" rows="3" style="max-width: 600px;"></textarea>
                </div>
                <div class="wpf-form-group">
                    <label for="yoast-ai-value-prop">Propuesta de valor diferencial</label>
                    <textarea id="yoast-ai-value-prop" rows="2" style="max-width: 600px;"></textarea>
                </div>
                <div class="wpf-form-group">
                    <label for="yoast-ai-page-intent">Objetivo / intención por defecto</label>
                    <select id="yoast-ai-page-intent" style="max-width: 320px;">
                        <option value="auto">Auto</option>
                        <option value="informativa">Informativa</option>
                        <option value="transaccional">Transaccional</option>
                        <option value="navegacional">Navegacional</option>
                        <option value="local">Local</option>
                    </select>
                </div>
            </div>
            <div class="wpf-form-group">
                <label>
                    <input type="checkbox" id="yoast-ai-bulk-overwrite" checked>
                    Sobrescribir existentes
                </label>
            </div>

            <div class="wpf-button-group">
                <button type="button" class="wpf-btn wpf-btn-secondary" id="yoast-ai-bulk-preview">👀 Previsualizar metas</button>
                <button type="button" class="wpf-btn wpf-btn-primary" id="yoast-ai-bulk-save" disabled>💾 Guardar metas</button>
                <span id="yoast-ai-bulk-status" class="wpf-footer-status"></span>
            </div>
            <div id="yoast-ai-bulk-preview-wrapper" style="margin-top: 15px; display: none;">
                <div style="overflow:auto; max-height: 360px; border:1px solid var(--wpfs-border); border-radius:8px;">
                    <table class="widefat fixed striped" style="margin:0;">
                        <thead>
                            <tr>
                                <th>Página</th>
                                <th>Meta Title</th>
                                <th>SEO con variables</th>
                                <th>Meta Description</th>
                                <th>Focus keyphrase</th>
                                <th>Long.</th>
                            </tr>
                        </thead>
                        <tbody id="yoast-ai-bulk-preview-body"></tbody>
                    </table>
                </div>
            </div>
            <pre id="yoast-ai-bulk-log" style="margin-top:10px;max-height:260px;overflow:auto;background:#111;color:#eee;padding:12px;border-radius:8px;display:none;"></pre>
        </div>

        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🛡️</span>
                <h2 class="wpf-card-title">Desindexar páginas legales en Yoast SEO</h2>
            </div>
            <p class="wpf-card-description">
                Marca las páginas legales generadas por Complianz (o cualquier otra) como <strong>noindex</strong> para que Yoast SEO deje de incluirlas en los motores de búsqueda.
                <?php if (!defined('WPSEO_VERSION')) : ?>
                    <br><small style="color: var(--wpfs-warning);">Yoast SEO no está activo actualmente, pero guardaremos la meta correspondiente para que surta efecto en cuanto se active.</small>
                <?php endif; ?>
            </p>

            <?php if (!empty($legal_pages_for_noindex)) : ?>
                <form id="legal-noindex-form" method="post" action="">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce_legal'); ?>

                    <div class="wpf-button-group" style="justify-content:flex-start; flex-wrap:wrap; gap:10px;">
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="legal-select-recommended">Seleccionar recomendadas</button>
                        <button type="button" class="wpf-btn wpf-btn-secondary" id="legal-select-all">Seleccionar todo</button>
                        <button type="button" class="wpf-btn" id="legal-clear-selection">Limpiar selección</button>
                    </div>

                    <div class="wpf-legal-pages-list">
                        <?php foreach ($legal_pages_for_noindex as $legal_page) :
                            $checkbox_id = 'legal-page-' . $legal_page['id'];
                            $is_prechecked = in_array($legal_page['id'], $legal_pages_prechecked, true);
                        ?>
                            <div class="wpf-legal-page">
                                <label for="<?php echo esc_attr($checkbox_id); ?>">
                                    <input type="checkbox"
                                        name="legal_page_ids[]"
                                        id="<?php echo esc_attr($checkbox_id); ?>"
                                        value="<?php echo esc_attr($legal_page['id']); ?>"
                                        <?php checked($is_prechecked); ?>
                                        data-recommended="<?php echo !empty($legal_page['recommended']) ? '1' : '0'; ?>"
                                        data-noindex="<?php echo !empty($legal_page['already_noindex']) ? '1' : '0'; ?>">
                                    <span><?php echo esc_html($legal_page['title']); ?></span>
                                </label>
                                <div class="wpf-legal-tags">
                                    <?php if (!empty($legal_page['recommended'])) : ?>
                                        <span class="wpf-legal-tag wpf-legal-tag--highlight">Recomendada</span>
                                    <?php endif; ?>
                                    <?php if (!empty($legal_page['already_noindex'])) : ?>
                                        <span class="wpf-legal-tag wpf-legal-tag--warning">Ya sin index</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="wpf-button-group">
                        <button type="submit" class="wpf-btn wpf-btn-warning" title="Aplicar la etiqueta noindex a Yoast SEO en las páginas seleccionadas">
                            🚫 Desindexar páginas seleccionadas
                        </button>
                    </div>
                    <span id="legal-noindex-status" class="wpf-footer-status"></span>
                </form>
            <?php else : ?>
                <div class="wpf-notice wpf-notice-info">
                    <span class="wpf-notice-icon">ℹ️</span>
                    <div>No se encontraron páginas publicadas para listar. Crea tus documentos legales con Complianz y vuelve a intentarlo.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Tab Content: Templates -->
    <div id="templates" class="wpf-tab-content <?php echo ($active_tab === 'templates') ? 'active' : ''; ?>">
        <div class="wpf-card">
            <div class="wpf-card-header">
                <span class="wpf-card-icon">🎨</span>
                <h2 class="wpf-card-title">Templates de Elementor</h2>
            </div>
            <p class="wpf-card-description">Crea headers, footers y páginas usando templates predefinidos de Elementor</p>

            <div class="wpf-button-group">
                <form method="post" action="" style="display: inline;">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce'); ?>
                    <button type="submit" name="create_header" class="wpf-btn wpf-btn-primary" title="Crear un header profesional con Elementor usando templates predefinidos">
                        🎨 Crear Header
                    </button>
                </form>

                <form method="post" action="" style="display: inline;">
                    <?php wp_nonce_field('wp_fast_setup_action', 'wp_fast_setup_nonce'); ?>
                    <button type="submit" name="create_footer" class="wpf-btn wpf-btn-primary" title="Crear un footer profesional con Elementor usando templates predefinidos">
                        🎨 Crear Footer
                    </button>
                </form>
            </div>

            <div class="wpf-maintenance-actions">
                <div class="wpf-maintenance-action">
                    <button type="button" class="wpf-btn wpf-btn-secondary" id="wpfs-delete-inactive-themes" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_fast_setup_delete_inactive_themes')); ?>" title="Eliminar todos los temas instalados que no estén activos actualmente.">
                        🧹 Borrar temas no activos
                    </button>
                    <span id="wpfs-delete-inactive-themes-status" class="wpf-footer-status"></span>
                </div>
                <div class="wpf-maintenance-action">
                    <button type="button" class="wpf-btn wpf-btn-secondary" id="wpfs-delete-inactive-plugins" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_fast_setup_delete_inactive_plugins')); ?>" title="Eliminar todos los plugins instalados que no estén activos actualmente.">
                        🧽 Borrar plugins no activos
                    </button>
                    <span id="wpfs-delete-inactive-plugins-status" class="wpf-footer-status"></span>
                </div>
            </div>

            <div class="wpf-card" style="margin-top: 30px; border-left: 4px solid var(--wpfs-warning); background: #fefefe;">
                <div class="wpf-card-header">
                    <span class="wpf-card-icon">⚠️</span>
                    <h2 class="wpf-card-title">Eliminar Plugin</h2>
                </div>
                <p class="wpf-card-description">Esta acción eliminará permanentemente el plugin WP Fast Setup de tu instalación de WordPress.</p>

                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('wp_fast_setup_delete_plugin', 'wp_fast_setup_delete_nonce'); ?>
                    <input type="hidden" name="action" value="wp_fast_setup_delete_plugin">
                    <div class="wpf-button-group">
                        <button type="submit" name="wp_fast_setup_delete_plugin" class="wpf-btn wpf-btn-warning"
                            onclick="return confirm('¿Estás seguro de que quieres eliminar permanentemente el plugin WP Fast Setup? Esta acción no se puede deshacer.');"
                            title="Eliminar completamente WP Fast Setup y todos sus archivos (acción irreversible)">
                            🗑️ Eliminar Permanentemente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="wpf-footer">
        <div class="wpf-footer-title">
            <span>⬇️</span>
            <span>Descargas de Configuración (JSON)</span>
        </div>
        <div class="wpf-footer-links">
            <a href="<?php echo esc_url(WP_FAST_SETUP_PLUGIN_URL . 'includes/data/admin-site-enhancements-ase-settings-2025-10-14-0818.json'); ?>" download>
                Descargar configuración ASE (JSON)
            </a>
            <a href="<?php echo esc_url(WP_FAST_SETUP_PLUGIN_URL . 'includes/data/wp-rocket-settings-fast-2025-02-07-67a5ca0c3a004.json'); ?>" download>
                Descargar configuración WP Rocket (JSON)
            </a>
        </div>
        <div class="wpf-footer-actions">
            <button type="button" class="wpf-btn wpf-btn-secondary" id="wpfs-import-kit-logos" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_fast_setup_import_media')); ?>">
                🖼️ Añadir logos Kit Digital
            </button>
            <span id="wpfs-import-kit-logos-status" class="wpf-footer-status"></span>
        </div>
    </footer>
</div>

<?php settings_errors('wp_fast_setup_messages'); ?>