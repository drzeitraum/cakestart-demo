# CakeStart Demo

A reference application for [CakeStart CMS](https://github.com/drzeitraum/cakestart), with a product catalog, news, layouts and reusable Cells. The application uses ordinary CakePHP controllers, models and templates.

## Quick start

Requires PHP 8.2+ with `intl`, `mbstring` and `pdo_mysql`, Composer, an empty dedicated MySQL database and a web server pointing to the application's `webroot/`.

After the packages are published, run:

```sh
composer create-project drzeitraum/cakestart-demo my-demo
```

Follow the interactive setup to configure the database and website URL. Save the administrator password and personal login URL printed by the installer. Sign in and change the password under **Users → your account → Edit**.

If you skip the wizard, configure `Datasources.default`, `App.fullBaseUrl` and `Security.salt` in `config/app_local.php`. Keep application and CakeStart debug settings disabled for a public site. Then run from the application root:

```sh
composer demo-install
```

Use a separate empty database. See [Installation](https://github.com/drzeitraum/cakestart/blob/main/docs/installation.md) for all installation options and recovery instructions.

## Links

- [Live demo](https://demo.cakestart.dev/)
- [Documentation](https://cakestart.dev/)
- [CakeStart source and issues](https://github.com/drzeitraum/cakestart)

## License

[MIT](LICENSE.txt). CakePHP and third-party components retain their original copyright and license notices.
