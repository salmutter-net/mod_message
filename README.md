# mod_message

A Joomla module for a text message block with an optional eyebrow label, a two-part headline, body text, and a CTA button.

## Features

- **Eyebrow**: Small label above the headline (optional)
- **Two-part headline**: Primary (bold) + secondary (regular weight) in a single `<h2>`
- **Body text**: WYSIWYG editor field (optional)
- **CTA Button**: Optional, with linktype switch (URL, Article, Menu)
- **CSS-Architektur**: Base + Local – works across all templates
- **JS-Architektur**: Template-local JS auto-loaded as `type="module"` when present
- **Standalone**: No dependencies, works with any template

## Requirements

- Joomla 4.x oder 5.x
- PHP 8.0+

## Installation

1. ZIP erstellen:
   ```bash
   cd modules/mod_message
   zip -r mod_message.zip . -x "*.scss" -x "README.md"
   ```

2. In Joomla installieren:
   **System → Install → Extensions → Upload Package File**

3. Modul anlegen:
   **Content → Site Modules → New → mod_message**

## Configuration

| Field | Description |
|-------|-------------|
| **eyebrow** | Small label above the headline (optional) |
| **headline_primary** | Bold part of the headline (required) |
| **headline_secondary** | Regular-weight part after the primary (optional) |
| **body** | Editor field for body text (optional) |
| **cta_linktype** | None / URL / Article / Menu |
| **cta_text** | Button label |
| **cta_target** | `_self` or `_blank` (URL only) |

## Template Integration

The module uses a **Base + Local** asset architecture. Base CSS is always loaded from the module. The template can provide additional CSS and JS which are auto-detected and loaded.

### Local CSS

Place a compiled CSS file at:
```
media/templates/site/{template}/css/mod_message/local.css
```

### Local JS

Place a compiled JS file at:
```
media/templates/site/{template}/js/mod_message/local.js
```

Loaded as `type="module"` — use for any DOM-dependent behaviour specific to the template.

### With Laravel Mix / webpack

```js
.sass('html/mod_message/local.scss', mediaPath + '/css/mod_message/local.css')
.js('js/mod_message/local.js',       mediaPath + '/js/mod_message')
```

### CSS Custom Properties

Override these in your local CSS:

```css
.mod-message {
    --mm-gap: 1rem;
}
```

## File Structure

```
mod_message/
├── mod_message.xml              # Manifest
├── mod_message.php              # Entry point
├── tmpl/
│   └── default.php              # Layout
└── media/css/
    └── default.css              # Base CSS (always loaded)

templates/yourtemplate/
├── html/mod_message/            # Layout override (optional)
│   └── default.php
├── css/mod_message/
│   └── local.css                # Local CSS (optional, auto-detected)
└── js/mod_message/
    └── local.js                 # Local JS (optional, auto-detected, type=module)
```

Resolved media paths (Joomla):
```
media/templates/site/{template}/css/mod_message/local.css
media/templates/site/{template}/js/mod_message/local.js
```

## Changelog

### 1.0.0
- Initial release
- Eyebrow, two-part headline, body, CTA
- Base + Local CSS/JS architecture
