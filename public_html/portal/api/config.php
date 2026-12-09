<?php
/* FineDots Employee Portal configuration. Secrets are loaded outside public_html
   or from the server environment; never put production credentials in this file. */

function portalLogException($context, Throwable $exception){
  error_log(sprintf(
    'FineDots %s: %s: %s at %s:%d (code %s)',
    $context,
    get_class($exception),
    $exception->getMessage(),
    $exception->getFile(),
    $exception->getLine(),
    (string)$exception->getCode()
  ));
}

$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 2);
$documentRoot = realpath($documentRoot) ?: $documentRoot;
$privateConfigPath = getenv('FINEDOTS_PRIVATE_CONFIG');
if($privateConfigPath === false || trim($privateConfigPath) === ''){
  $privateConfigPath = dirname(rtrim($documentRoot, DIRECTORY_SEPARATOR))
    . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . 'finedots-secrets.php';
}

$privateConfig = [];
$resolvedPrivateConfigPath = realpath($privateConfigPath);
$documentRootPrefix = rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
$privateConfigIsInsideDocumentRoot = $resolvedPrivateConfigPath !== false
  && (strtolower($resolvedPrivateConfigPath) === strtolower(rtrim($documentRoot, DIRECTORY_SEPARATOR))
    || strpos(strtolower($resolvedPrivateConfigPath), strtolower($documentRootPrefix)) === 0);

if($privateConfigIsInsideDocumentRoot){
  error_log('FineDots private configuration must be stored outside the document root.');
}elseif($resolvedPrivateConfigPath !== false && is_readable($resolvedPrivateConfigPath)){
  try{
    $loadedPrivateConfig = require $resolvedPrivateConfigPath;
    if(is_array($loadedPrivateConfig)){
      $privateConfig = $loadedPrivateConfig;
    }else{
      error_log('FineDots private configuration must return an array.');
    }
  }catch(Throwable $e){
    portalLogException('private configuration load failed', $e);
  }
}else{
  error_log('FineDots private configuration is missing or unreadable.');
}

$setting = static function($environmentName, $configKey, $default = '') use ($privateConfig){
  $environmentValue = getenv($environmentName);
  if($environmentValue !== false && $environmentValue !== '') return (string)$environmentValue;
  if(isset($_SERVER[$environmentName]) && $_SERVER[$environmentName] !== ''){
    return (string)$_SERVER[$environmentName];
  }
  $configValue = $privateConfig[$configKey] ?? $default;
  return is_scalar($configValue) ? (string)$configValue : (string)$default;
};

define('DB_DRIVER', 'mysql');
define('DB_HOST', $setting('FD_DB_HOST', 'DB_HOST', 'localhost'));
define('DB_PORT', (int)$setting('FD_DB_PORT', 'DB_PORT', '3306'));
define('DB_NAME', $setting('FD_DB_NAME', 'DB_NAME'));
define('DB_USER', $setting('FD_DB_USER', 'DB_USER'));
define('DB_PASS', $setting('FD_DB_PASS', 'DB_PASS'));
define('DB_CHARSET', 'utf8mb4');
define('DB_SQLITE_PATH', __DIR__ . '/../data/portal.db');

define('APP_SECRET', $setting('FD_APP_SECRET', 'APP_SECRET'));

define('SESSION_HOURS', 12);
define('SESSION_IDLE_MIN', 120);
define('MAX_LOGIN_ATTEMPTS', 6);
define('LOCKOUT_MINUTES', 15);
define('OTP_MINUTES', 5);
define('OTP_RESEND_COOLDOWN_SEC', 60);
define('OTP_MAX_ATTEMPTS', 5);

define('MAIL_TRANSPORT', 'log');
define('MAIL_FROM_ADDRESS', 'noreply@finedots.in');
define('MAIL_FROM_NAME', 'FineDots Employee Portal');
define('MAIL_EHLO_NAME', 'finedots.in');
define('MAIL_SMTP_HOST', '');
define('MAIL_SMTP_PORT', 587);
define('MAIL_SMTP_SECURE', 'tls');
define('MAIL_SMTP_USER', '');
define('MAIL_SMTP_PASS', '');

define('BOOTSTRAP_ADMIN_EMPID', $setting('FD_BOOTSTRAP_ADMIN_EMPID', 'BOOTSTRAP_ADMIN_EMPID'));
define('BOOTSTRAP_ADMIN_PASSWORD', $setting('FD_BOOTSTRAP_ADMIN_PASSWORD', 'BOOTSTRAP_ADMIN_PASSWORD'));
define('BOOTSTRAP_ADMIN_EMAIL', $setting('FD_BOOTSTRAP_ADMIN_EMAIL', 'BOOTSTRAP_ADMIN_EMAIL'));

define('ALLOW_ORIGIN', '');
define('TIMEZONE', 'Asia/Kolkata');
define('DEBUG_ERRORS', false);
