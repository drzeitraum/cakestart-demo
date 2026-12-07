# CakeStart Demo

A reference application for [CakeStart CMS](https://github.com/drzeitraum/cakestart), with a product catalog, news, layouts and reusable Cells. The application uses ordinary CakePHP controllers, models and templates.

## Quick start

Requires PHP 8.2+ with `intl`, `mbstring` and `pdo_mysql`, Composer, an empty dedicated MySQL database and a web server pointing to the application's `webroot/`.

The current public release is `1.0.0-RC1` (pre-release). Run:

```sh
composer create-project drzeitraum/cakestart-demo my-demo 1.0.0-RC1 --no-dev
```

Omit `--no-dev` if you need development tools. Use `.` instead of `my-demo` to install into the current empty directory.

Follow the interactive setup to configure the database and website URL. Save the administrator password and personal login URL printed by the installer. Sign in and change the password under **Users → your account → Edit**.

If you skip the wizard, configure `Datasources.default`, `App.fullBaseUrl` and `Security.salt` in `config/app_local.php`. Keep application and CakeStart debug settings disabled for a public site. Then run from the application root:

```sh
composer demo-install
```

Use a separate empty database. See [Installation](https://github.com/drzeitraum/cakestart/blob/main/docs/installation.md) for all installation options and recovery instructions.

## Template examples (RC3 development build)

- `templates/element/layouts/default.php`: the Developer API for navigation, breadcrumbs, current Section, locale and SEO metadata.
- `templates/News/index.php` and `templates/Products/index.php`: collection item URLs via `$this->CakeStart->itemUrl($item)`.
- `templates/cell/` and `src/View/Cell/`: ordinary CakePHP Cells.

CakeStart loads the helper automatically in Section layouts and Section-dispatched templates. URLs returned by the Developer API already include the application base path; output them with `h()` rather than routing them again. Controllers still supply their own content and metadata. Admin templates retain the existing Collection helper; Cells use normal CakePHP APIs. See the [Developer API](https://cakestart.dev/docs/api/) for details. These examples apply to the development build, not the public RC1 package.

Run `php tests/smoke/developer_api_templates.php` to check the template link and metadata contract without a database.

## Links

- [Live demo](https://demo.cakestart.dev/)
- [Documentation](https://cakestart.dev/)
- [CakeStart source and issues](https://github.com/drzeitraum/cakestart)

## License

[MIT](LICENSE.txt). CakePHP and third-party components retain their original copyright and license notices.
