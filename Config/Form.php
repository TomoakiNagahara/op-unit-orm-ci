<?php
/**	op-unit-orm-ci:/Config/Form.php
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
$columns  = [];
$record   = [];
$config   = [];
$args    = [$database, $table, $columns, $record, $config];
$result  = [
	'name' => '759cfd4bd33a34d877172caea90c88bf',
];
$ci->Set($method, $result, $args, message:$message);
