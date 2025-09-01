<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.8
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

/*
 * Configure paths required to find CakePHP + general filepath constants
 */
require __DIR__ . '/paths.php';

/*
 * Bootstrap CakePHP.
 *
 * Does the various bits of setup that CakePHP needs to do.
 * This includes:
 *
 * - Registering the CakePHP autoloader.
 * - Setting the default application paths.
 */
require CORE_PATH . 'config' . DS . 'bootstrap.php';

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Configure\Engine\PhpConfig;
use Cake\Datasource\ConnectionManager;
use Cake\Error\ConsoleErrorHandler;
use Cake\Error\ErrorHandler;
use Cake\Http\ServerRequest;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\Mailer\TransportFactory;
use Cake\Routing\Router;
use Cake\Utility\Security;

/*
 * See https://github.com/josegonzalez/php-dotenv for API details.
 *
 * Uncomment block of code below if you want to use `.env` file during development.
 * You should copy `config/.env.example` to `config/.env` and set/modify the
 * variables as required.
 *
 * The purpose of the .env file is to emulate the presence of the environment
 * variables like they would be present in production.
 *
 * If you use .env files, be careful to not commit them to source control to avoid
 * security risks. See https://github.com/josegonzalez/php-dotenv#general-security-information
 * for more information for recommended practices.
*/
// if (!env('APP_NAME') && file_exists(CONFIG . '.env')) {
//     $dotenv = new \josegonzalez\Dotenv\Loader([CONFIG . '.env']);
//     $dotenv->parse()
//         ->putenv()
//         ->toEnv()
//         ->toServer();
// }

/*
 * Read configuration file and inject configuration into various
 * CakePHP classes.
 *
 * By default there is only one configuration file. It is often a good
 * idea to create multiple configuration files, and separate the configuration
 * that changes from configuration that does not. This makes deployment simpler.
 */
try {
    Configure::config('default', new PhpConfig());
    Configure::load('app', 'default', false);
} catch (\Exception $e) {
    exit($e->getMessage() . "\n");
}

/*
 * Load an environment local configuration file to provide overrides to your configuration.
 * Notice: For security reasons app_local.php **should not** be included in your git repo.
 */
if (file_exists(CONFIG . 'app_local.php')) {
    Configure::load('app_local', 'default');
}

/*
 * When debug = true the metadata cache should only last
 * for a short time.
 */
if (Configure::read('debug')) {
    Configure::write('Cache._cake_model_.duration', '+2 minutes');
    Configure::write('Cache._cake_core_.duration', '+2 minutes');
    // disable router cache during development
    Configure::write('Cache._cake_routes_.duration', '+2 seconds');
}

/*
 * Set the default server timezone. Using UTC makes time calculations / conversions easier.
 * Check http://php.net/manual/en/timezones.php for list of valid timezone strings.
 */
date_default_timezone_set(Configure::read('App.defaultTimezone'));

/*
 * Configure the mbstring extension to use the correct encoding.
 */
mb_internal_encoding(Configure::read('App.encoding'));

/*
 * Set the default locale. This controls how dates, number and currency is
 * formatted and sets the default language to use for translations.
 */
ini_set('intl.default_locale', Configure::read('App.defaultLocale'));

/*
 * Register application error and exception handlers.
 */
$isCli = PHP_SAPI === 'cli';
if ($isCli) {
    (new ConsoleErrorHandler(Configure::read('Error')))->register();
} else {
    (new ErrorHandler(Configure::read('Error')))->register();
}

/*
 * Include the CLI bootstrap overrides.
 */
if ($isCli) {
    require __DIR__ . '/bootstrap_cli.php';
}

/*
 * Set the full base URL.
 * This URL is used as the base of all absolute links.
 */
$fullBaseUrl = Configure::read('App.fullBaseUrl');
if (!$fullBaseUrl) {
    $s = null;
    if (env('HTTPS')) {
        $s = 's';
    }

    $httpHost = env('HTTP_HOST');
    if (isset($httpHost)) {
        $fullBaseUrl = 'http' . $s . '://' . $httpHost;
    }
    unset($httpHost, $s);
}
if ($fullBaseUrl) {
    Router::fullBaseUrl($fullBaseUrl);
}
unset($fullBaseUrl);

Cache::setConfig(Configure::consume('Cache'));
ConnectionManager::setConfig(Configure::consume('Datasources'));
TransportFactory::setConfig(Configure::consume('EmailTransport'));
Mailer::setConfig(Configure::consume('Email'));
Log::setConfig(Configure::consume('Log'));
Security::setSalt(Configure::consume('Security.salt'));

/*
 * Setup detectors for mobile and tablet.
 */
ServerRequest::addDetector('mobile', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isMobile();
});
ServerRequest::addDetector('tablet', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isTablet();
});

/*
 * You can set whether the ORM uses immutable or mutable Time types.
 * The default changed in 4.0 to immutable types. You can uncomment
 * below to switch back to mutable types.
 *
 * You can enable default locale format parsing by adding calls
 * to `useLocaleParser()`. This enables the automatic conversion of
 * locale specific date formats. For details see
 * @link https://book.cakephp.org/4/en/core-libraries/internationalization-and-localization.html#parsing-localized-datetime-data
 */
// TypeFactory::build('time')
//    ->useMutable();
// TypeFactory::build('date')
//    ->useMutable();
// TypeFactory::build('datetime')
//    ->useMutable();
// TypeFactory::build('timestamp')
//    ->useMutable();
// TypeFactory::build('datetimefractional')
//    ->useMutable();
// TypeFactory::build('timestampfractional')
//    ->useMutable();
// TypeFactory::build('datetimetimezone')
//    ->useMutable();
// TypeFactory::build('timestamptimezone')
//    ->useMutable();

/*
 * Custom Inflector rules, can be set to correctly pluralize or singularize
 * table, model, controller names or whatever other string is passed to the
 * inflection functions.
 */
//Inflector::rules('plural', ['/^(inflect)or$/i' => '\1ables']);
//Inflector::rules('irregular', ['red' => 'redlings']);
//Inflector::rules('uninflected', ['dontinflectme']);
Configure::write('email_support', 'noreply@onebet.vip');
// Configure::write('Pusher.domain', 'OffshoreGames');
// Configure::write('Pusher.key', '79276cde0882d38d46b2');
// Configure::write('Pusher.cluster', 'ap1');
// Configure::write('CoinRemitter.api_key', '$2y$10$wjm.DMxK5.khra6/KBoQM.hdEKiK3xgDgv6vqiev1/p1w7v6Et0NO');
// Configure::write('CoinRemitter.password', '0ff5h0r3BTC@P1');
Configure::write('CoinRemitter.api_key', '$2y$10$WKZW.2YxO38nVqraadIsYeqd10iRtSQ3Yj61AjRL/0j6oPjzq1m6e');
Configure::write('CoinRemitter.password', '0ff5h0r3TCN@P1');
Configure::write('CoinRemitter.url', 'https://coinremitter.com/api/v3/TCN');
//Configure::write('Emonix.secret', 'MIIBUwIBADANBgkqhkiG9w0BAQEFAASCAT0wggE5AgEAAkEAvVZmmKudGKiGNoGLB+pCaodXMcBPnz1hFp1FNPDRkAOBArVsx5bVGU5azoR0wvgQFkytp05hg2y5+DbDw4sZ');
//Configure::write('E-Snapped.key', 'MIIBVQIBADANBgkqhkiG9w0BAQEFAASCAT8wggE7AgEAAkEAuFCFUqapt3WeM3lkb6O04piQOsQs0K7WQzH38MbEo85k5hiLhjt05a6WTq6WQ2diyOMYGtqNVU1NsnN6XdxKEwIDAQABAkEAjDVEllEN');
//Configure::write('Emonix.secret', 'MIIBVQIBADANBgkqhkiG9w0BAQEFAASCAT8wggE7AgEAAkEAqyaDpyoBrU7AyHeeQ1JpDhUC94hlosbzTZSv6NlOyCjDYmapwuXqLtNYGUzphwcvC6lh26pGieVnjf5wmVymDwIDAQABAkEAhN72sI2FFcYhFsD+5icRljQrxH5o4VFxTBaV5sDmT69IRhw185r2ARbK2YUieuiikuOiBfs6NIdPZSxkwdDVAQIhAN39oMCgQ641XX2rJwJzYFmAXv8YPMdW7VhgMwALPV6BAiEAxV70RWJzApl4NVQetSDedeMCbhs/Pve1upN32yHe3I8CIA6Kn64ekXBm9IHX5U1Gy4fxXceuCcUxD4kbfBvDoLiBAiArUZvrXqA/gc+QZNYYiw5IcXqnD/PhrhyExrkXr2dqoQIhAMFOOaR9NIZyy8PE+Jp+GafC45kdPjTrXlisSIm/SQs3');

//LIVE - PESO
// Configure::write('E-Snapped.url', 'http://ws.e-snapped.com');
// Configure::write('E-Snapped.key', 'admin.somi');
// Configure::write('E-Snapped.secret', '1n1g0t3ch#');
// Configure::write('E-Snapped.callback-secret', 'Qwerty1#$');

//LIVE
Configure::write('E-Snapped.url', 'https://ws.e-snapped.com');
Configure::write('E-Snapped.key', 'admin.vivendi');
Configure::write('E-Snapped.secret', 'CxHznuiSodsMAc7cRQe8');
Configure::write('E-Snapped.callback-secret', 'Qwerty1#$Viv');

$tokens = ['ab0509b65babf7x', '4b1ba709440eafx']; //['ab0509b65babf7', '4b1ba709440eaf', 'c0184d17967638', '1330a713fd1d36', 'c3aefcda1bfd74', '433b8e34e106fd'];
shuffle($tokens);
Configure::write('ipinfo.token', $tokens[0] );

//DEV
// Configure::write('E-Snapped.url', 'http://test.ws.e-snapped.com');
// Configure::write('E-Snapped.key', 'admin.test-vivendi');
// Configure::write('E-Snapped.secret', 'qwerty1');
// Configure::write('E-Snapped.callback-secret', 'Qwerty1#$');

Configure::write('e-pocket.url', 'https://dev-voucher.epocket.ph');