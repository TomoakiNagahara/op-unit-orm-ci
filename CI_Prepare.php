<?php
/**	op-unit-orm-ci:/CI_Prepare.php
 *
 * @created    2025-12-08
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
$label = 'ORM';

//	...
$config = [
	'driver' => 'sqlite',
	'path'   => __DIR__.'/ORM.sqlite3',
];

//	...
if(!OP()->Unit()->Database()->Connect($config, $label) ){
	OP()->Error("Database connection error: {$config['path']}");
}

//	...
return false;
