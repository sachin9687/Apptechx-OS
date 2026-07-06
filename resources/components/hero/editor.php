<?php
/**
 * Universal Component System - Hero Sidebar Settings Editor
 */
?>
<div class="space-y-4 text-xs">
    <div>
        <label class="block text-slate-400 font-medium mb-1">Illustration Preview Mockup</label>
        <select name="show_visual" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded text-slate-200 outline-none focus:border-brand-500">
            <option value="1" <?= ($settings['show_visual'] ?? true) ? 'selected' : '' ?>>Show Browser mockup</option>
            <option value="0" <?= !($settings['show_visual'] ?? true) ? 'selected' : '' ?>>Hide Browser mockup</option>
        </select>
    </div>
    <div class="p-3 bg-indigo-500/5 rounded border border-indigo-500/10 text-[10px] text-indigo-400 leading-normal">
        💡 To edit headings, badges, or buttons directly, click on them inside the center canvas frame.
    </div>
</div>
