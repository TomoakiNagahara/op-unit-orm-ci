<?php
/**	op-unit-orm-ci:/Config/GetFormName.php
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
$database = 'testcase';
$table    = 't_testcase';
$pval     = '1';
$args     = [$database, $table, $pval];
$result   = '7e0e9a6e6551ddf03cfb66c3ccaa6f18';
$ci->Set($method, $result, $args, message:$message);
