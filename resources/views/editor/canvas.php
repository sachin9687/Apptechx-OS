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
                            <label class="block text-xs font-medium text-slate-300 mb-1.5">Text Value</label>
                            <textarea id="inspector-value" rows="4" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-100 outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"></textarea>
                        </div>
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
        <div class="flex-1 overflow-y-auto bg-slate-950 relative" id="editor-canvas">
            
            <!-- Raw Layout rendering loop -->
            <div id="page-wrapper" class="w-full">
                <?php render_theme($layout); ?>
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
