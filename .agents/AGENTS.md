# Apptechx Business OS Workspace Rules

These guidelines are permanent rules for modifying or developing this codebase:

## Architectural Rules
- **Builder Engine**: The main coordinator `App\Engine\BuilderEngine` is the single source of truth for the builder lifecycle.
- **Component-Driven**: Keep everything component-driven under `resources/components/`. All layout sections must supply a `component.json`, `schema.json`, `settings.php`, `render.php`, `editor.php`, and `preview.php`.
- **JSON Usage**: Always prefer structured JSON configuration storage payloads (e.g. for settings, properties, layouts) instead of hardcoding HTML structures inside databases or PHP logic.
- **AI Constraints**: Never generate HTML using AI. Layouts must compile dynamically from structured JSON configuration files.

## Clean Code & Refactoring Guidelines
- **No Rewrites of Working Modules**: Never rewrite functional, working modules. If an existing implementation is better than a rewrite, extend it instead of replacing it.
- **Zero Code Duplication**: Always look up existing classes and functions before writing helper logic. Never duplicate functions.
- **Strict Scope Boundaries**: Never modify files unrelated to the active target features (e.g. do not modify auth, billing, or tenant modules unless explicitly requested).
- **SOLID Principles**: Adhere strictly to SOLID principles, keeping classes thin, decoupled, and single-purpose.
- **Shared Hosting Compatibility**: Keep implementations lightweight, optimized, and compatible with PHP 8.3 standard features (avoid dependencies that require daemon services or customized shell settings).
- **Backward Compatibility**: Always maintain backward compatibility with previous layout arrays, view files, and session states.
- **Explain Before Coding**: Always explain the target architecture and list the planned file modifications before generating code.
- **Production-Ready**: Write only clean, self-documented, production-ready code blocks. No debug code or placeholders.
