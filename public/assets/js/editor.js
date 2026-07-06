document.addEventListener('DOMContentLoaded', () => {
    const editables = document.querySelectorAll('[data-editable]');
    const inspectorForm = document.getElementById('inspector-form');
    const inspectorFallback = document.getElementById('inspector-fallback');
    const inspectorKeyInput = document.getElementById('inspector-key');
    const inspectorValueInput = document.getElementById('inspector-value');
    
    const btnSave = document.getElementById('btn-save');
    const btnPreview = document.getElementById('btn-preview');
    const sidebar = document.getElementById('sidebar');
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-msg');

    let activeElement = null;
    let isPreviewMode = false;

    // Inject editor specific helper classes
    const style = document.createElement('style');
    style.innerHTML = `
        .editor-hover:hover {
            outline: 2px dashed #6366f1 !important;
            outline-offset: 4px;
            cursor: pointer;
        }
        .editor-active {
            outline: 2px solid #10b981 !important;
            outline-offset: 4px;
        }
    `;
    document.head.appendChild(style);

    // Initialize visual editable attributes
    function initEditables() {
        editables.forEach(el => {
            if (!isPreviewMode) {
                el.classList.add('editor-hover');
            } else {
                el.classList.remove('editor-hover', 'editor-active');
                el.removeAttribute('contenteditable');
            }
        });
    }
    initEditables();

    // Click handler for editable nodes
    editables.forEach(el => {
        el.addEventListener('click', (e) => {
            if (isPreviewMode) return;
            
            e.preventDefault();
            e.stopPropagation();

            // Clear previous active states
            if (activeElement) {
                activeElement.classList.remove('editor-active');
                activeElement.removeAttribute('contenteditable');
            }

            activeElement = el;
            el.classList.add('editor-active');
            el.setAttribute('contenteditable', 'true');
            el.focus();

            // Open sidebar inspector
            const key = el.getAttribute('data-editable');
            inspectorForm.classList.remove('hidden');
            inspectorFallback.classList.add('hidden');
            
            inspectorKeyInput.value = key;
            inspectorValueInput.value = el.innerText.trim();
        });

        // Listen for inline editing keystrokes
        el.addEventListener('input', () => {
            if (activeElement === el) {
                inspectorValueInput.value = el.innerText.trim();
            }
        });

        // Prevent enter key adding div tags in contenteditable (keep plain text)
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                document.execCommand('insertLineBreak', false, null);
                e.preventDefault();
            }
        });
    });

    // Sync changes from sidebar input back to screen
    inspectorValueInput.addEventListener('input', () => {
        if (activeElement) {
            activeElement.innerText = inspectorValueInput.value;
        }
    });

    // Toggle Preview Mode
    btnPreview.addEventListener('click', () => {
        isPreviewMode = !isPreviewMode;
        if (isPreviewMode) {
            btnPreview.innerText = 'Edit Mode';
            btnPreview.classList.replace('bg-slate-800', 'bg-brand-500');
            sidebar.classList.add('-translate-x-full');
            // Hide inspector panel
            inspectorForm.classList.add('hidden');
            inspectorFallback.classList.remove('hidden');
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
        initEditables();
    });

    // Save Action
    btnSave.addEventListener('click', async () => {
        // Collect layout configurations from screen
        const layout = JSON.parse(JSON.stringify(window.initialLayout));
        
        // Match screen values to nested JSON objects
        editables.forEach(el => {
            const key = el.getAttribute('data-editable');
            const value = el.innerText.trim();

            // Find matching section mapping (Hero or About)
            const section = el.closest('section');
            if (section) {
                // Section 1: Hero
                if (section.classList.contains('bg-slate-950') && layout[0]) {
                    if (layout[0].settings.blocks) {
                        layout[0].settings.blocks.forEach(block => {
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
                    } else {
                        layout[0].settings[key] = value;
                    }
                } 
                // Section 2: About
                else if (section.classList.contains('bg-slate-900') && layout[1]) {
                    layout[1].settings[key] = value;
                }
            }
        });

        try {
            const response = await fetch('/editor/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(layout)
            });

            const result = await response.json();
            if (result.status === 'success') {
                showToast('Layout Saved Successfully!');
                // Update initial layout states locally
                window.initialLayout = layout;
            } else {
                showToast('Failed to save layout.', true);
            }
        } catch (error) {
            showToast('Connection error. Could not save.', true);
        }
    });

    // AI Generation Action
    const btnAiGenerate = document.getElementById('btn-ai-generate');
    const aiPromptInput = document.getElementById('ai-prompt');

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
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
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
