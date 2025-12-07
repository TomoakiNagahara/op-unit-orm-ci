<?php
/**	op-unit-orm-ci:/ORM/_Record.php
 *
 * @created    2025-12-07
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
$message  = 'Minimum';
$args     = [' testcase.t_testcase.ai = 1 ',false];
$result   = 'Notice: No PDO with this label name has been set: default';
$ci->Set($method, $result, $args, message:$message);
