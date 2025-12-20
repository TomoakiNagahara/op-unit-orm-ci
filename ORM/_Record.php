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
$args     = [' t_testcase.ai = 1 ', false];
$result   = 'OP\UNIT\ORM\Record';
$prepare  = function(){
	D(__FILE__);
	OP()->Unit()->ORM()->Label('ORM');
};
$ci->Set($method, $result, $args, message:$message, prepare:$prepare);
