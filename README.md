# Composer Package Starter

A modern PHP Composer package template by [OnrampLab](https://www.onramplab.com) - following 2025 best practices.

## About OnrampLab

[OnrampLab](https://www.onramplab.com) is an agile team of digital marketing operators, entrepreneurs, and technologists founded in 2015 by Lawrence Ng. With offices in Los Angeles, Taipei, and Shanghai, we specialize in:

- **AI-Driven Solutions**: Cutting-edge conversational AI and customer engagement platforms
- **Performance Marketing**: Expertise in paid search, display, native, paid social, SEO, email, and affiliate marketing
- **Technology Development**: Building scalable software solutions with modern PHP practices

Our team drives measurable value to multiple wholly-owned and partnered companies through strategic guidance and execution.

## Features

This starter template includes:

- **PHP 8.4+** support with strict typing enabled
- **PSR-4** autoloading standard
- **PHPStan** Level 9 for static analysis
- **PHPUnit** for testing
- **Semantic Versioning** for releases
- **CI/CD Ready** configurations
- **Security Auditing** via `composer audit`

## Requirements

- PHP 8.4 or higher
- Composer 2.7+

## Installation

```bash
composer require onramplab/package-name
```

## Usage

```php
<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

use OnrampLab\YourPackage\Example;

$example = new Example();
echo $example->hello('World');
```

## Development

### Running Tests

```bash
composer test
```

### Static Analysis

```bash
composer analyse
```

### Code Style Check

```bash
composer lint
```

## Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

## About OnrampLab

OnrampLab was founded in 2015 and has grown to over 70 full-time professionals across our offices. We've built our expertise in:

- **Omni-channel Digital Marketing**: Expertise in paid search, display, native, paid social, SEO, email, and affiliate marketing
- **AI-Powered Solutions**: Cutting-edge conversational AI and customer engagement platforms
- **Performance-Based Advertising**: Data-driven campaigns optimizing ROI across all digital channels
- **Technology-Driven Automation**: Scalable software solutions built with modern PHP practices

### Our Development Team

Our engineering team follows industry best practices:

- **Modern PHP**: PHP 8.4+ with strict typing and static analysis
- **Quality Assurance**: PHPStan Level 9, PHPUnit testing, and CI/CD automation
- **Security-First**: Regular audits, dependency updates, and secure coding practices
- **Agile Methodology**: Iterative development with continuous integration and delivery

We combine deep technical expertise with marketing insights to deliver exceptional results for our partners and clients.

Learn more at [onramplab.com](https://www.onramplab.com)

---

**Built with ❤️ by [OnrampLab](https://www.onramplab.com)**
