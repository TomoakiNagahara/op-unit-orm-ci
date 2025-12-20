<?php
/**	op-unit-orm-ci:/Record/isValid.php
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
$args     = [];
$result   = 'Notice: This form is 2014. Multi config functionality has been removed. Ex: OP()->Unit()->Instantiate(\'Form\')';
$ci->Set($method, $result, $args, message:$message);
