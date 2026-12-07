# Adriatec Montenegro — Main Website

Source repository for the main Adriatec Montenegro website: https://adriatec.me.

This repository is separate from the Adriatec Web digital-studio website at https://web.adriatec.me.

## Website sections

The main site is published in five languages:

- Montenegrin: /cnr/
- English: /en/
- Albanian: /sq/
- Russian: /ru/
- Turkish: /tr/

It also includes the product catalogue landing page, service detail pages, solutions galleries, privacy and terms pages, shared media assets, a sitemap, robots.txt, and the PHP contact-form handler.

## Technology

- HTML5, CSS and JavaScript
- PHP contact-form endpoint (mail.php)
- Apache / LiteSpeed-compatible .htaccess
- XML sitemap and robots.txt
- Canonical URLs, hreflang and JSON-LD structured data
- WebP image derivatives and original image assets

## Deployment

The production site is hosted separately on Hostinger / LiteSpeed. GitHub Pages is not a suitable deployment target because this website uses .htaccess rules and a PHP contact-form endpoint.

For a manual deployment, upload the repository contents to the public_html document root while preserving the language directories and media/ assets. Do not overwrite unrelated sites or subdirectories hosted in the same account.

### Production-only assets and contact details

- Product catalogue PDFs linked from catalog.html are retained on the production host under /kataloglar/ and are intentionally not copied into this source repository. Keep those files on the server when deploying an update.
- Direct telephone and WhatsApp contact details are intentionally omitted from this GitHub source copy. They remain configured on the live production site and must be handled separately through a private deployment-only process. Never add private phone details to this repository or its Git history.
- No hosting passwords, API tokens, SMTP credentials or other deployment secrets belong in this repository.

### Contact form

mail.php handles the website contact form and currently uses PHP mail(). A successful mail() call does not by itself guarantee inbox delivery; verify delivery on the production host.

## License and intellectual property

The original source code and documentation owned or authorized for licensing by the rights holder are published under the **Adriatec Source-Available Commercial License (ASACL) v1.0**. Read the [LICENSE](LICENSE) file before using this repository.

This is a proprietary source-available license, not an OSI-approved open-source license. Commercial use, production deployment, resale, redistribution, or commercial integration requires a separate written license.

Images, photographs, product visuals, logos, brand assets, fonts, icons, third-party/vendor content, and trademarks are excluded unless a separate notice expressly says otherwise. Their respective rights and terms remain applicable.

## Repository hygiene

The repository excludes archived ZIPs, experimental folders, old working backups, obsolete mail handlers, private configuration and production-only catalogue PDFs.
