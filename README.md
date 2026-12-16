# Magento 2 Content

[![Latest Stable Version](https://poser.pugx.org/mygento/module-content/v/stable)](https://packagist.org/packages/mygento/module-content)
[![Total Downloads](https://poser.pugx.org/mygento/module-content/downloads)](https://packagist.org/packages/mygento/module-content)

**Mygento Content** is a Magento 2 module that allows you to export and import CMS pages and static blocks between your Magento database and files.

It helps developers keep CMS content under version control, synchronize content between environments, and deploy CMS changes alongside application code.

## Features

- **CMS Pages Export** – Export CMS pages from Magento to files.
- **CMS Pages Import** – Import CMS pages from files into Magento.
- **CMS Blocks Export** – Export CMS static blocks from Magento to files.
- **CMS Blocks Import** – Import CMS static blocks from files into Magento.
- **Version Control** – Keep CMS content in your Git repository.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.x
- PHP version supported by your Magento installation
- Composer

## Installation

Install the module using Composer:

```bash
composer require mygento/module-content
```

Enable the module:

```bash
bin/magento module:enable Mygento_Content
```

Run Magento setup:

```bash
bin/magento setup:upgrade
```

Clean the cache:

```bash
bin/magento cache:clean
```

## Configuration

The module adds a configuration section to Magento Admin.

Navigate to:

**Stores → Configuration → Mygento → Content Import/Export**

The configuration section provides four operations:

| Operation | Description |
|---|---|
| Export CMS Blocks | Export CMS static blocks to files |
| Export CMS Pages | Export CMS pages to files |
| Import CMS Blocks | Import CMS static blocks from files |
| Import CMS Pages | Import CMS pages from files |

Use the corresponding buttons to execute the desired operation.

## Usage

### Export CMS content

Exporting CMS content allows you to store the current database content in files.

Available export operations:

- Export CMS Blocks
- Export CMS Pages

This is useful when initializing a repository with existing CMS content or retrieving changes made directly in Magento Admin.

### Import CMS content

Importing CMS content loads content definitions from files into Magento.

Available import operations:

- Import CMS Blocks
- Import CMS Pages

This allows you to deploy CMS content changes without manually recreating pages and blocks in Magento Admin.

## Typical Workflow

A recommended workflow for managing CMS content across multiple environments:

### 1. Export content

Export existing CMS pages and static blocks from the development environment.

### 2. Commit files to Git

Add the exported files to your project repository.

```bash
git add .
git commit -m "Update CMS content"
```

### 3. Deploy changes

Deploy the application code and CMS content files to the target environment.

### 4. Import content

Use the import operations in Magento Admin to synchronize CMS pages and blocks with the deployed files.

### 5. Verify changes

Check the affected CMS pages and static blocks in Magento Admin and on the storefront.

## Development

### Dependencies

The module uses the following Composer dependencies:

| Package | Purpose |
|---|---|
| `mygento/module-base` | Mygento base module |
| `magento/module-cms` | Magento CMS functionality |
| `mustangostang/spyc` | YAML parsing |

## Compatibility

The module is tested with Magento 2.4.x.

## License

This project is licensed under the Open Software License 3.0 (OSL-3.0).

See [LICENSE](https://opensource.org/license/osl-3-0-php) for details.

## Support

- **Issues:** [GitHub Issues](https://github.com/mygento/module-content/issues)
- **Source code:** [GitHub Repository](https://github.com/mygento/module-content)
- **Packagist:** [mygento/module-content](https://packagist.org/packages/mygento/module-content)
