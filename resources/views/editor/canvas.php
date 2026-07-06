<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Visual Editor — Apptechx OS' ?></title>
    <!-- Tailwind CSS v4.0 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            500: '#6366f1',
                            600: '#4f46e5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex flex-col overflow-hidden">

    <!-- Top Navigation Header -->
    <header class="h-16 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-6 shrink-0 z-20">
        <div class="flex items-center gap-4">
            <a href="/dashboard" class="text-sm font-semibold text-slate-400 hover:text-slate-200 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Dashboard
            </a>
            <span class="text-slate-700">|</span>
            <span class="text-base font-bold bg-gradient-to-r from-indigo-400 to-emerald-400 bg-clip-text text-transparent">
                Visual Website Editor
            </span>
        </div>

        <!-- Middle: Responsive Viewport controls -->
        <div class="flex items-center gap-1 bg-slate-950 p-1 rounded-lg border border-slate-800" id="viewport-controls">
            <button id="btn-view-desktop" title="Desktop View" class="px-2.5 py-1 rounded text-[10px] font-bold text-slate-100 bg-slate-800 transition-all flex items-center gap-1">
                🖥️ Desktop
            </button>
            <button id="btn-view-tablet" title="Tablet View" class="px-2.5 py-1 rounded text-[10px] font-bold text-slate-500 hover:text-slate-350 transition-all flex items-center gap-1">
                📟 Tablet
            </button>
            <button id="btn-view-mobile" title="Mobile View" class="px-2.5 py-1 rounded text-[10px] font-bold text-slate-500 hover:text-slate-350 transition-all flex items-center gap-1">
                📱 Mobile
            </button>
        </div>

        <div class="flex items-center gap-4">
            <button id="btn-preview" class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700">
                Preview Mode
            </button>
            <button id="btn-save" class="px-4 py-2 text-xs font-semibold rounded-lg bg-brand-500 hover:bg-brand-600 text-white shadow-lg shadow-brand-500/20">
                Save Layout
            </button>
        </div>
    </header>

    <!-- Workspace Container -->
    <div class="flex-1 flex overflow-hidden relative">

        <!-- Sidebar Left Panel: Editing controls -->
        <aside id="sidebar" class="w-80 bg-slate-900 border-r border-slate-800 flex flex-col shrink-0 z-10 transition-transform duration-300">
            <div class="p-6 border-b border-slate-800">
                <h3 class="font-bold text-sm text-slate-200">Interactive Inspector</h3>
                <p class="text-xs text-slate-500 mt-1">Click any text block in the center canvas to edit its content inline.</p>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-6">
                <!-- AI Layout Generation Panel -->
                <div class="p-4 bg-slate-950/40 border border-slate-800 rounded-lg space-y-3">
                    <span class="text-[10px] font-semibold text-brand-400 uppercase tracking-wider block">AI Page Builder (OpenRouter)</span>
                    <div>
                        <textarea id="ai-prompt" rows="3" class="w-full px-3 py-2 bg-slate-900 border border-slate-850 rounded-lg text-xs text-slate-100 placeholder-slate-600 outline-none focus:border-brand-500" placeholder="e.g. coffee shop layout with organic highlights..."></textarea>
                    </div>
                    <button id="btn-ai-generate" class="w-full py-2 bg-slate-800 hover:bg-slate-700 text-brand-400 text-xs font-semibold rounded-lg border border-brand-500/20 flex items-center justify-center gap-1.5 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 9.172V5L8 4z"/></svg>
                        Build Layout with AI
                    </button>
                </div>

                <!-- Block Library Panel -->
                <div class="p-4 bg-slate-950/40 border border-slate-800 rounded-lg space-y-4">
                    <span class="text-[10px] font-semibold text-brand-400 uppercase tracking-wider block">Visual Block Library</span>
                    
                    <!-- Search Input -->
                    <div>
                        <input type="text" id="library-search" class="w-full px-2.5 py-1.5 bg-slate-900 border border-slate-850 rounded text-xs text-slate-100 outline-none focus:border-brand-500 font-mono text-[10px]" placeholder="Search block presets...">
                    </div>

                    <!-- Category filter tabs -->
                    <div class="flex flex-wrap gap-1 max-h-24 overflow-y-auto pb-1" id="library-categories">
                        <button data-cat="" class="px-2 py-0.5 text-[9px] font-bold rounded bg-brand-500 text-white border border-brand-500/20 active-cat">All</button>
                        <button data-cat="hero" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Hero</button>
                        <button data-cat="about" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">About</button>
                        <button data-cat="services" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Services</button>
                        <button data-cat="gallery" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Gallery</button>
                        <button data-cat="pricing" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Pricing</button>
                        <button data-cat="faq" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">FAQ</button>
                        <button data-cat="cta" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">CTA</button>
                        <button data-cat="contact" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Contact</button>
                        <button data-cat="footer" class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-900 text-slate-450 border border-slate-850 hover:text-slate-200">Footer</button>
                    </div>

                    <!-- Presets Grid Container -->
                    <div class="space-y-3.5 max-h-60 overflow-y-auto pr-1" id="library-presets">
                        <!-- Loaded dynamically via AJAX -->
                    </div>
                </div>

                <!-- Section List Tracker -->
                <div>
                    <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block mb-3">Page Sections List</span>
                    <div class="space-y-2">
                        <div class="p-3 bg-slate-950/40 rounded-lg border border-slate-800 flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-300">1. Hero Banner</span>
                            <span class="text-[10px] text-brand-400 bg-brand-500/10 px-2 py-0.5 rounded border border-brand-500/20">Tailwind</span>
                        </div>
                        <div class="p-3 bg-slate-950/40 rounded-lg border border-slate-800 flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-300">2. About Section</span>
                            <span class="text-[10px] text-brand-400 bg-brand-500/10 px-2 py-0.5 rounded border border-brand-500/20">Tailwind</span>
                        </div>
                    </div>
                </div>

                <!-- Parameters Form Panel -->
                <div id="inspector-form" class="hidden">
                    <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block mb-3">Element Properties</span>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Selected Parameter</label>
                            <input type="text" id="inspector-key" disabled class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-500 opacity-60 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-350 mb-1.5">Text Value</label>
                            <textarea id="inspector-value" rows="4" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-100 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Universal Property Panel Container -->
                <div id="inspector-properties" class="hidden border-t border-slate-800/80 pt-6">
                    <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block mb-3">Styling & Layout Settings</span>
                    <div id="inspector-properties-container">
                        <!-- Schema-driven form fields will be injected here via AJAX -->
                    </div>
                </div>

                <!-- Global Theme Panel -->
                <div class="p-4 bg-slate-950/40 border border-slate-800 rounded-lg space-y-4">
                    <span class="text-[10px] font-semibold text-brand-400 uppercase tracking-wider block">Global Design Theme</span>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-500 mb-1">Active Theme Preset</label>
                        <select id="theme-selector" class="w-full px-2 py-1.5 bg-slate-900 border border-slate-800 rounded text-xs text-slate-100 outline-none focus:border-brand-500 font-mono text-[10px]">
                            <option value="midnight-indigo" <?= ($layout['theme_slug'] ?? '') === 'midnight-indigo' ? 'selected' : '' ?>>Midnight Indigo</option>
                            <option value="cyberpunk-neon" <?= ($layout['theme_slug'] ?? '') === 'cyberpunk-neon' ? 'selected' : '' ?>>Cyberpunk Neon</option>
                            <option value="forest-emerald" <?= ($layout['theme_slug'] ?? '') === 'forest-emerald' ? 'selected' : '' ?>>Forest Emerald</option>
                            <option value="slate-minimalist" <?= ($layout['theme_slug'] ?? '') === 'slate-minimalist' ? 'selected' : '' ?>>Slate Minimalist</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button id="btn-theme-export" class="flex-1 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[9px] font-bold rounded border border-slate-750">Export Theme</button>
                        <button id="btn-theme-import" class="flex-1 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[9px] font-bold rounded border border-slate-750">Import Theme</button>
                    </div>
                    <div id="theme-import-box" class="hidden space-y-2">
                        <textarea id="theme-import-json" rows="3" class="w-full px-2 py-1.5 bg-slate-950 border border-slate-800 rounded text-[9px] text-slate-200 outline-none font-mono" placeholder="Paste theme JSON configuration..."></textarea>
                        <button id="btn-theme-import-submit" class="w-full py-1.5 bg-brand-500 hover:bg-brand-600 text-white text-[10px] font-bold rounded">Apply JSON</button>
                    </div>
                </div>

                <!-- History Timeline Panel -->
                <div class="p-4 bg-slate-950/40 border border-slate-800 rounded-lg space-y-3">
                    <span class="text-[10px] font-semibold text-brand-400 uppercase tracking-wider block">History & Timeline</span>
                    <div class="flex gap-2">
                        <button id="btn-history-undo" class="flex-1 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded border border-slate-750 flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.334 4zM4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.334 4z"/></svg>
                            Undo
                        </button>
                        <button id="btn-history-redo" class="flex-1 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded border border-slate-750 flex items-center justify-center gap-1">
                            Redo
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.934 12.8a1 1 0 000-1.6l-5.334-4A1 1 0 005 8v8a1 1 0 001.6.8l5.334-4zM19.934 12.8a1 1 0 000-1.6l-5.334-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.334-4z"/></svg>
                        </button>
                    </div>
                    <div class="relative pl-3 border-l-2 border-slate-800 space-y-3 mt-2 max-h-48 overflow-y-auto" id="history-timeline-container">
                        <!-- Loaded dynamically via AJAX -->
                    </div>
                </div>

                <!-- Default Helper Widget -->
                <div id="inspector-fallback" class="p-4 bg-indigo-500/5 rounded-lg border border-indigo-500/10 text-xs text-slate-400 leading-relaxed">
                    🌟 <strong>Pro-Tip:</strong> Hover over elements on the screen. You'll see a dashed violet outline. Click it, type, and watch the layout sync in real-time.
                </div>
            </div>
            
            <div class="p-4 border-t border-slate-800 text-[10px] text-slate-500 text-center font-mono">
                No AI generation. Local storage mode.
            </div>
        </aside>

        <!-- Canvas Middle Area -->
        <div class="flex-1 overflow-y-auto bg-slate-950 relative flex justify-center p-12" id="editor-canvas">
            
            <!-- Raw Layout rendering loop -->
            <div id="page-wrapper" class="w-full max-w-5xl bg-slate-900 shadow-2xl rounded-2xl overflow-hidden min-h-[500px] transition-all duration-300 ease-in-out">
                <?php render_theme($layout); ?>
            </div>

            <!-- Floating Section Action Toolbar (Canva-style) -->
            <div id="section-toolbar" class="absolute hidden bg-slate-900 border border-slate-700 rounded-lg shadow-2xl flex items-center p-1.5 gap-1 z-40 transition-all duration-150">
                <span id="toolbar-label" class="text-[9px] font-bold text-slate-400 px-2 uppercase tracking-wider select-none border-r border-slate-800">Section</span>
                <button id="btn-sec-up" title="Move Up" class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-800 rounded transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                </button>
                <button id="btn-sec-down" title="Move Down" class="p-1.5 text-slate-400 hover:text-indigo-400 hover:bg-slate-800 rounded transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <button id="btn-sec-duplicate" title="Duplicate" class="p-1.5 text-slate-400 hover:text-emerald-400 hover:bg-slate-800 rounded transition-colors border-l border-slate-800 pl-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2"/></svg>
                </button>
                <button id="btn-sec-delete" title="Delete" class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-slate-800 rounded transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>

        </div>

    </div>

    <!-- Notification bubble -->
    <div id="toast" class="fixed bottom-6 right-6 px-4 py-3 bg-emerald-500 text-white rounded-lg shadow-xl text-xs font-semibold translate-y-24 opacity-0 transition-all duration-300 z-50 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        <span id="toast-msg">Saved!</span>
    </div>

    <!-- Embedded Initial Layout State -->
    <script>
        window.initialLayout = <?= json_encode($layout) ?>;
    </script>
    <script src="/assets/js/editor.js"></script>

</body>
</html>
