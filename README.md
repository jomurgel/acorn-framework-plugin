# Acorn Framework Plugin

A modern, extensible WordPress plugin framework for building custom Gutenberg blocks with class-based architecture, PSR-4 autoloading, and comprehensive development tooling.

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Development Scripts](#development-scripts)
  - [Block Creation](#block-creation)
  - [Asset Building](#asset-building)
  - [Manifest Generation](#manifest-generation)
  - [Plugin Renaming](#plugin-renaming)
  - [Code Quality](#code-quality)
- [WordPress Scripts Integration](#wordpress-scripts-integration)
- [Autoloader & Class Structure](#autoloader--class-structure)
  - [PSR-4 Autoloading](#psr-4-autoloading)
  - [Class Architecture](#class-architecture)
  - [Block System](#block-system)
- [Block Template System](#block-template-system)
  - [Template Structure](#template-structure)
  - [Template Variables](#template-variables)
  - [Customizing Templates](#customizing-templates)
- [Block Development Workflow](#block-development-workflow)
- [Configuration Files](#configuration-files)
- [Advanced Features](#advanced-features)
  - [Custom Block Registration](#custom-block-registration)
  - [Plugin Extensibility](#plugin-extensibility)
  - [Performance Optimizations](#performance-optimizations)
- [Contributing](#contributing)
- [Quick Start Checklist](#quick-start-checklist)

## Features

- **Modern Block Development**: Built with `@wordpress/scripts` and follows WordPress best practices
- **PSR-4 Autoloading**: Automatic class loading based on namespace structure
- **Interactive Block Creator**: CLI tool for generating new blocks with customizable options
- **Class-Based Architecture**: Clean, object-oriented structure with traits and interfaces
- **Dynamic & Static Blocks**: Support for both server-side (PHP) and client-side (JS) rendered blocks
- **Comprehensive Linting**: ESLint, Stylelint, and PHPCS with WordPress coding standards
- **Plugin Renaming**: Built-in script to rebrand the entire framework for your project

## Requirements

- WordPress 5.9+
- PHP 8.1+
- Node.js 16+
- Composer

## Installation

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Build Assets

```bash
# Development build (with file watching)
npm run start

# Production build
npm run build
```

## Project Structure

```
acorn-framework/
├── framework.php                   # Main plugin file with autoloader
├── classes/                        # PHP classes (autoloaded)
│   ├── plugin.php                 # Main plugin class
│   ├── blocks/
│   │   ├── abstract-block.php     # Base class for blocks
│   │   └── block-manager.php      # Block registration manager
│   │   └── manifest-helper.php    # Reads the blocks-manifest for registration.
│   ├── interfaces/                # PHP interfaces
│   ├── traits/                    # Reusable traits (Singleton, Asset_Loader, etc.)
│   └── admin/                     # Admin functionality
├── src/blocks/                    # Block source files
│   └── [block-name]/
│       ├── block.json            # Block metadata
│       ├── edit.js               # Editor component
│       ├── index.js              # Entry point
│       ├── render.php            # Server-side rendering (dynamic blocks)
│       ├── save.js               # Save function (static blocks)
│       ├── style.scss            # Frontend styles
│       └── view.js               # Frontend JavaScript
├── build/                        # Built assets (generated)
│   ├── blocks-manifest.php       # Auto-generated block registry
│   └── [block-name]/             # Compiled block assets
├── block-template/               # Block generator templates
│   └── files/
│       ├── block.json.mustache
│       ├── render.php.mustache
│       └── *.mustache
├── scripts/                      # Development scripts
└── phpcs.xml                     # PHP coding standards config
```

## Development Scripts

### Block Creation

Create new blocks interactively with customizable options:

```bash
npm run create-block [block-name]
```

**Features:**
- Interactive prompts for title, description, category, and icon
- Searchable Dashicon picker with autocomplete
- Choice between dynamic (server-rendered) and static (client-rendered) blocks
- Automatic file generation from Mustache templates
- JSON validation for generated block.json files

**Example Usage:**
```bash
npm run create-block hero-banner
# Prompts for:
# - Block title: "Hero Banner"
# - Description: "A customizable hero banner block"
# - Category: design, widgets, text, etc.
# - Dashicon: searchable list of WordPress icons
# - Variant: dynamic or static rendering
```

### Asset Building

Build and compile all block assets:

```bash
npm run build        # Production build + manifest generation
npm run start        # Development build with file watching
```

**What happens:**
1. `@wordpress/scripts build` compiles JS/CSS from `src/blocks/`
2. Post-build hook runs manifest generator
3. `blocks-manifest.php` is created for efficient block registration

### Manifest Generation

Automatically generates a PHP manifest file for efficient block registration:

```bash
node scripts/generate-manifest.js
```

**Process:**
- Scans `src/blocks/` for `block.json` files
- Creates `build/blocks-manifest.php` with block metadata
- Enables WordPress 6.7+ performance optimizations
- Used by Block_Manager for automatic block registration

### Plugin Renaming

Rebrand the entire framework for your project:

```bash
npm run rename-plugin              # Interactive rename
npm run rename-plugin --dry-run    # Preview changes
```

**Features:**
- Interactive prompts for new plugin name and display name
- Intelligent replacement of all naming conventions:
  - `acorn-framework` → `your-plugin`
  - `AcornFramework` → `YourPlugin`
  - `ACORN_FRAMEWORK_PLUGIN` → `YOUR_PLUGIN`
  - And more...
- Processes PHP, JS, JSON, and markdown files
- Excludes build/, node_modules/, and vendor/ directories
- Dry-run mode for previewing changes

### Code Quality

Comprehensive linting and formatting tools:

```bash
npm run lint           # Lint all code (JS, CSS, PHP)
npm run lint:js        # ESLint for JavaScript
npm run lint:css       # Stylelint for CSS/SCSS
npm run lint:php       # PHPCS with WordPress standards

npm run lint:js:fix    # Auto-fix JavaScript issues
npm run lint:php:fix   # Auto-fix PHP issues
npm run format         # Format JavaScript code
```

## WordPress Scripts Integration

This plugin leverages [`@wordpress/scripts`](https://www.npmjs.com/package/@wordpress/scripts) for:

- **Build Process**: Webpack configuration optimized for WordPress blocks
- **Asset Management**: Automatic dependency extraction and versioning
- **Code Quality**: ESLint and Stylelint with WordPress standards
- **Development Tools**: Hot reloading and file watching
- **Block Registration**: Modern block.json-based registration

### Key Benefits:
- Zero webpack configuration required
- Automatic WordPress dependency management
- Built-in support for JSX, SCSS, and ES6+
- Performance optimizations (code splitting, tree shaking)
- WordPress 6.0+ compatibility

## Autoloader & Class Structure

### PSR-4 Autoloading

The plugin uses PSR-4 autoloading for clean, modern PHP architecture:

```php
// Namespace: AcornFramework\Blocks\Hero_Banner
// File: classes/blocks/hero-banner.php
// Class: Hero_Banner
```

**Naming Convention:**
- **Namespace**: `AcornFramework`
- **Directory**: `classes/`
- **File naming**: kebab-case (`hero-banner.php`)
- **Class naming**: Snake_Case (`Hero_Banner`)

### Class Architecture

**Base Classes:**
- `Plugin`: Main plugin singleton with component management
- `Abstract_Block`: Base class for all custom blocks

**Traits:**
- `Singleton`: Reusable singleton pattern
- `Asset_Loader`: Helper methods for enqueueing scripts/styles
- `Settings_Manager`: Plugin settings management

**Interfaces:**
- `Hookable`: Ensures consistent hook initialization
- `Renderable`: Contract for renderable components

### Block System

**Dynamic Blocks (Server-Rendered):**
```php
class Hero_Banner extends Abstract_Block {
    public function render($attributes = [], $content = '', $block = null) {
        // Server-side rendering logic
        return $html;
    }
}
```

**Features:**
- Automatic attribute handling from block.json
- Built-in CSS class generation
- Helper methods for safe attribute access
- Integration with WordPress block editor

## Block Template System

### Template Structure

Custom block templates use Mustache for flexible code generation:

```
block-template/files/
├── block.json.mustache        # Block metadata
├── edit.js.mustache          # Editor component
├── render.php.mustache       # PHP render class
├── save.js.mustache          # Save function (static blocks)
├── style.scss.mustache       # Frontend styles
└── view.js.mustache          # Frontend JavaScript
```

### Template Variables

Available in all template files:

- `{{slug}}`: Block slug (hero-banner)
- `{{title}}`: Display title (Hero Banner)
- `{{description}}`: Block description
- `{{category}}`: Block category
- `{{dashicon}}`: Dashicon name
- `{{variant}}`: dynamic or static
- `{{namespace}}`: acorn-framework
- `{{pascalCasedBlockName}}`: Hero_Banner
- `{{blockClassName}}`: wp-block-acorn-framework-hero-banner

### Customizing Templates

1. Modify existing `.mustache` files in `block-template/files/`
2. Add new template files for additional functionality
3. Use conditional logic: `{{#isDynamic}}...{{/isDynamic}}`
4. Templates automatically validate generated JSON

## Block Development Workflow

### 1. Create a New Block

```bash
npm run create-block pricing-table
# Follow interactive prompts
```

### 2. Develop Block Components

Edit the generated files in `src/blocks/pricing-table/`:
- `edit.js`: Block editor interface
- `render.php`: Server-side rendering (dynamic blocks)
- `save.js`: Client-side save function (static blocks)
- `style.scss`: Block styles
- `view.js`: Frontend interactions

### 3. Build and Test

```bash
npm run build    # Compile assets
```

The block automatically appears in WordPress admin due to:
- Auto-generated `blocks-manifest.php`
- Block_Manager automatic registration
- WordPress 6.7+ performance APIs

### 4. Customize Block Logic

For dynamic blocks, extend the PHP render class:

```php
// In render.php
class Pricing_Table extends Abstract_Block {
    public function render($attributes = [], $content = '', $block = null) {
        $classes = $this->get_block_classes($attributes, 'wp-block-acorn-framework-pricing-table');
        
        ob_start();
        ?>
        <div <?php echo get_block_wrapper_attributes(['class' => $classes]); ?>>
            <!-- Your block HTML -->
        </div>
        <?php
        return ob_get_clean();
    }
}
```

## Configuration Files

### ESLint Configuration (.eslintrc.js)
- Extends WordPress ESLint standards
- Custom rules for project needs
- Block-specific linting rules

### Stylelint Configuration (.stylelintrc.js)
- WordPress CSS standards
- Custom CSS rules
- Ignores build files

### PHPCS Configuration (phpcs.xml)
- WordPress Coding Standards (WPCS)
- PHP 8.1+ compatibility checks
- Custom exclusions for modern PHP patterns
- Text domain validation

### Editor Configuration (.editorconfig)
- Consistent coding style across editors
- Tab indentation for PHP (WordPress standard)
- Space indentation for JS/CSS

## Advanced Features

### Custom Block Registration

The Block_Manager automatically:
- Scans `build/` directory for blocks
- Registers blocks using WordPress 6.7+ APIs
- Handles both dynamic and static blocks
- Manages asset enqueuing and dependencies

### Plugin Extensibility

Add new components to the plugin:

```php
// In classes/plugin.php
private function load_components() {
    $this->components = [
        'blocks' => new Blocks\Block_Manager(),
        'admin' => new Admin\Admin_Manager(),
        'api' => new Api\Rest_Api(),
        // Add your custom components
    ];
}
```

### Performance Optimizations

- WordPress 6.7+ block registration APIs
- Automatic asset dependency management
- Lazy loading of block components
- Efficient manifest-based registration

## Contributing

1. Follow WordPress coding standards
2. Run linting before committing: `npm run lint`
3. Test thoroughly with `npm run build`
4. Use meaningful commit messages
5. Add PHPDoc comments for all methods

## Quick Start Checklist

- [ ] Install dependencies: `composer install && npm install`
- [ ] Create your first block: `npm run create-block my-block`
- [ ] Build assets: `npm run build`
- [ ] Customize the block in `src/blocks/my-block/`
- [ ] Rename the plugin: `npm run rename-plugin`
- [ ] Test in WordPress admin
- [ ] Lint your code: `npm run lint`
