# Sage 11 Modular Blocks Demo

[![Roots Sage](https://img.shields.io/badge/Roots-Sage_11-525ddc.svg?style=flat-skin)](https://roots.io/sage/)
[![ACF Pro](https://img.shields.io/badge/ACF-Pro_6.x-ff6b6b.svg?style=flat-skin)](https://www.advancedcustomfields.com/)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4.0-38bdf8.svg?style=flat-skin)](https://tailwindcss.com/)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D_8.2-777bb4.svg?style=flat-skin)](https://www.php.net/)

A professional, engineering-focused WordPress theme demonstration repository showcasing senior-level clean architecture, service layers, view composers, and reusable Gutenberg block components.

> [!NOTE]
> This codebase represents a production-grade template rather than a simple coding challenge. It demonstrates the mindset: **"I build WordPress applications like software products, not page-builder websites."**

---

## 🏗️ Architecture Overview

This repository integrates best practices in modern software engineering with WordPress theme development. The architecture utilizes a decoupled approach that separates field configuration, business logic, data processing, and template presentation.

```mermaid
graph TD
    ACF[ACF Pro Custom Fields] -->|Raw Field Input| BC[Block Controller: FullWidthCta]
    BC -->|Direct View Injection| VC[View Composer: FullWidthCtaComposer]
    BS[Service Layer: ButtonService] -->|Inject Dependency| VC
    VC -->|Normalize Data DTO| BT[Blade Template: full-width-cta.blade]
    BT -->|Render Layout| SC[Component: section-container]
    BT -->|Render Component| BP[Partial: button.blade]
```

### 1. WordPress Bedrock
Provides a modern development stack for WordPress:
*   **Dependency Management**: Handles WordPress core, plugins, and themes via Composer.
*   **Environment Configuration**: Separates configuration variables (e.g. database credentials, API keys) from the codebase using Dotenv.
*   **Enhanced Directory Layout**: Secures the server configuration by moving the web root to `/web/` and separating configuration parameters.

### 2. Roots Sage 11
The starter theme foundation, providing:
*   **Vite Asset Bundling**: Near-instantaneous Hot Module Replacement (HMR) and optimized build assets.
*   **Tailwind CSS v4**: Utility-first CSS styling compiled natively using Vite.
*   **Blade Templating**: Powering modern views with inheritances, slots, and component structures.

### 3. Roots Acorn
Bridges Laravel components into WordPress, bringing:
*   **IoC Container**: Manages class dependencies and registers Service Providers.
*   **View Composers**: Bind business logic dynamically to Blade views.
*   **Console Tools**: CLI Commands (`wp acorn`) to scaffold theme files.

### 4. Gutenberg Block Architecture
Using `log1x/acf-composer` to manage ACF custom fields entirely via PHP classes instead of JSON configuration files or database entries. This guarantees version control, ease of deployment, and programmatically validated schema definitions.

### 5. Service Layer
Introduces plain PHP classes (`app/Services/`) responsible for data transformation. Controllers remain slim and testable, while formatting, sanitization, and fallbacks are consolidated.

### 6. View Composers
Decouples the template markup from the source data:
*   The Block controller delegates all data-gathering tasks to the View Composer.
*   The View Composer queries the values, invokes the Service Layer, and passes sanitized parameters.
*   The Blade file operates under pure rendering responsibilities.

### 7. Reusable Partials & Components
Uses reusable Blade templates and layout components (e.g. `<x-section-container>`) to enforce unified design systems and DRY principles across the theme.

---

## 🌟 Key Features

*   **Full Width CTA Block**: Gutenberg block registered code-first.
*   **Reusable Button Partial**: Consistently exposes field settings (URL, label, target) for integration across multiple modules.
*   **Business Logic Isolation**: Blade views are restricted to presentation; data parsing is handled inside `ButtonService`.
*   **Security & Accessibility**:
    *   Dynamic link target checks append secure `noopener noreferrer` relationships.
    *   Inputs are escaped dynamically utilizing `esc_url()` and `esc_html()`.
    *   Features intuitive ARIA label fallbacks for assistive devices.
*   **Vite & Tailwind CSS v4 Integrated**: High-performance front-end configuration including modern CSS transitions, flex grids, and glassmorphism.

---

## 🛠️ Code Structure

### 1. Reusable Button Field Partial
Located at `app/Fields/Partials/Button.php`, it encapsulates the fields without repeating definitions:
```php
class Button extends Partial
{
    public function fields(): Builder
    {
        $button = Builder::make('button');
        $button
            ->addText('button_label', ['label' => __('Button Label', 'vietwebdev'), 'required' => 1])
            ->addUrl('button_url', ['label' => __('Button URL', 'vietwebdev'), 'required' => 1])
            ->addTrueFalse('open_in_new_tab', ['label' => __('Open In New Tab', 'vietwebdev')]);
        return $button;
    }
}
```

### 2. Normalization Service
Located at `app/Services/ButtonService.php`, it returns structured arrays with fail-safes:
```php
class ButtonService
{
    public function normalize(array $data): array
    {
        $label = trim($data['label'] ?? '');
        $url = trim($data['url'] ?? '');
        $openInNewTab = (bool) ($data['open_in_new_tab'] ?? false);

        $isValid = !empty($url) && !empty($label);

        return [
            'label' => esc_html($label ?: __('Learn More', 'vietwebdev')),
            'url' => $isValid ? esc_url($url) : '#',
            'target' => $openInNewTab ? '_blank' : '_self',
            'rel' => $openInNewTab ? 'noopener noreferrer' : '',
            'is_valid' => $isValid,
        ];
    }
}
```

### 3. View Composer Bindings
Located at `app/View/Composers/FullWidthCtaComposer.php`, it maps query results to variables using Dependency Injection:
```php
class FullWidthCtaComposer extends Composer
{
    protected static $views = ['blocks.full-width-cta'];
    protected ButtonService $buttonService;

    public function __construct(ButtonService $buttonService)
    {
        $this->buttonService = $buttonService;
    }

    public function with(): array
    {
        return [
            'title' => get_field('title') ?: '',
            'text' => get_field('text') ?: '',
            'button' => $this->buttonService->normalize([
                'label' => get_field('button_label'),
                'url' => get_field('button_url'),
                'open_in_new_tab' => get_field('open_in_new_tab'),
            ]),
        ];
    }
}
```

### 4. Pure Presentation Blade Views
Located at `resources/views/blocks/full-width-cta.blade.php`:
```blade
<x-section-container class="full-width-cta-section bg-gradient-to-br from-indigo-900 via-slate-900 to-indigo-950 text-white rounded-3xl py-16">
    <div class="relative z-10 max-w-3xl mx-auto text-center space-y-6">
        @if(!empty($title))
            <h2 class="text-3xl font-extrabold">{!! esc_html($title) !!}</h2>
        @endif
        @if(!empty($text))
            <p class="text-slate-300">{!! esc_html($text) !!}</p>
        @endif
        @include('partials.button')
    </div>
</x-section-container>
```

---

## 💎 Why This Architecture?

> [!IMPORTANT]
>
> *   **Maintainability**: Any updates to the CTA button's business rules (e.g. tracking click events or forcing external links to open in new windows) are resolved inside `ButtonService`. Views and block controllers remain completely unchanged.
> *   **Scalability**: Since button fields are wrapped inside a Composer Partial class, adding a button to a new block (e.g., an "Image Card" block) only requires `$fields->addPartial(Button::class)`. No duplicated definitions.
> *   **Separation of Concerns**: Keep HTML markup (`Blade`) clean from PHP conditions. This facilitates frontend teamwork since designers can adjust CSS classes without risking backend stability.
> *   **Robust Testing**: Because `ButtonService` is a Plain Old PHP Object (POPO), unit testing its normalization outcomes (checking fallbacks, target labels, and sanitization functions) is straightforward.
