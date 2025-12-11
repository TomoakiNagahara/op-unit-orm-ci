<?php
/**	op-unit-orm-ci:/Record/Error.php
 *
 * @created    2025-12-11
 * @license    Apache-2.0
 * @package    op-unit-orm
 * @subpackage ci
 * @copyright  (C) 2025 Tomoaki Nagahara
 */

/**	Declare strict type
 *
 */
declare(strict_types=1);

/**	Namespace
 *
 */
namespace OP;

//	...
$method = basename(__FILE__);
$method = explode('.', $method)[0];

/* @var $ci \OP\UNIT\CI\CI_Config */

//	...
$message  = 'Get Form error';
$args     = [];
$result   = 'Session error: token';
$ci->Set($method, $result, $args, message:$message);

//	...
$message  = 'Set error';
$args     = ['set error'];
$result   =  null;
$ci->Set($method, $result, $args, message:$message);

//	...
$message  = 'Get error';
$args     = [];
$result   = 'set error';
$ci->Set($method, $result, $args, message:$message);
