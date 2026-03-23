<?php
/*
 * ---------------------------------------------------------------
 * APPLICATION ENVIRONMENT
 * ---------------------------------------------------------------
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

switch (ENVIRONMENT)
{
    case 'development':
        error_reporting(-1);
        ini_set('display_errors', 1);
    break;

    case 'testing':
    case 'production':
        ini_set('display_errors', 0);
        if (version_compare(PHP_VERSION, '5.3', '>='))
        {
            error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
        }
        else
        {
            error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
        }
    break;

    default:
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'The application environment is not set correctly.';
        exit(1);
}

/*
 * ---------------------------------------------------------------
 * SYSTEM FOLDER NAME
 * ---------------------------------------------------------------
 */
$system_path = 'system';

/*
 * ---------------------------------------------------------------
 * APPLICATION FOLDER NAME
 * ---------------------------------------------------------------
 */
$application_folder = 'application';

/*
 * ---------------------------------------------------------------
 * VIEW FOLDER NAME
 * ---------------------------------------------------------------
 */
$view_folder = '';


/* ---------------------------------------------------------------
 * CODEIGNITER CORE
 * ---------------------------------------------------------------
 */
if (defined('STDIN'))
{
    chdir(dirname(__FILE__));
}

if (($_temp = realpath($system_path)) !== FALSE)
{
    $system_path = $_temp.DIRECTORY_SEPARATOR;
}
else
{
    if (strpos($system_path, DIRECTORY_SEPARATOR) === FALSE && strpos($system_path, '/') === FALSE)
    {
        $system_path = FCPATH.$system_path;
    }
    if (substr($system_path, -1) !== DIRECTORY_SEPARATOR)
    {
        $system_path .= DIRECTORY_SEPARATOR;
    }
}

if ( ! is_dir($system_path))
{
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your system folder path does not appear to be set correctly. Please open the following file and correct this: '.pathinfo(__FILE__, PATHINFO_BASENAME);
    exit(3);
}

define('SELF',        pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH',      __DIR__.DIRECTORY_SEPARATOR);
define('SYSPATH',     $system_path);

if (is_dir($application_folder))
{
    if (strpos($application_folder, DIRECTORY_SEPARATOR) === FALSE && strpos($application_folder, '/') === FALSE)
    {
        $application_folder = FCPATH.$application_folder.DIRECTORY_SEPARATOR;
    }
}
elseif (is_dir(BASEPATH.$application_folder.DIRECTORY_SEPARATOR))
{
    $application_folder = BASEPATH.$application_folder.DIRECTORY_SEPARATOR;
}
else
{
    header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
    echo 'Your application folder path does not appear to be set correctly. Please open the following file and correct this: '.SELF;
    exit(3);
}

define('APPPATH', $application_folder);

if ( ! empty($view_folder))
{
    if ( ! strstr($view_folder, '/'))
    {
        $view_folder = rtrim($view_folder, '/\\').DIRECTORY_SEPARATOR;
    }
    if (is_dir($view_folder))
    {
        define('VIEWPATH', $view_folder);
    }
    elseif (is_dir(APPPATH.$view_folder.DIRECTORY_SEPARATOR))
    {
        define('VIEWPATH', APPPATH.$view_folder.DIRECTORY_SEPARATOR);
    }
    elseif (is_dir(APPPATH.'views'.DIRECTORY_SEPARATOR))
    {
        define('VIEWPATH', APPPATH.'views'.DIRECTORY_SEPARATOR);
    }
    else
    {
        header('HTTP/1.1 503 Service Unavailable.', TRUE, 503);
        echo 'Your view folder path does not appear to be set correctly. Please open the following file and correct this: '.SELF;
        exit(3);
    }
}
else
{
    define('VIEWPATH', APPPATH.'views'.DIRECTORY_SEPARATOR);
}

require_once SYSPATH.'core/CodeIgniter.php';
