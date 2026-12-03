/* assets/js/news-wysiwyg.js
 * Éditeur WYSIWYG pour le champ "Contenu" des actualités (admin).
 * - TinyMCE (chargé via CDN avant ce fichier)
 * - Bouton "Insérer un document PDF" : liste les fichiers de assets/docs/
 *   (via includes/list_media.php?type=pdf) + upload d'un nouveau PDF
 *   (via includes/upload_doc.php), puis insertion d'un lien dans l'éditeur.
 *
 * Prérequis globaux définis par la page PHP :
 *   window.newsEditorBaseUrl  (BASE_URL)
 *   window.newsEditorCsrf     (token CSRF)
 */

(function () {
    'use strict';

    var baseUrl = window.newsEditorBaseUrl || '/';
    var csrf    = window.newsEditorCsrf || '';

    /* ---------- Initialisation TinyMCE ---------- */
    window.initNewsEditor = function (selector) {
        if (typeof tinymce === 'undefined') {
            console.warn('TinyMCE non chargé');
            return;
        }
        tinymce.init({
            selector: selector,
            height: 420,
            menubar: false,
            branding: false,
            plugins: 'link lists code',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link unlink | doc | removeformat | code',
            content_style: 'body { font-family: Segoe UI, Arial, sans-serif; font-size: 15px; }',
            relative_urls: false,
            remove_script_host: false,
            convert_urls: false,
            setup: function (editor) {
                editor.ui.registry.addButton('doc', {
                    icon: 'browse',
                    tooltip: 'Insérer un document PDF',
                    onAction: function () { openDocPicker(editor); }
                });
            }
        });
    };

    /* ---------- Modal de sélection / upload de document ---------- */
    function openDocPicker(editor) {
        var existing = document.getElementById('news-doc-picker');
        if (existing) existing.remove();

        var overlay = document.createElement('div');
        overlay.id = 'news-doc-picker';
        overlay.style.cssText = 'position:fixed;inset:0;z-index:100000;display:flex;align-items:center;justify-content:center;padding:16px;';
        overlay.innerHTML =
            '<div style="position:absolute;inset:0;background:rgba(10,10,25,.65);"></div>' +
            '<div style="position:relative;background:#fff;border-radius:12px;width:min(92vw,720px);max-height:86vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.45);">' +
                '<div style="display:flex;justify-content:space-between;align-items:center;padding:14px 20px;border-bottom:1px solid #e2e8f0;">' +
                    '<strong style="font-size:1rem;color:#1e293b;">Insérer un document PDF</strong>' +
                    '<button type="button" data-close style="background:none;border:none;font-size:1.5rem;cursor:pointer;color:#64748b;line-height:1;">&times;</button>' +
                '</div>' +
                '<div style="padding:16px 20px;overflow-y:auto;">' +
                    '<div style="margin-bottom:1rem;">' +
                        '<input type="text" data-filter placeholder="Filtrer par nom de fichier..." style="width:100%;padding:.55rem .8rem;border:1px solid #d0d0e0;border-radius:8px;font-size:.9rem;">' +
                    '</div>' +
                    '<div data-upload-box style="margin-bottom:1rem;padding:14px;border:1px dashed #cbd5e1;border-radius:8px;background:#f8fafc;">' +
                        '<label style="font-size:.85rem;font-weight:600;color:#475569;display:block;margin-bottom:.4rem;">Téléverser un nouveau PDF (max 5 Mo)</label>' +
                        '<div style="display:flex;gap:.5rem;">' +
                            '<input type="file" data-file accept="application/pdf" style="flex:1;font-size:.85rem;">' +
                            '<button type="button" data-upload class="btn btn-sm btn-primary" style="white-space:nowrap;">Téléverser</button>' +
                        '</div>' +
                    '</div>' +
                    '<div data-list style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:8px;"><p class="text-muted small">Chargement...</p></div>' +
                '</div>' +
            '</div>';

        document.body.appendChild(overlay);

        var closeBtn = overlay.querySelector('[data-close]');
        var filterEl = overlay.querySelector('[data-filter]');
        var listEl   = overlay.querySelector('[data-list]');
        var fileEl   = overlay.querySelector('[data-file]');
        var uploadBtn = overlay.querySelector('[data-upload]');

        function close() { overlay.remove(); }
        closeBtn.addEventListener('click', close);
        overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });

        var allFiles = null;
        function loadFiles() {
            fetch(baseUrl + 'includes/list_media.php?type=pdf')
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    allFiles = data.files || [];
                    renderFiles(allFiles);
                })
                .catch(function () {
                    listEl.innerHTML = '<p class="text-muted small">Erreur de chargement</p>';
                });
        }

        function renderFiles(files) {
            var f = filterEl.value.trim().toLowerCase();
            var shown = files.filter(function (file) {
                return !f || file.name.toLowerCase().indexOf(f) !== -1;
            }).slice(0, 200);

            if (!shown.length) {
                listEl.innerHTML = '<p class="text-muted small">Aucun document trouvé</p>';
                return;
            }

            listEl.innerHTML = shown.map(function (file) {
                var sizeKb = Math.max(1, Math.round(file.size / 1024));
                return '<button type="button" data-pick="' + escapeAttr(file.url) + '" data-name="' + escapeAttr(file.name) + '" ' +
                    'style="display:flex;align-items:center;gap:.6rem;padding:.55rem .7rem;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;cursor:pointer;text-align:left;transition:border-color .15s,background .15s;" ' +
                    'onmouseover="this.style.borderColor=\'#96bf11\';this.style.background=\'#f8fce8\';" ' +
                    'onmouseout="this.style.borderColor=\'#e2e8f0\';this.style.background=\'#f8fafc\';">' +
                    '<i class="fas fa-file-pdf" style="color:#c0392b;font-size:1.1rem;"></i>' +
                    '<span style="flex:1;font-size:.8rem;color:#1e293b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escapeHtml(file.name) + '</span>' +
                    '<span style="font-size:.72rem;color:#64748b;">' + sizeKb + ' Ko</span>' +
                    '</button>';
            }).join('');

            listEl.querySelectorAll('[data-pick]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var url  = btn.getAttribute('data-pick');
                    var name = btn.getAttribute('data-name');
                    editor.insertContent(
                        '<p><a href="' + escapeAttr(url) + '" target="_blank" rel="noopener">' +
                        '<i class="fas fa-file-pdf"></i> ' + escapeHtml(name) + '</a></p>'
                    );
                    close();
                });
            });
        }

        filterEl.addEventListener('input', function () {
            if (allFiles) renderFiles(allFiles);
        });

        uploadBtn.addEventListener('click', function () {
            var f = fileEl.files && fileEl.files[0];
            if (!f) { alert('Choisissez un fichier PDF'); return; }

            var fd = new FormData();
            fd.append('csrf_token', csrf);
            fd.append('file', f);

            uploadBtn.disabled = true;
            uploadBtn.textContent = 'Envoi...';

            fetch(baseUrl + 'includes/upload_doc.php', {
                method: 'POST',
                body: fd
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Téléverser';
                if (data.success) {
                    editor.insertContent(
                        '<p><a href="' + escapeAttr(data.url) + '" target="_blank" rel="noopener">' +
                        '<i class="fas fa-file-pdf"></i> ' + escapeHtml(data.name) + '</a></p>'
                    );
                    close();
                } else {
                    alert(data.message || 'Erreur lors du téléversement');
                }
            })
            .catch(function () {
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Téléverser';
                alert('Erreur réseau');
            });
        });

        loadFiles();
    }

    function escapeHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function escapeAttr(s) {
        return escapeHtml(s).replace(/'/g, '&#39;');
    }
})();
