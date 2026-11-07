<?php
/**
 * ccenter module onUpdate processing: bring older tables to the current structure (mod_ccenter_Schema), then convert
 * the data of earlier versions to JSON (mod_ccenter_Migration). Both can run again without changing anything.
 */
require_once dirname(__FILE__) . '/class/autoload.php';

// $msgs is the report of the module manager (this file is included inside its function)
foreach (array_merge(mod_ccenter_Schema::run(), mod_ccenter_Migration::run()) as $line) {
    $msgs[] = $line;
}
