document.addEventListener('DOMContentLoaded', () => {
    // UI elements
    const pageWrapper = document.getElementById('page-wrapper');
    const editorCanvas = document.getElementById('editor-canvas');
    const sectionToolbar = document.getElementById('section-toolbar');
    const toolbarLabel = document.getElementById('toolbar-label');
    
    // Sidebar panels
    const inspectorForm = document.getElementById('inspector-form');
    const inspectorFallback = document.getElementById('inspector-fallback');
    const inspectorKeyInput = document.getElementById('inspector-key');
    const inspectorValueInput = document.getElementById('inspector-value');
    
    // Property panel injection containers
    const inspectorProperties = document.getElementById('inspector-properties');
    const inspectorPropertiesContainer = document.getElementById('inspector-properties-container');
    
    // Theme Manager elements
    const themeSelector = document.getElementById('theme-selector');
    const btnThemeExport = document.getElementById('btn-theme-export');
    const btnThemeImport = document.getElementById('btn-theme-import');
    const themeImportBox = document.getElementById('theme-import-box');
    const themeImportJson = document.getElementById('theme-import-json');
    const btnThemeImportSubmit = document.getElementById('btn-theme-import-submit');

    // History Timeline elements
    const btnHistoryUndo = document.getElementById('btn-history-undo');
    const btnHistoryRedo = document.getElementById('btn-history-redo');
    const historyTimelineContainer = document.getElementById('history-timeline-container');

    // Block Library elements
    const librarySearchInput = document.getElementById('library-search');
    const libraryCategories = document.getElementById('library-categories');
    const libraryPresetsContainer = document.getElementById('library-presets');

    // Viewport control elements
    const btnViewDesktop = document.getElementById('btn-view-desktop');
    const btnViewTablet = document.getElementById('btn-view-tablet');
    const btnViewMobile = document.getElementById('btn-view-mobile');

    // Actions
    const btnSave = document.getElementById('btn-save');
    const btnPreview = document.getElementById('btn-preview');
    const btnAiGenerate = document.getElementById('btn-ai-generate');
    const aiPromptInput = document.getElementById('ai-prompt');
    const sidebar = document.getElementById('sidebar');
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-msg');

    // Toolbar buttons
    const btnSecUp = document.getElementById('btn-sec-up');
    const btnSecDown = document.getElementById('btn-sec-down');
    const btnSecDuplicate = document.getElementById('btn-sec-duplicate');
    const btnSecDelete = document.getElementById('btn-sec-delete');

    let activeElement = null;
    let hoveredSection = null;
    let hoveredSectionIndex = -1;
    let isPreviewMode = false;
    let hideToolbarTimeout = null;

    // Library filtering states
    let activeCategory = '';
    let searchQuery = '';
    let dropIndex = -1;

    // Custom CSS styles injector
    const style = document.createElement('style');
    style.innerHTML = `
        .editor-hover:hover {
            outline: 2px dashed #6366f1 !important;
            outline-offset: 2px;
            cursor: pointer;
        }
        .editor-active {
            outline: 2px solid #10b981 !important;
            outline-offset: 2px;
        }
        .section-hover-border {
            outline: 2px solid #6366f1 !important;
            outline-offset: -2px;
        }
        .active-cat {
            background-color: #6366f1 !important;
            color: #ffffff !important;
            border-color: rgba(99, 102, 241, 0.4) !important;
        }
    `;
    document.head.appendChild(style);

    // Initial load
    initWorkspace();
    loadHistoryTimeline();
    loadLibrary();
    initDragAndDrop();
    initViewportControls();

    /**
     * Initializes workspace listeners for section hover states and content editables.
     */
    function initWorkspace() {
        const sections = pageWrapper.querySelectorAll('section');
        const editables = pageWrapper.querySelectorAll('[data-editable]');

        // Setup inline editing properties
        editables.forEach(el => {
            if (!isPreviewMode) {
                el.classList.add('editor-hover');
                el.setAttribute('tabindex', '0');
            } else {
                el.classList.remove('editor-hover', 'editor-active');
                el.removeAttribute('contenteditable');
                el.removeAttribute('tabindex');
            }

            // Click listener for inline edit triggers
            el.onclick = (e) => {
                if (isPreviewMode) return;
                e.preventDefault();
                e.stopPropagation();

                if (activeElement) {
                    activeElement.classList.remove('editor-active');
                    activeElement.removeAttribute('contenteditable');
                }

                activeElement = el;
                el.classList.add('editor-active');
                el.setAttribute('contenteditable', 'true');
                el.focus();

                const key = el.getAttribute('data-editable');
                inspectorForm.classList.remove('hidden');
                inspectorFallback.classList.add('hidden');
                inspectorKeyInput.value = key;
                inspectorValueInput.value = el.innerText.trim();

                // Find containing section element to update state index
                const parentSection = el.closest('section');
                if (parentSection) {
                    const idx = Array.from(pageWrapper.querySelectorAll('section')).indexOf(parentSection);
                    if (idx !== -1) {
                        activeElement.dataset.sectionIndex = idx.toString();
                        loadPropertyPanel(idx);
                    }
                }
            };

            // Save history snapshot when finishing inline editing
            el.onblur = () => {
                if (activeElement === el) {
                    const key = el.getAttribute('data-editable');
                    saveLayoutCheckpoint(`Edited text: ${key}`);
                }
            };

            // Capture keystrokes and sync directly to array layout state
            el.oninput = () => {
                const key = el.getAttribute('data-editable');
                const val = el.innerText.trim();
                const sectionIdx = parseInt(el.dataset.sectionIndex || '-1', 10);

                if (sectionIdx !== -1 && window.initialLayout[sectionIdx]) {
                    syncLayoutStateValue(sectionIdx, key, val);
                    inspectorValueInput.value = val;
                }
            };
        });

        // Setup section hover interactions
        sections.forEach((sec, idx) => {
            if (isPreviewMode) {
                sec.classList.remove('section-hover-border');
                return;
            }

            // Click anywhere on empty space in section to open property panel
            sec.onclick = (e) => {
                if (isPreviewMode) return;
                if (e.target.closest('[data-editable]')) return;
                
                e.preventDefault();
                e.stopPropagation();

                if (activeElement) {
                    activeElement.classList.remove('editor-active');
                    activeElement.removeAttribute('contenteditable');
                    activeElement = null;
                }

                inspectorForm.classList.add('hidden');
                inspectorFallback.classList.remove('hidden');
                loadPropertyPanel(idx);
            };

            sec.onmouseenter = (e) => {
                if (isPreviewMode) return;
                clearTimeout(hideToolbarTimeout);
                
                if (hoveredSection && hoveredSection !== sec) {
                    hoveredSection.classList.remove('section-hover-border');
                }

                hoveredSection = sec;
                hoveredSectionIndex = idx;
                sec.classList.add('section-hover-border');
                
                // Position Floating Action Toolbar
                positionToolbar(sec, idx);
            };

            sec.onmouseleave = () => {
                hideToolbarTimeout = setTimeout(() => {
                    if (hoveredSection) {
                        hoveredSection.classList.remove('section-hover-border');
                    }
                    sectionToolbar.classList.add('hidden');
                }, 400);
            };
        });
    }

    // Keep toolbar open when hovering over the toolbar itself
    sectionToolbar.onmouseenter = () => {
        clearTimeout(hideToolbarTimeout);
    };

    sectionToolbar.onmouseleave = () => {
        hideToolbarTimeout = setTimeout(() => {
            if (hoveredSection) {
                hoveredSection.classList.remove('section-hover-border');
            }
            sectionToolbar.classList.add('hidden');
        }, 400);
    };

    /**
     * Positions floating toolbar relative to the target section container.
     */
    function positionToolbar(sec, idx) {
        const secRect = sec.getBoundingClientRect();
        const canvasRect = editorCanvas.getBoundingClientRect();

        const top = secRect.top - canvasRect.top + editorCanvas.scrollTop + 8;
        const right = canvasRect.right - secRect.right + 24;

        sectionToolbar.style.top = `${top}px`;
        sectionToolbar.style.right = `${right}px`;
        sectionToolbar.classList.remove('hidden');

        const type = window.initialLayout[idx]?.type || 'Section';
        toolbarLabel.innerText = `${idx + 1}. ${type}`;
    }

    /**
     * Fetches and loads the Universal Property Panel form for the selected section.
     */
    async function loadPropertyPanel(sectionIdx) {
        const item = window.initialLayout[sectionIdx];
        if (!item) return;

        try {
            const response = await fetch('/editor/properties', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    type: item.type,
                    settings: item.settings || {}
                })
            });

            const result = await response.json();
            if (result.status === 'success') {
                inspectorPropertiesContainer.innerHTML = result.html;
                inspectorProperties.classList.remove('hidden');

                // Bind event listeners to form controls inside the property panel
                const inputs = inspectorPropertiesContainer.querySelectorAll('input, select');
                inputs.forEach(input => {
                    const eventType = (input.type === 'checkbox' || input.tagName === 'SELECT') ? 'change' : 'input';
                    input.addEventListener(eventType, () => {
                        const key = input.name;
                        let value = input.value;
                        if (input.type === 'checkbox') {
                            value = input.checked ? 1 : 0;
                        } else if (input.type === 'number') {
                            value = parseInt(value, 10) || 0;
                        }

                        // Update local layout settings state
                        if (window.initialLayout[sectionIdx]) {
                            if (!window.initialLayout[sectionIdx].settings) {
                                window.initialLayout[sectionIdx].settings = {};
                            }
                            window.initialLayout[sectionIdx].settings[key] = value;
                        }

                        // Save checkpoint debounced / delayed on input
                        if (eventType === 'change') {
                            saveLayoutCheckpoint(`Changed property: ${key}`);
                        }

                        // Re-render layout canvas dynamically (keepForm = true)
                        reRenderCanvas(true);
                    });
                });
            }
        } catch (error) {
            console.error('Failed to load Property Panel form.', error);
        }
    }

    /**
     * Helper to swap properties inside the layout settings/blocks.
     */
    function syncLayoutStateValue(sectionIdx, key, value) {
        const item = window.initialLayout[sectionIdx];
        if (!item) return;

        // If About / standard flat layout
        if (item.settings && !item.settings.blocks) {
            item.settings[key] = value;
        } 
        // If Hero / nested blocks layout
        else if (item.settings && item.settings.blocks) {
            item.settings.blocks.forEach(block => {
                if (key === 'badge_text' && block.type === 'badge') {
                    block.text = value;
                } else if (key === 'headline' && block.type === 'headline') {
                    block.text = value;
                } else if (key === 'subheadline' && block.type === 'subheadline') {
                    block.text = value;
                } else if (key === 'primary_button_text' && block.type === 'buttons') {
                    block.primary.text = value;
                } else if (key === 'secondary_button_text' && block.type === 'buttons') {
                    block.secondary.text = value;
                }
            });
        }
    }

    // Sync changes from sidebar input back to screen
    inspectorValueInput.addEventListener('input', () => {
        if (activeElement) {
            const val = inspectorValueInput.value;
            activeElement.innerText = val;

            const key = activeElement.getAttribute('data-editable');
            const sectionIdx = parseInt(activeElement.dataset.sectionIndex || '-1', 10);
            if (sectionIdx !== -1 && window.initialLayout[sectionIdx]) {
                syncLayoutStateValue(sectionIdx, key, val);
            }
        }
    });

    /**
     * Performs reload-free dynamic AJAX layout re-rendering.
     */
    async function reRenderCanvas(keepForm = false) {
        if (!keepForm && activeElement) {
            activeElement.classList.remove('editor-active');
            activeElement.removeAttribute('contenteditable');
            activeElement = null;
        }

        try {
            const response = await fetch('/editor/render', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(window.initialLayout)
            });

            const result = await response.json();
            if (result.status === 'success') {
                pageWrapper.innerHTML = result.html;
                initWorkspace();
                sectionToolbar.classList.add('hidden');
                
                if (!keepForm) {
                    inspectorProperties.classList.add('hidden');
                }
            } else {
                showToast('Failed to compile layout updates.', true);
            }
        } catch (error) {
            showToast('Connection error. Could not compile layout.', true);
        }
    }

    /**
     * Pushes a history checkpoint and updates the timeline sidebar.
     */
    async function saveLayoutCheckpoint(label) {
        try {
            const response = await fetch(`/editor/save?label=${encodeURIComponent(label)}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(window.initialLayout)
            });
            const result = await response.json();
            if (result.status === 'success') {
                loadHistoryTimeline();
            }
        } catch (err) {
            console.error('Failed to save layout checkpoint.', err);
        }
    }

    // Move Section Up
    btnSecUp.onclick = () => {
        if (hoveredSectionIndex > 0) {
            const temp = window.initialLayout[hoveredSectionIndex];
            window.initialLayout[hoveredSectionIndex] = window.initialLayout[hoveredSectionIndex - 1];
            window.initialLayout[hoveredSectionIndex - 1] = temp;
            
            saveLayoutCheckpoint(`Moved section ${hoveredSectionIndex + 1} Up`).then(() => {
                reRenderCanvas();
            });
        }
    };

    // Move Section Down
    btnSecDown.onclick = () => {
        if (hoveredSectionIndex >= 0 && hoveredSectionIndex < window.initialLayout.length - 1) {
            const temp = window.initialLayout[hoveredSectionIndex];
            window.initialLayout[hoveredSectionIndex] = window.initialLayout[hoveredSectionIndex + 1];
            window.initialLayout[hoveredSectionIndex + 1] = temp;
            
            saveLayoutCheckpoint(`Moved section ${hoveredSectionIndex + 1} Down`).then(() => {
                reRenderCanvas();
            });
        }
    };

    // Duplicate Section
    btnSecDuplicate.onclick = () => {
        if (hoveredSectionIndex !== -1) {
            const clone = JSON.parse(JSON.stringify(window.initialLayout[hoveredSectionIndex]));
            window.initialLayout.splice(hoveredSectionIndex + 1, 0, clone);
            
            saveLayoutCheckpoint(`Duplicated section: ${clone.type}`).then(() => {
                reRenderCanvas();
            });
        }
    };

    // Delete Section
    btnSecDelete.onclick = () => {
        if (hoveredSectionIndex !== -1) {
            const type = window.initialLayout[hoveredSectionIndex].type;
            window.initialLayout.splice(hoveredSectionIndex, 1);
            
            saveLayoutCheckpoint(`Deleted section: ${type}`).then(() => {
                reRenderCanvas();
            });
        }
    };

    // ── Global Theme Selector ───────────────────────────────────────────────────
    themeSelector.addEventListener('change', () => {
        const selectedTheme = themeSelector.value;
        window.initialLayout.theme_slug = selectedTheme;
        
        saveLayoutCheckpoint(`Switched theme to ${selectedTheme}`).then(() => {
            reRenderCanvas();
        });
    });

    // Export Theme JSON configuration
    btnThemeExport.addEventListener('click', async () => {
        const themeSlug = window.initialLayout.theme_slug || 'midnight-indigo';
        try {
            const response = await fetch('/editor/theme', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'export', slug: themeSlug })
            });
            const result = await response.json();
            if (result.status === 'success') {
                await navigator.clipboard.writeText(result.theme_json);
                showToast('Theme JSON copied to clipboard!');
            }
        } catch (err) {
            showToast('Failed to export theme.', true);
        }
    });

    // Toggle theme import textarea
    btnThemeImport.addEventListener('click', () => {
        themeImportBox.classList.toggle('hidden');
    });

    // Submit custom theme JSON config
    btnThemeImportSubmit.addEventListener('click', async () => {
        const json = themeImportJson.value.trim();
        if (!json) {
            showToast('Please paste theme JSON configuration first.', true);
            return;
        }

        try {
            const response = await fetch('/editor/theme', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'import', json: json })
            });

            const result = await response.json();
            if (result.status === 'success') {
                const slug = result.slug;
                window.initialLayout.theme_slug = slug;
                
                if (!themeSelector.querySelector(`option[value="${slug}"]`)) {
                    const opt = document.createElement('option');
                    opt.value = slug;
                    opt.innerText = slug.replace('-', ' ');
                    themeSelector.appendChild(opt);
                }
                themeSelector.value = slug;
                themeImportBox.classList.add('hidden');
                themeImportJson.value = '';

                saveLayoutCheckpoint(`Imported custom theme: ${slug}`).then(() => {
                    reRenderCanvas();
                });
            } else {
                showToast(result.message || 'Import failed.', true);
            }
        } catch (err) {
            showToast('API connection error during import.', true);
        }
    });

    // ── Undo / Redo Timeline History ──────────────────────────────────────────
    
    // Fetch and render the vertical clickable history timeline points
    async function loadHistoryTimeline() {
        try {
            const response = await fetch('/editor/history', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'timeline' })
            });
            const result = await response.json();
            if (result.status === 'success') {
                historyTimelineContainer.innerHTML = '';
                
                const timeline = result.timeline || [];
                timeline.slice().reverse().forEach(item => {
                    const point = document.createElement('div');
                    point.className = `relative pl-5 cursor-pointer text-[10px] pb-3 transition-colors ${item.is_active ? 'text-indigo-400 font-bold' : 'text-slate-500 hover:text-slate-350'}`;
                    
                    point.innerHTML = `
                        <span class="absolute left-[-17.5px] top-1 w-2.5 h-2.5 rounded-full border-2 ${item.is_active ? 'bg-indigo-400 border-indigo-500' : 'bg-slate-955 border-slate-800'}"></span>
                        <div>${item.label}</div>
                        <div class="text-[8px] opacity-60 mt-0.5">${item.time}</div>
                    `;

                    point.onclick = () => {
                        restoreHistoryIndex(item.index);
                    };

                    historyTimelineContainer.appendChild(point);
                });
            }
        } catch (err) {
            console.error('Failed to load history timeline checklist.', err);
        }
    }

    // Restores snapshot at a specific index
    async function restoreHistoryIndex(idx) {
        try {
            const response = await fetch('/editor/history/restore', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ index: idx })
            });
            const result = await response.json();
            if (result.status === 'success') {
                window.initialLayout = result.layout;
                
                if (result.layout.theme_slug) {
                    themeSelector.value = result.layout.theme_slug;
                }

                showToast('Restored snapshot version.');
                reRenderCanvas().then(() => {
                    loadHistoryTimeline();
                });
            }
        } catch (err) {
            showToast('Failed to restore history snapshot.', true);
        }
    }

    // Trigger Undo Action
    btnHistoryUndo.addEventListener('click', async () => {
        try {
            const response = await fetch('/editor/history', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'undo' })
            });
            const result = await response.json();
            if (result.status === 'success') {
                window.initialLayout = result.layout;
                
                if (result.layout.theme_slug) {
                    themeSelector.value = result.layout.theme_slug;
                }

                showToast('Undo completed.');
                reRenderCanvas().then(() => {
                    loadHistoryTimeline();
                });
            } else {
                showToast(result.message || 'No further undo steps available.', true);
            }
        } catch (err) {
            showToast('Failed to undo layout.', true);
        }
    });

    // Trigger Redo Action
    btnHistoryRedo.addEventListener('click', async () => {
        try {
            const response = await fetch('/editor/history', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action: 'redo' })
            });
            const result = await response.json();
            if (result.status === 'success') {
                window.initialLayout = result.layout;

                if (result.layout.theme_slug) {
                    themeSelector.value = result.layout.theme_slug;
                }

                showToast('Redo completed.');
                reRenderCanvas().then(() => {
                    loadHistoryTimeline();
                });
            } else {
                showToast(result.message || 'No further redo steps available.', true);
            }
        } catch (err) {
            showToast('Failed to redo layout.', true);
        }
    });

    // ── Universal Block Library ───────────────────────────────────────────────

    // Category button filters click events
    libraryCategories.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => {
            libraryCategories.querySelectorAll('button').forEach(b => b.classList.remove('active-cat'));
            btn.classList.add('active-cat');
            activeCategory = btn.getAttribute('data-cat') || '';
            loadLibrary();
        });
    });

    // Debounced search input trigger
    let searchTimeout = null;
    librarySearchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchQuery = librarySearchInput.value.trim();
            loadLibrary();
        }, 300);
    });

    // Load presets and catalogs
    async function loadLibrary() {
        try {
            const response = await fetch('/editor/library', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    search: searchQuery,
                    category: activeCategory
                })
            });
            const result = await response.json();
            if (result.status === 'success') {
                libraryPresetsContainer.innerHTML = '';

                if (result.recents && result.recents.length > 0 && searchQuery === '' && activeCategory === '') {
                    renderLibrarySection('Recently Used', result.recents, result.favorites);
                }

                if (result.favorites && result.favorites.length > 0 && searchQuery === '' && activeCategory === '') {
                    renderLibrarySection('Favorites', result.favorites, result.favorites);
                }

                const headerLabel = activeCategory !== '' ? `${activeCategory.toUpperCase()} Blocks` : 'Available Block Presets';
                renderLibrarySection(headerLabel, result.presets, result.favorites);
            }
        } catch (err) {
            console.error('Failed to load Block Library.', err);
        }
    }

    /**
     * Renders a subsection header and grid inside the sidebar presets container.
     */
    function renderLibrarySection(title, list, favorites) {
        if (list.length === 0) return;

        const header = document.createElement('div');
        header.className = 'text-[9px] font-bold text-slate-500 uppercase tracking-wide mt-3 mb-1.5';
        header.innerText = title;
        libraryPresetsContainer.appendChild(header);

        const grid = document.createElement('div');
        grid.className = 'space-y-1.5';

        list.forEach(preset => {
            const isFav = favorites.some(f => f.slug === preset.slug);
            const card = document.createElement('div');
            card.className = 'p-2 bg-slate-900/60 border border-slate-850 hover:border-indigo-500 rounded flex items-center justify-between group cursor-grab active:cursor-grabbing transition-all select-none';
            card.setAttribute('draggable', 'true');
            card.setAttribute('data-preset-slug', preset.slug);

            card.innerHTML = `
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-slate-600 group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <div class="text-[10px] text-slate-300 font-bold">${preset.name}</div>
                </div>
                <div class="flex items-center gap-1.5">
                    <button class="fav-toggle text-slate-600 hover:text-rose-500" data-slug="${preset.slug}">
                        <svg class="w-3 h-3 ${isFav ? 'fill-rose-500 text-rose-500' : 'text-slate-500'}" viewBox="0 0 20 20" fill="currentColor"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/></svg>
                    </button>
                </div>
            `;

            card.onclick = (e) => {
                if (e.target.closest('.fav-toggle')) return;
                appendBlockToPage(preset);
            };

            card.addEventListener('dragstart', (ev) => {
                ev.dataTransfer.setData('application/json', JSON.stringify(preset));
                ev.dataTransfer.effectAllowed = 'copy';
                card.classList.add('opacity-40');
            });

            card.addEventListener('dragend', () => {
                card.classList.remove('opacity-40');
            });

            card.querySelector('.fav-toggle').onclick = (e) => {
                e.preventDefault();
                e.stopPropagation();
                toggleFavoritePreset(preset.slug);
            };

            grid.appendChild(card);
        });

        libraryPresetsContainer.appendChild(grid);
    }

    /**
     * Appends a preset block directly to the bottom of the canvas.
     */
    function appendBlockToPage(preset) {
        const newBlock = {
            type: preset.type,
            settings: JSON.parse(JSON.stringify(preset.settings))
        };

        window.initialLayout.push(newBlock);
        recordRecentPreset(preset.slug);

        saveLayoutCheckpoint(`Added ${preset.name} section`).then(() => {
            reRenderCanvas();
        });
    }

    /**
     * POST toggle bookmark favorite status.
     */
    async function toggleFavoritePreset(slug) {
        try {
            const response = await fetch('/editor/library/favorite', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ preset: slug })
            });
            const result = await response.json();
            if (result.status === 'success') {
                loadLibrary();
            }
        } catch (err) {
            console.error('Failed to toggle favorite preset.', err);
        }
    }

    /**
     * POST add recent preset selection.
     */
    async function recordRecentPreset(slug) {
        try {
            await fetch('/editor/library/recent', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ preset: slug })
            });
            loadLibrary();
        } catch (err) {
            console.error('Failed to update recently used presets queue.', err);
        }
    }

    // ── HTML5 Drag and Drop Canvas Insertion ───────────────────────────────────
    function initDragAndDrop() {
        pageWrapper.addEventListener('dragover', (e) => {
            if (isPreviewMode) return;
            e.preventDefault();

            const sections = Array.from(pageWrapper.querySelectorAll('section'));
            if (sections.length === 0) {
                dropIndex = 0;
                return;
            }

            let closestSec = null;
            let closestDist = Infinity;
            let insertAfter = false;

            sections.forEach((sec, idx) => {
                const rect = sec.getBoundingClientRect();
                const secMid = rect.top + rect.height / 2;
                const dist = Math.abs(e.clientY - secMid);
                
                if (dist < closestDist) {
                    closestDist = dist;
                    closestSec = sec;
                    dropIndex = idx;
                    insertAfter = (e.clientY > secMid);
                }
            });

            if (insertAfter) {
                dropIndex += 1;
            }

            let indicator = document.getElementById('drag-drop-indicator');
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'drag-drop-indicator';
                indicator.className = 'h-1 bg-indigo-500 my-1 transition-all rounded shadow-md shadow-indigo-500/20';
            }

            if (closestSec) {
                if (insertAfter) {
                    closestSec.after(indicator);
                } else {
                    closestSec.before(indicator);
                }
            } else {
                pageWrapper.appendChild(indicator);
            }
        });

        pageWrapper.addEventListener('dragleave', () => {
            const indicator = document.getElementById('drag-drop-indicator');
            if (indicator) {
                indicator.remove();
            }
        });

        pageWrapper.addEventListener('drop', (e) => {
            if (isPreviewMode) return;
            e.preventDefault();

            const indicator = document.getElementById('drag-drop-indicator');
            if (indicator) {
                indicator.remove();
            }

            try {
                const raw = e.dataTransfer.getData('application/json');
                if (!raw) return;

                const preset = JSON.parse(raw);
                if (!preset || !preset.type) return;

                const newBlock = {
                    type: preset.type,
                    settings: JSON.parse(JSON.stringify(preset.settings))
                };

                if (dropIndex !== -1) {
                    window.initialLayout.splice(dropIndex, 0, newBlock);
                } else {
                    window.initialLayout.push(newBlock);
                }

                recordRecentPreset(preset.slug);

                saveLayoutCheckpoint(`Dropped ${preset.name} section`).then(() => {
                    reRenderCanvas();
                });
            } catch (err) {
                console.error('Failed to parse dropped preset block.', err);
            }

            dropIndex = -1;
        });
    }

    // ── Responsive Viewport Resizer ──────────────────────────────────────────
    function initViewportControls() {
        if (!btnViewDesktop || !btnViewTablet || !btnViewMobile) return;

        const resetButtons = () => {
            [btnViewDesktop, btnViewTablet, btnViewMobile].forEach(btn => {
                btn.classList.remove('bg-slate-800', 'text-slate-100');
                btn.classList.add('text-slate-500', 'hover:text-slate-350');
            });
        };

        btnViewDesktop.onclick = () => {
            resetButtons();
            btnViewDesktop.classList.add('bg-slate-800', 'text-slate-100');
            btnViewDesktop.classList.remove('text-slate-500', 'hover:text-slate-350');
            
            pageWrapper.style.width = '100%';
            pageWrapper.style.maxWidth = '64rem'; // max-w-5xl
        };

        btnViewTablet.onclick = () => {
            resetButtons();
            btnViewTablet.classList.add('bg-slate-800', 'text-slate-100');
            btnViewTablet.classList.remove('text-slate-500', 'hover:text-slate-350');
            
            pageWrapper.style.width = '768px';
            pageWrapper.style.maxWidth = '768px';
        };

        btnViewMobile.onclick = () => {
            resetButtons();
            btnViewMobile.classList.add('bg-slate-800', 'text-slate-100');
            btnViewMobile.classList.remove('text-slate-500', 'hover:text-slate-350');
            
            pageWrapper.style.width = '390px';
            pageWrapper.style.maxWidth = '390px';
        };
    }

    // Toggle Preview Mode
    btnPreview.addEventListener('click', () => {
        isPreviewMode = !isPreviewMode;
        if (isPreviewMode) {
            btnPreview.innerText = 'Edit Mode';
            btnPreview.classList.replace('bg-slate-800', 'bg-brand-500');
            sidebar.classList.add('-translate-x-full');
            inspectorForm.classList.add('hidden');
            inspectorFallback.classList.remove('hidden');
            sectionToolbar.classList.add('hidden');
            inspectorProperties.classList.add('hidden');
            if (activeElement) {
                activeElement.classList.remove('editor-active');
                activeElement.removeAttribute('contenteditable');
                activeElement = null;
            }
        } else {
            btnPreview.innerText = 'Preview Mode';
            btnPreview.classList.replace('bg-brand-500', 'bg-slate-800');
            sidebar.classList.remove('-translate-x-full');
        }
        initWorkspace();
    });

    // Save Action (Manual backup)
    btnSave.addEventListener('click', async () => {
        try {
            const response = await fetch('/editor/save?label=Manual Save Checkpoint', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(window.initialLayout)
            });

            const result = await response.json();
            if (result.status === 'success') {
                showToast('Layout Saved Successfully!');
                loadHistoryTimeline();
            } else {
                showToast('Failed to save layout.', true);
            }
        } catch (error) {
            showToast('Connection error. Could not save.', true);
        }
    });

    // AI Generation integration
    if (btnAiGenerate && aiPromptInput) {
        btnAiGenerate.addEventListener('click', async () => {
            const prompt = aiPromptInput.value.trim();
            if (!prompt) {
                showToast('Please describe your website first.', true);
                return;
            }

            btnAiGenerate.disabled = true;
            btnAiGenerate.innerText = 'Building Layout...';

            try {
                const response = await fetch('/editor/generate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ prompt })
                });

                const result = await response.json();
                if (result.status === 'success') {
                    showToast('Layout compiled! Loading workspace...');
                    window.initialLayout = result.layout;
                    reRenderCanvas().then(() => {
                        btnAiGenerate.disabled = false;
                        btnAiGenerate.innerText = 'Build Layout with AI';
                        loadHistoryTimeline();
                    });
                } else {
                    showToast(result.message || 'Generation failed.', true);
                    btnAiGenerate.disabled = false;
                    btnAiGenerate.innerText = 'Build Layout with AI';
                }
            } catch (error) {
                showToast('API handshake failed. Please check key config.', true);
                btnAiGenerate.disabled = false;
                btnAiGenerate.innerText = 'Build Layout with AI';
            }
        });
    }

    function showToast(msg, isError = false) {
        toastMsg.innerText = msg;
        if (isError) {
            toast.classList.replace('bg-emerald-500', 'bg-rose-500');
        } else {
            toast.classList.replace('bg-rose-500', 'bg-emerald-500');
        }
        toast.classList.replace('translate-y-24', 'translate-y-0');
        toast.classList.replace('opacity-0', 'opacity-100');

        setTimeout(() => {
            toast.classList.replace('translate-y-0', 'translate-y-24');
            toast.classList.replace('opacity-100', 'opacity-0');
        }, 3000);
    }
});
