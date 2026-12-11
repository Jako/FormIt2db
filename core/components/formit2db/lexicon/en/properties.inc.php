<?php
/**
 * Properties Lexicon Entries for FormIt2db
 *
 * @package formit2db
 * @subpackage lexicon
 */
$_lang['formit2db.db2formit.arrayFields'] = 'JSON-encoded array of database fields that are transformed into arrays i.e. ["field_1", "field_2"].';
$_lang['formit2db.db2formit.arrayFormat'] = 'Format (csv or json) to transform database fields that contains array data (i.e. checkboxes) into.';
$_lang['formit2db.db2formit.autoPackage'] = 'Autocreate the xPDO Package with packagename and tablename.';
$_lang['formit2db.db2formit.classname'] = 'Class name of the xPDO object.';
$_lang['formit2db.db2formit.fieldname'] = 'xPDO fieldname (column) that is compared with the value of the REQUEST param paramname – to retrieve an existing row.';
$_lang['formit2db.db2formit.ignoreFields'] = 'JSON-encoded array of database fields that are not retrieved into FormIt i.e. ["field_1", "field_2"].';
$_lang['formit2db.db2formit.notFoundRedirect'] = 'ID of the MODX resource the user is redirected to, if the requested row is not found.';
$_lang['formit2db.db2formit.packagename'] = 'Package name of the xPDO package.';
$_lang['formit2db.db2formit.paramname'] = 'Requested REQUEST param – to retrieve an existing row.';
$_lang['formit2db.db2formit.prefix'] = 'Table prefix of the xPDO package.';
$_lang['formit2db.db2formit.tablename'] = 'Table name of the MySQL table (only used if autoPackage is enabled).';
$_lang['formit2db.db2formit.where'] = 'JSON-encoded xPDO where clause – to retrieve an existing row.';
$_lang['formit2db.formit2db.allowFields'] = 'JSON-encoded array of form fields that are allowed to be saved in the xPDO object i.e. ["field_1", "field_2"]. Defaults to all fields allowed.';
$_lang['formit2db.formit2db.arrayFields'] = 'JSON-encoded array of form fields that contains array data i.e. ["field_1", "field_2"].';
$_lang['formit2db.formit2db.arrayFormat'] = 'Format (csv or json) to transform form fields that contains array data (i.e. checkboxes) into.';
$_lang['formit2db.formit2db.autoPackage'] = 'Use the autocreated xPDO Package.';
$_lang['formit2db.formit2db.classname'] = 'Class name of the xPDO object.';
$_lang['formit2db.formit2db.fieldname'] = 'xPDO fieldname (column) that is compared with the value of the POST param paramname – to update a row instead of creating a new one.';
$_lang['formit2db.formit2db.packagename'] = 'Package name of the xPDO package.';
$_lang['formit2db.formit2db.paramname'] = 'Requested POST param – to update a row instead of creating a new one.';
$_lang['formit2db.formit2db.prefix'] = 'Table prefix of the xPDO package.';
$_lang['formit2db.formit2db.removeFields'] = 'JSON-encoded array of form fields not saved in the xPDO object i.e. ["field_1", "field_2"]. Defaults to no fields removed.';
$_lang['formit2db.formit2db.tablename'] = 'Table name of the MySQL table (only used if autoPackage is enabled).';
$_lang['formit2db.formit2db.updateOnly'] = 'Only update an existing row: stop with an error instead of creating a new row, if no row matches the where clause or the paramname value (or there is none).';
$_lang['formit2db.formit2db.where'] = 'JSON-encoded xPDO where clause – to update a row instead of creating a new one.';
