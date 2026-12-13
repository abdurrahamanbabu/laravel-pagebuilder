/**
 * Laravel Page Builder – Editor Application
 * Phase 2: Three-panel editor, drag-and-drop, settings, history
 */
(function () {
    'use strict';

    // ------------------------------------------------------------------
    // State
    // ------------------------------------------------------------------
    const state = {
        content: null,          // full page JSON
        selectedId: null,       // currently selected element id
        device: 'desktop',      // desktop | tablet | mobile
        history: [],
        historyIndex: -1,
        maxHistory: 50,
        isDirty: false,
        isSaving: false,
        sortables: [],
        clipboard: null, // copied element JSON
    };

    const config = window.PageBuilderConfig || {};
    const widgets = window.PageBuilderWidgets || [];
    const widgetMap = {};
    widgets.forEach(w => { widgetMap[w.name] = w; });

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------
    function uid() {
        return 'el_' + Math.random().toString(36).slice(2, 10) + Date.now().toString(36).slice(-4);
    }

    function deepClone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function findElement(elements, id) {
        for (let i = 0; i < elements.length; i++) {
            if (elements[i].id === id) return { element: elements[i], parent: elements, index: i };
            if (elements[i].children && elements[i].children.length) {
                const found = findElement(elements[i].children, id);
                if (found) return found;
            }
        }
        return null;
    }

    function getWidgetDef(type) {
        return widgetMap[type] || null;
    }

    function emptyContent() {
        return {
            version: '1.0.0',
            meta: {
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString(),
                editor_version: '1.0.0',
            },
            settings: { background: null, custom_css: null, custom_js: null },
            elements: [],
        };
    }

    // ------------------------------------------------------------------
    // History (Undo / Redo)
    // ------------------------------------------------------------------
    function pushHistory() {
        if (!config.history) return;
        // Truncate future if we undid
        state.history = state.history.slice(0, state.historyIndex + 1);
        state.history.push(deepClone(state.content));
        if (state.history.length > state.maxHistory) {
            state.history.shift();
        } else {
            state.historyIndex++;
        }
        updateHistoryButtons();
    }

    function undo() {
        if (state.historyIndex <= 0) return;
        state.historyIndex--;
        state.content = deepClone(state.history[state.historyIndex]);
        state.selectedId = null;
        renderCanvas();
        updateSettingsPanel();
        updateHistoryButtons();
        markDirty();
    }

    function redo() {
        if (state.historyIndex >= state.history.length - 1) return;
        state.historyIndex++;
        state.content = deepClone(state.history[state.historyIndex]);
        state.selectedId = null;
        renderCanvas();
        updateSettingsPanel();
        updateHistoryButtons();
        markDirty();
    }

    function updateHistoryButtons() {
        const undoBtn = document.getElementById('pb-undo');
        const redoBtn = document.getElementById('pb-redo');
        if (undoBtn) undoBtn.disabled = state.historyIndex <= 0;
        if (redoBtn) redoBtn.disabled = state.historyIndex >= state.history.length - 1;
    }

    // ------------------------------------------------------------------
    // Dirty / Save indicator
    // ------------------------------------------------------------------
    function markDirty() {
        state.isDirty = true;
        const el = document.getElementById('pb-save-indicator');
        if (el) {
            el.textContent = 'Unsaved changes';
            el.className = 'pb-save-indicator';
        }
    }

    function markSaved() {
        state.isDirty = false;
        const el = document.getElementById('pb-save-indicator');
        if (el) {
            el.textContent = 'Saved';
            el.className = 'pb-save-indicator is-saved';
            setTimeout(() => { if (!state.isDirty) el.textContent = ''; }, 2500);
        }
    }

    // ------------------------------------------------------------------
    // Canvas rendering
    // ------------------------------------------------------------------
    function renderCanvas() {
        const inner = document.getElementById('pb-canvas-inner');
        const empty = document.getElementById('pb-empty-state');
        if (!inner) return;

        // Destroy previous sortables
        state.sortables.forEach(s => { try { s.destroy(); } catch (e) {} });
        state.sortables = [];

        const elements = state.content.elements || [];

        if (elements.length === 0) {
            inner.innerHTML = '';
            if (empty) {
                empty.classList.remove('is-hidden');
                inner.appendChild(empty);
            }
            initRootSortable(inner);
            return;
        }

        if (empty) empty.classList.add('is-hidden');

        inner.innerHTML = elements.map(el => renderElementHtml(el)).join('');

        // Bind selection + actions
        inner.querySelectorAll('.pb-element').forEach(node => {
            node.addEventListener('click', onElementClick);
        });
        inner.querySelectorAll('[data-action]').forEach(btn => {
            btn.addEventListener('click', onElementAction);
        });

        // Sortables for root and all containers
        initRootSortable(inner);
        inner.querySelectorAll('[data-dropzone]').forEach(zone => {
            initContainerSortable(zone);
        });

        // Restore selection outline
        if (state.selectedId) {
            const sel = inner.querySelector(`[data-id="${state.selectedId}"]`);
            if (sel) sel.classList.add('is-selected');
        }
    }

    function renderElementHtml(el) {
        const def = getWidgetDef(el.type);
        const isContainer = def ? def.is_container : false;
        const title = def ? def.title : el.type;
        const settings = el.settings || {};
        const content = settings.content || {};
        const children = el.children || [];

        let body = '';

        switch (el.type) {
            case 'heading':
                body = `<div class="pb-el-heading" data-tag="${esc(content.tag || 'h2')}" style="text-align:${esc(content.alignment || 'left')}">${esc(content.title || 'Heading')}</div>`;
                break;
            case 'text-editor':
                body = `<div class="pb-el-text">${esc(content.content || 'Text content...')}</div>`;
                break;
            case 'image':
                body = content.src
                    ? `<div class="pb-el-image"><img src="${esc(content.src)}" alt="${esc(content.alt || '')}"></div>`
                    : `<div class="pb-el-image"><div class="pb-el-image-placeholder">Drop or set an image</div></div>`;
                break;
            case 'button':
                body = `<div class="pb-el-button" style="text-align:${esc(content.alignment || 'left')}"><span class="pb-btn-preview">${esc(content.label || 'Button')}</span></div>`;
                break;
            case 'divider':
                body = `<div class="pb-el-divider"><hr></div>`;
                break;
            case 'spacer':
                body = `<div class="pb-el-spacer" style="height:${parseInt(content.height || 40, 10)}px"></div>`;
                break;
            case 'html':
                body = `<div class="pb-generic-widget">&lt;HTML&gt; block</div>`;
                break;
            case 'container':
            case 'section':
            case 'inner-container':
                body = `<div class="pb-el-${el.type} ${children.length ? '' : 'is-empty'}" data-dropzone="1">
                    ${children.map(c => renderElementHtml(c)).join('') || ''}
                </div>`;
                break;
            case 'columns': {
                const cols = parseInt(content.columns || 2, 10);
                // Distribute existing children into columns (simple round-robin for preview)
                const colHtml = [];
                for (let i = 0; i < cols; i++) {
                    const colChildren = children.filter((_, idx) => idx % cols === i);
                    colHtml.push(`<div class="pb-column" data-dropzone="1">${colChildren.map(c => renderElementHtml(c)).join('')}</div>`);
                }
                body = `<div class="pb-el-columns">${colHtml.join('')}</div>`;
                break;
            }
            default:
                body = `<div class="pb-generic-widget">${esc(title)}</div>`;
        }

        // Apply basic style from desktop
        const style = (settings.style && settings.style.desktop) || {};
        const styleAttr = buildInlineStyle(style);

        return `
            <div class="pb-element" data-id="${esc(el.id)}" data-type="${esc(el.type)}" style="${styleAttr}">
                <div class="pb-element-overlay"></div>
                <div class="pb-element-label">${esc(title)}</div>
                <div class="pb-element-actions-bar">
                    <button type="button" class="pb-element-action-btn" data-action="duplicate" data-id="${esc(el.id)}" title="Duplicate">⧉</button>
                    <button type="button" class="pb-element-action-btn is-danger" data-action="delete" data-id="${esc(el.id)}" title="Delete">×</button>
                </div>
                ${body}
            </div>
        `;
    }

    function buildInlineStyle(style) {
        const parts = [];
        if (style.text_color) parts.push(`color:${style.text_color}`);
        if (style.background_color) parts.push(`background-color:${style.background_color}`);
        if (style.font_size) parts.push(`font-size:${style.font_size}px`);
        if (style.font_weight) parts.push(`font-weight:${style.font_weight}`);
        if (style.text_align) parts.push(`text-align:${style.text_align}`);
        if (style.opacity != null && style.opacity !== '') parts.push(`opacity:${style.opacity}`);
        if (style.border_radius) parts.push(`border-radius:${style.border_radius}px`);
        if (style.padding) {
            const p = style.padding;
            parts.push(`padding:${p.top || 0}px ${p.right || 0}px ${p.bottom || 0}px ${p.left || 0}px`);
        }
        if (style.margin) {
            const m = style.margin;
            parts.push(`margin:${m.top || 0}px ${m.right || 0}px ${m.bottom || 0}px ${m.left || 0}px`);
        }
        return parts.join(';');
    }

    function esc(str) {
        if (str == null) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ------------------------------------------------------------------
    // Sortable (drag & drop)
    // ------------------------------------------------------------------
    function initRootSortable(container) {
        if (typeof Sortable === 'undefined') return;

        const s = Sortable.create(container, {
            group: { name: 'pb-elements', pull: true, put: true },
            animation: 150,
            ghostClass: 'pb-sortable-ghost',
            chosenClass: 'pb-sortable-chosen',
            handle: '.pb-element',
            draggable: '.pb-element',
            filter: '.pb-empty-state, .pb-element-actions-bar, .pb-element-label, .pb-element-overlay',
            preventOnFilter: false,
            onAdd: function (evt) {
                handleSortableAdd(evt, state.content.elements);
            },
            onUpdate: function (evt) {
                handleSortableUpdate(evt, state.content.elements);
            },
            onEnd: function () {
                // sync already done in onAdd/onUpdate
            },
        });
        state.sortables.push(s);
    }

    function initContainerSortable(zone) {
        if (typeof Sortable === 'undefined') return;

        const parentEl = zone.closest('.pb-element');
        if (!parentEl) return;
        const parentId = parentEl.dataset.id;

        const s = Sortable.create(zone, {
            group: { name: 'pb-elements', pull: true, put: true },
            animation: 150,
            ghostClass: 'pb-sortable-ghost',
            chosenClass: 'pb-sortable-chosen',
            draggable: '.pb-element',
            filter: '.pb-element-actions-bar, .pb-element-label, .pb-element-overlay',
            preventOnFilter: false,
            onAdd: function (evt) {
                const found = findElement(state.content.elements, parentId);
                if (!found) return;
                if (!found.element.children) found.element.children = [];
                handleSortableAdd(evt, found.element.children);
            },
            onUpdate: function (evt) {
                const found = findElement(state.content.elements, parentId);
                if (!found) return;
                if (!found.element.children) found.element.children = [];
                handleSortableUpdate(evt, found.element.children);
            },
        });
        state.sortables.push(s);
    }

    function handleSortableAdd(evt, targetArray) {
        // Coming from sidebar (new widget)
        if (evt.from && evt.from.classList.contains('pb-widget-grid') === false && evt.item.dataset.widget) {
            // dragged from sidebar via HTML5 drag – handled separately
        }

        // If the item was a clone from sidebar (we use a different path)
        // For intra-canvas moves Sortable gives us the DOM node; we need to reorder the JSON.
        const id = evt.item.dataset.id;
        if (!id) {
            // New element from sidebar – create it
            const type = evt.item.dataset.widget;
            if (type) {
                const newEl = createElement(type);
                targetArray.splice(evt.newIndex, 0, newEl);
                pushHistory();
                markDirty();
                renderCanvas();
                selectElement(newEl.id);
                return;
            }
        }

        // Existing element moved between lists
        // Remove from old location and insert into new
        const found = findElement(state.content.elements, id);
        if (found) {
            const [moved] = found.parent.splice(found.index, 1);
            targetArray.splice(evt.newIndex, 0, moved);
            pushHistory();
            markDirty();
            renderCanvas();
            selectElement(id);
        }
    }

    function handleSortableUpdate(evt, targetArray) {
        // Reorder within same list
        const id = evt.item.dataset.id;
        if (!id) return;
        const oldIdx = evt.oldIndex;
        const newIdx = evt.newIndex;
        if (oldIdx === newIdx) return;

        const item = targetArray.splice(oldIdx, 1)[0];
        targetArray.splice(newIdx, 0, item);
        pushHistory();
        markDirty();
        // No full re-render needed for pure reorder, but keep JSON in sync
    }

    // HTML5 drag from sidebar
    function initSidebarDrag() {
        document.querySelectorAll('.pb-widget-item').forEach(item => {
            item.addEventListener('dragstart', function (e) {
                e.dataTransfer.setData('text/plain', item.dataset.widget);
                e.dataTransfer.effectAllowed = 'copy';
                item.classList.add('is-dragging');
            });
            item.addEventListener('dragend', function () {
                item.classList.remove('is-dragging');
            });
        });

        const canvas = document.getElementById('pb-canvas-inner');
        if (!canvas) return;

        canvas.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'copy';
        });

        canvas.addEventListener('drop', function (e) {
            e.preventDefault();
            const type = e.dataTransfer.getData('text/plain');
            if (!type || !widgetMap[type]) return;

            // Determine drop target (container or root)
            let targetArray = state.content.elements;
            let targetNode = e.target.closest('[data-dropzone]');
            if (targetNode) {
                const parentEl = targetNode.closest('.pb-element');
                if (parentEl) {
                    const found = findElement(state.content.elements, parentEl.dataset.id);
                    if (found) {
                        if (!found.element.children) found.element.children = [];
                        targetArray = found.element.children;
                    }
                }
            }

            const newEl = createElement(type);
            targetArray.push(newEl);
            pushHistory();
            markDirty();
            renderCanvas();
            selectElement(newEl.id);
        });
    }

    function createElement(type) {
        const def = getWidgetDef(type);
        return {
            id: uid(),
            type: type,
            settings: deepClone(def ? def.default_settings : { content: {}, style: { desktop: {}, tablet: {}, mobile: {} }, advanced: {} }),
            children: [],
        };
    }

    // ------------------------------------------------------------------
    // Selection
    // ------------------------------------------------------------------
    function onElementClick(e) {
        e.stopPropagation();
        const el = e.currentTarget;
        const id = el.dataset.id;
        if (!id) return;
        selectElement(id);
    }

    function selectElement(id) {
        state.selectedId = id;
        document.querySelectorAll('.pb-element.is-selected').forEach(n => n.classList.remove('is-selected'));
        const node = document.querySelector(`.pb-element[data-id="${id}"]`);
        if (node) node.classList.add('is-selected');
        updateSettingsPanel();
    }

    function deselect() {
        state.selectedId = null;
        document.querySelectorAll('.pb-element.is-selected').forEach(n => n.classList.remove('is-selected'));
        updateSettingsPanel();
    }

    function onElementAction(e) {
        e.stopPropagation();
        e.preventDefault();
        const btn = e.currentTarget;
        const action = btn.dataset.action;
        const id = btn.dataset.id;
        if (action === 'delete') deleteElement(id);
        if (action === 'duplicate') duplicateElement(id);
    }

    function deleteElement(id) {
        const found = findElement(state.content.elements, id);
        if (!found) return;
        found.parent.splice(found.index, 1);
        if (state.selectedId === id) state.selectedId = null;
        pushHistory();
        markDirty();
        renderCanvas();
        updateSettingsPanel();
    }

    function duplicateElement(id) {
        const found = findElement(state.content.elements, id);
        if (!found) return;
        const copy = deepClone(found.element);
        // New ids for copy and all descendants
        function reId(el) {
            el.id = uid();
            if (el.children) el.children.forEach(reId);
        }
        reId(copy);
        found.parent.splice(found.index + 1, 0, copy);
        pushHistory();
        markDirty();
        renderCanvas();
        selectElement(copy.id);
    }

    // ------------------------------------------------------------------
    // Settings panel
    // ------------------------------------------------------------------
    function updateSettingsPanel() {
        const empty = document.getElementById('pb-settings-empty');
        const panels = document.getElementById('pb-settings-panels');
        const tabs = document.getElementById('pb-settings-tabs');
        const actions = document.getElementById('pb-element-actions');
        const deselectBtn = document.getElementById('pb-deselect-btn');
        const titleEl = document.getElementById('pb-settings-title');

        if (!state.selectedId) {
            if (empty) empty.style.display = '';
            if (panels) panels.style.display = 'none';
            if (tabs) tabs.style.display = 'none';
            if (actions) actions.style.display = 'none';
            if (deselectBtn) deselectBtn.style.display = 'none';
            if (titleEl) titleEl.textContent = 'Settings';
            return;
        }

        const found = findElement(state.content.elements, state.selectedId);
        if (!found) {
            deselect();
            return;
        }

        const el = found.element;
        const def = getWidgetDef(el.type);
        const title = def ? def.title : el.type;

        if (empty) empty.style.display = 'none';
        if (panels) panels.style.display = '';
        if (tabs) tabs.style.display = 'flex';
        if (actions) actions.style.display = 'flex';
        if (deselectBtn) deselectBtn.style.display = '';
        if (titleEl) titleEl.textContent = title;

        renderControls('content', def ? def.content_controls : [], el.settings.content || {}, 'content');
        renderControls('style', def ? def.style_controls : [], (el.settings.style && el.settings.style[state.device]) || {}, 'style');
        renderControls('advanced', def ? def.advanced_controls : [], el.settings.advanced || {}, 'advanced');
    }

    function renderControls(panelName, controls, values, settingsKey) {
        const panel = document.getElementById('pb-panel-' + panelName);
        if (!panel) return;

        if (!controls || !controls.length) {
            panel.innerHTML = '<p style="color:#9ca3af;font-size:13px;padding:8px 0;">No controls for this tab.</p>';
            return;
        }

        panel.innerHTML = controls.map(ctrl => {
            const val = values[ctrl.name] != null ? values[ctrl.name] : (ctrl.default != null ? ctrl.default : '');
            return renderControlHtml(ctrl, val, settingsKey);
        }).join('');

        // Bind change events
        panel.querySelectorAll('[data-control]').forEach(input => {
            if (input.type === 'file') {
                input.addEventListener('change', async function (e) {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    try {
                        const url = await uploadImage(file);
                        if (!url) return;
                        // Set sibling text input value and trigger change
                        const textInput = panel.querySelector(`input.pb-control-input[data-control="${input.dataset.control}"][data-key="${input.dataset.key}"]`);
                        if (textInput) {
                            textInput.value = url;
                            textInput.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    } catch (err) {
                        alert(err.message || 'Upload failed');
                    }
                });
                return;
            }
            const eventName = input.type === 'color' || input.type === 'range' ? 'input' : 'change';
            input.addEventListener(eventName, onControlChange);
        });
    }

    function renderControlHtml(ctrl, value, settingsKey) {
        const name = ctrl.name;
        const label = ctrl.label || name;
        let field = '';

        switch (ctrl.type) {
            case 'textarea':
                field = `<textarea class="pb-control-textarea" data-control="${esc(name)}" data-key="${esc(settingsKey)}">${esc(value)}</textarea>`;
                break;
            case 'select':
                field = `<select class="pb-control-select" data-control="${esc(name)}" data-key="${esc(settingsKey)}">
                    ${(ctrl.options || []).map(o => `<option value="${esc(o.value)}" ${String(o.value) === String(value) ? 'selected' : ''}>${esc(o.label)}</option>`).join('')}
                </select>`;
                break;
            case 'number':
                field = `<input type="number" class="pb-control-input" data-control="${esc(name)}" data-key="${esc(settingsKey)}" value="${esc(value)}" ${ctrl.min != null ? 'min="'+ctrl.min+'"' : ''} ${ctrl.max != null ? 'max="'+ctrl.max+'"' : ''}>`;
                break;
            case 'color':
                field = `<div class="pb-color-wrap">
                    <input type="color" data-control="${esc(name)}" data-key="${esc(settingsKey)}" value="${esc(value || '#000000')}">
                    <input type="text" class="pb-control-input" data-control="${esc(name)}" data-key="${esc(settingsKey)}" value="${esc(value)}" placeholder="#000000">
                </div>`;
                break;
            case 'toggle':
                field = `<label class="pb-toggle">
                    <input type="checkbox" data-control="${esc(name)}" data-key="${esc(settingsKey)}" ${value ? 'checked' : ''}>
                    <span class="pb-toggle-track"></span>
                    <span>${value ? 'Yes' : 'No'}</span>
                </label>`;
                break;
            case 'slider':
                field = `<div class="pb-slider-wrap">
                    <input type="range" data-control="${esc(name)}" data-key="${esc(settingsKey)}"
                        min="${ctrl.min != null ? ctrl.min : 0}" max="${ctrl.max != null ? ctrl.max : 1}"
                        step="${ctrl.step != null ? ctrl.step : 0.05}" value="${esc(value)}">
                    <span class="pb-slider-value">${esc(value)}</span>
                </div>`;
                break;
            case 'dimensions': {
                const d = value || { top: 0, right: 0, bottom: 0, left: 0 };
                field = `<div class="pb-dimensions">
                    ${['top','right','bottom','left'].map(side => `
                        <div class="pb-dim-field">
                            <label>${side}</label>
                            <input type="number" class="pb-control-input" data-control="${esc(name)}" data-side="${side}" data-key="${esc(settingsKey)}" value="${d[side] || 0}">
                        </div>
                    `).join('')}
                </div>`;
                break;
            }
            case 'url':
                field = `<input type="url" class="pb-control-input" data-control="${esc(name)}" data-key="${esc(settingsKey)}" value="${esc(value)}" placeholder="https://">`;
                if (['src','image','url'].includes(name) || (ctrl.label || '').toLowerCase().includes('image')) {
                    field += `<div style="margin-top:6px"><input type="file" accept="image/*" class="pb-control-file" data-control="${esc(name)}" data-key="${esc(settingsKey)}" style="font-size:12px;width:100%"></div>`;
                }
                break;
            default:
                field = `<input type="text" class="pb-control-input" data-control="${esc(name)}" data-key="${esc(settingsKey)}" value="${esc(value)}">`;
        }

        return `<div class="pb-control">
            <label class="pb-control-label">${esc(label)}${ctrl.unit ? ' ('+ctrl.unit+')' : ''}</label>
            ${field}
        </div>`;
    }

    function onControlChange(e) {
        const input = e.target;
        const name = input.dataset.control;
        const key = input.dataset.key; // content | style | advanced
        if (!name || !state.selectedId) return;

        const found = findElement(state.content.elements, state.selectedId);
        if (!found) return;

        const el = found.element;
        if (!el.settings) el.settings = {};

        let value;
        if (input.type === 'checkbox') {
            value = input.checked;
            // update label text
            const span = input.parentElement.querySelector('span:last-child');
            if (span && !span.classList.contains('pb-toggle-track')) span.textContent = value ? 'Yes' : 'No';
        } else if (input.type === 'number' || input.type === 'range') {
            value = input.value === '' ? null : parseFloat(input.value);
            if (input.type === 'range') {
                const display = input.parentElement.querySelector('.pb-slider-value');
                if (display) display.textContent = value;
            }
        } else {
            value = input.value;
        }

        // Dimensions special case
        if (input.dataset.side) {
            const side = input.dataset.side;
            if (key === 'style') {
                if (!el.settings.style) el.settings.style = { desktop: {}, tablet: {}, mobile: {} };
                if (!el.settings.style[state.device]) el.settings.style[state.device] = {};
                if (!el.settings.style[state.device][name]) el.settings.style[state.device][name] = { top: 0, right: 0, bottom: 0, left: 0 };
                el.settings.style[state.device][name][side] = value || 0;
            } else {
                if (!el.settings[key]) el.settings[key] = {};
                if (!el.settings[key][name]) el.settings[key][name] = { top: 0, right: 0, bottom: 0, left: 0 };
                el.settings[key][name][side] = value || 0;
            }
        } else if (key === 'style') {
            if (!el.settings.style) el.settings.style = { desktop: {}, tablet: {}, mobile: {} };
            if (!el.settings.style[state.device]) el.settings.style[state.device] = {};
            el.settings.style[state.device][name] = value;
        } else if (key === 'content') {
            if (!el.settings.content) el.settings.content = {};
            el.settings.content[name] = value;
        } else if (key === 'advanced') {
            if (!el.settings.advanced) el.settings.advanced = {};
            // Map visibility toggles
            if (name.startsWith('visibility_')) {
                const device = name.replace('visibility_', '');
                if (!el.settings.advanced.visibility) el.settings.advanced.visibility = {};
                el.settings.advanced.visibility[device] = value;
            } else {
                el.settings.advanced[name] = value;
            }
        }

        // Live update canvas without full history push on every keystroke
        renderCanvas();
        // Re-select after re-render
        const node = document.querySelector(`.pb-element[data-id="${state.selectedId}"]`);
        if (node) node.classList.add('is-selected');

        markDirty();
        // Debounced history
        clearTimeout(state._historyTimer);
        state._historyTimer = setTimeout(() => pushHistory(), 600);
    }

    // ------------------------------------------------------------------
    // Device switcher
    // ------------------------------------------------------------------
    function setDevice(device) {
        state.device = device;
        const canvas = document.getElementById('pb-canvas');
        if (canvas) canvas.dataset.device = device;
        document.querySelectorAll('.pb-device-btn').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.device === device);
        });
        // Refresh style controls for current device
        if (state.selectedId) updateSettingsPanel();
    }

    // ------------------------------------------------------------------
    // Save / Publish
    // ------------------------------------------------------------------
    async function saveContent(andPublish) {
        if (state.isSaving) return;
        state.isSaving = true;

        const indicator = document.getElementById('pb-save-indicator');
        if (indicator) {
            indicator.textContent = 'Saving…';
            indicator.className = 'pb-save-indicator is-saving';
        }

        // Update meta
        state.content.meta = state.content.meta || {};
        state.content.meta.updated_at = new Date().toISOString();

        const titleInput = document.getElementById('pb-page-title');
        const title = titleInput ? titleInput.value.trim() : (window.PageBuilderPage && window.PageBuilderPage.title);

        try {
            const res = await fetch(config.saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    title: title,
                    content: state.content,
                }),
            });

            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Save failed');

            markSaved();
            if (data.page && data.page.status) {
                const badge = document.getElementById('pb-status-badge');
                if (badge) {
                    badge.textContent = data.page.status.charAt(0).toUpperCase() + data.page.status.slice(1);
                    badge.className = 'pb-status-badge pb-status-' + data.page.status;
                }
            }

            if (andPublish) {
                await publishPage();
            }
        } catch (err) {
            console.error(err);
            if (indicator) {
                indicator.textContent = 'Save failed';
                indicator.className = 'pb-save-indicator';
            }
            alert('Failed to save: ' + (err.message || 'Unknown error'));
        } finally {
            state.isSaving = false;
        }
    }

    async function publishPage() {
        try {
            const res = await fetch(config.publishUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (res.ok) {
                const badge = document.getElementById('pb-status-badge');
                if (badge) {
                    badge.textContent = 'Published';
                    badge.className = 'pb-status-badge pb-status-published';
                }
                const btn = document.getElementById('pb-publish-btn');
                if (btn) btn.textContent = 'Update';
            }
        } catch (err) {
            console.error('Publish failed', err);
        }
    }

    // ------------------------------------------------------------------
    // Widget search
    // ------------------------------------------------------------------
    function initSearch() {
        const input = document.getElementById('pb-widget-search');
        if (!input) return;
        input.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.pb-widget-item').forEach(item => {
                const title = (item.dataset.title || '').toLowerCase();
                const name = (item.dataset.widget || '').toLowerCase();
                item.classList.toggle('is-hidden', q && !title.includes(q) && !name.includes(q));
            });
        });
    }

    // ------------------------------------------------------------------
    // Category toggles
    // ------------------------------------------------------------------
    function initCategories() {
        document.querySelectorAll('.pb-category-toggle').forEach(btn => {
            btn.addEventListener('click', function () {
                this.classList.toggle('is-open');
            });
        });
    }

    // ------------------------------------------------------------------
    // Settings tabs
    // ------------------------------------------------------------------
    function initTabs() {
        document.querySelectorAll('.pb-tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.pb-tab').forEach(t => t.classList.remove('is-active'));
                document.querySelectorAll('.pb-settings-panel').forEach(p => p.classList.remove('is-active'));
                this.classList.add('is-active');
                const panel = document.querySelector(`.pb-settings-panel[data-panel="${this.dataset.tab}"]`);
                if (panel) panel.classList.add('is-active');
            });
        });
    }

    // ------------------------------------------------------------------
    // Keyboard shortcuts
    // ------------------------------------------------------------------
    function initKeyboard() {
        document.addEventListener('keydown', function (e) {
            const meta = e.ctrlKey || e.metaKey;
            if (meta && e.key === 'z' && !e.shiftKey) {
                e.preventDefault();
                undo();
            }
            if (meta && (e.key === 'y' || (e.key === 'z' && e.shiftKey))) {
                e.preventDefault();
                redo();
            }
            if (meta && e.key === 's') {
                e.preventDefault();
                saveContent(false);
            }
            if (e.key === 'Delete' || e.key === 'Backspace') {
                // Only if not typing in an input
                if (document.activeElement && ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;
                if (state.selectedId) {
                    e.preventDefault();
                    deleteElement(state.selectedId);
                }
            }
            if (e.key === 'Escape') {
                deselect();
            }
            // Copy
            if (meta && e.key === 'c') {
                if (document.activeElement && ['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) return;
                if (state.selectedId) {
                    e.preventDefault();
                    const found = findElement(state.content.elements, state.selectedId);
                    if (found) {
                        state.clipboard = deepClone(found.element);
                    }
                }
            }
            // Paste
            if (meta && e.key === 'v') {
                if (document.activeElement && ['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) return;
                if (state.clipboard) {
                    e.preventDefault();
                    const copy = deepClone(state.clipboard);
                    function reId(el) {
                        el.id = uid();
                        if (el.children) el.children.forEach(reId);
                    }
                    reId(copy);
                    // Paste into selected container or at root
                    let target = state.content.elements;
                    if (state.selectedId) {
                        const found = findElement(state.content.elements, state.selectedId);
                        if (found) {
                            const def = getWidgetDef(found.element.type);
                            if (def && def.is_container) {
                                if (!found.element.children) found.element.children = [];
                                target = found.element.children;
                            } else {
                                // insert after sibling
                                found.parent.splice(found.index + 1, 0, copy);
                                pushHistory();
                                markDirty();
                                renderCanvas();
                                selectElement(copy.id);
                                return;
                            }
                        }
                    }
                    target.push(copy);
                    pushHistory();
                    markDirty();
                    renderCanvas();
                    selectElement(copy.id);
                }
            }
        });
    }

    // ------------------------------------------------------------------
    // Autosave
    // ------------------------------------------------------------------
    function initAutosave() {
        const seconds = parseInt(config.autosave, 10) || 0;
        if (seconds <= 0) return;
        setInterval(() => {
            if (state.isDirty && !state.isSaving) {
                saveContent(false);
            }
        }, seconds * 1000);
    }

    // ------------------------------------------------------------------
    // Init
    // ------------------------------------------------------------------
    
    // ------------------------------------------------------------------
    // Image upload (Phase 8)
    // ------------------------------------------------------------------
    async function uploadImage(file) {
        if (!config.uploadUrl) {
            alert('Upload is not configured.');
            return null;
        }
        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch(config.uploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': config.csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: fd,
        });
        const data = await res.json();
        if (!res.ok || !data.url) {
            throw new Error(data.message || 'Upload failed');
        }
        return data.url;
    }

    async function saveAsTemplate() {
        const name = prompt('Template name:', (window.PageBuilderPage && window.PageBuilderPage.title) || 'Template');
        if (!name) return;
        if (!config.saveTemplateUrl) {
            alert('Template save is not configured.');
            return;
        }
        try {
            const res = await fetch(config.saveTemplateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    name: name,
                    type: 'page',
                    content: state.content,
                }),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Failed');
            alert('Template saved: ' + (data.template && data.template.name ? data.template.name : name));
        } catch (err) {
            alert('Could not save template: ' + err.message);
        }
    }


    function init() {
        // Load content
        state.content = window.PageBuilderContent && window.PageBuilderContent.elements
            ? deepClone(window.PageBuilderContent)
            : emptyContent();

        // Ensure structure
        if (!state.content.elements) state.content.elements = [];
        if (!state.content.version) state.content.version = '1.0.0';

        pushHistory(); // initial state

        renderCanvas();
        initSidebarDrag();
        initSearch();
        initCategories();
        initTabs();
        initKeyboard();
        initAutosave();

        // Toolbar buttons
        document.getElementById('pb-undo')?.addEventListener('click', undo);
        document.getElementById('pb-redo')?.addEventListener('click', redo);
        document.getElementById('pb-save-btn')?.addEventListener('click', () => saveContent(false));
        document.getElementById('pb-publish-btn')?.addEventListener('click', () => saveContent(true));
        document.getElementById('pb-preview-btn')?.addEventListener('click', () => {
            window.open(config.previewUrl, '_blank');
        });
        document.getElementById('pb-save-template-btn')?.addEventListener('click', () => saveAsTemplate());
        document.getElementById('pb-deselect-btn')?.addEventListener('click', deselect);
        document.getElementById('pb-duplicate-btn')?.addEventListener('click', () => {
            if (state.selectedId) duplicateElement(state.selectedId);
        });
        document.getElementById('pb-delete-btn')?.addEventListener('click', () => {
            if (state.selectedId) deleteElement(state.selectedId);
        });

        // Device switcher
        document.querySelectorAll('.pb-device-btn').forEach(btn => {
            btn.addEventListener('click', () => setDevice(btn.dataset.device));
        });

        // Click on empty canvas = deselect
        document.getElementById('pb-canvas-inner')?.addEventListener('click', function (e) {
            if (e.target === this || e.target.id === 'pb-empty-state') {
                deselect();
            }
        });

        // Warn before leave if dirty
        window.addEventListener('beforeunload', function (e) {
            if (state.isDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        console.log('[PageBuilder] Editor initialized');
    }

    // Boot
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
