Changelog BraincraftedBootstrapBunde
====================================

Version 3.0.0
-------------

### Requirements

- Minimum PHP version is now 8.4.
- Minimum Symfony version is now 6.4 (6.4, 7.x and 8.x are supported).
- Minimum Twig version is now 3.13.
- `symfony/yaml` is now required (the service definitions are YAML files).

### Breaking changes

- `braincrafted:bootstrap:generate` and `braincrafted:bootstrap:install` no longer rely on
  `ContainerAwareInterface` (removed in Symfony 7). They receive their dependencies through the
  constructor and are registered as services (`braincrafted_bootstrap.command.generate` and
  `braincrafted_bootstrap.command.install`).
- `FlashMessage` now takes the `RequestStack` instead of the removed `session` service.
  It can also be autowired by its class name.
- `Util\LegacyFormHelper` was removed, as well as the `getExtendedType()` methods of the form
  type extensions (`getExtendedTypes()` is used instead).
- The default `customize.bootstrap_template` values now use the Twig namespace syntax
  (`@BraincraftedBootstrap/Bootstrap/bootstrap.less.twig`) instead of the removed
  `BraincraftedBootstrapBundle:Bootstrap:bootstrap.less.twig` notation.
- The `flash.html.twig` template uses `app.flashes()` instead of `app.session.flashbag`.
- The default paths no longer go up one level from `%kernel.project_dir%` (a leftover of the old
  `kernel.root_dir`, which pointed outside the project). If you rely on the defaults, files are now
  read from / written to:
  - `assets_dir`: `%kernel.project_dir%/vendor/twbs/bootstrap` (Sass: `.../vendor/twbs/bootstrap-sass/assets`)
  - `fontawesome_dir`: `%kernel.project_dir%/vendor/fortawesome/font-awesome`
  - `jquery_path`: `%kernel.project_dir%/vendor/jquery/jquery/jquery-1.11.1.js`
  - `fonts_dir`: `%kernel.project_dir%/public/fonts` (was `../web/fonts`)
  - `customize.bootstrap_output`: `%kernel.project_dir%/assets/less/bootstrap.less`
    (Sass: `%kernel.project_dir%/assets/sass/bootstrap.scss`)

### Deprecations

- The `options` option of the `bootstrap_collection` form type is deprecated: it has had no effect since
  Symfony 3.0. Use `entry_options` instead.
- `Composer\ScriptHandler` uses `Process::fromShellCommandline()`.
- Native parameter/return types were added to several protected methods (`FormActionsType::addButton()`,
  `InputGroupButtonExtension::addButton()`/`storeButton()`, `InstallCommand::getSrcDir()`/`getDestDir()`,
  `BraincraftedBootstrapExtension::configure*()`/`processSassConfiguration()`, `ScriptHandler` static methods):
  subclasses overriding them must update their signatures.

### Development

- Tests migrated to PHPUnit 12 and Mockery 1.6 (attributes, typed fixtures, real assertions).
- Travis CI replaced by GitHub Actions.

Version 1.2.0
-------------

- Added support for Assetic
