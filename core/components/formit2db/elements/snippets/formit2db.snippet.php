<?php
/**
 * FormIt2db/db2FormIt
 *
 * Copyright 2013-2026 by Thomas Jakobi <office@treehillstudio.com>
 *
 * The snippets bases on the code in the following thread in MODX forum
 * http://forums.modx.com/thread/?thread=32560
 *
 * @package formit2db
 * @subpackage snippet
 *
 * @var modX $modx
 * @var array $scriptProperties
 * @var fiHooks $hook
 */
$prefix = $modx->getOption('prefix', $scriptProperties, $modx->getOption(xPDO::OPT_TABLE_PREFIX), true);
$packagename = $modx->getOption('packagename', $scriptProperties, '', true);
$classname = $modx->getOption('classname', $scriptProperties, '', true);
$tablename = $modx->getOption('tablename', $scriptProperties, '', true);
$where = $modx->fromJson($modx->getOption('where', $scriptProperties, '', true));
$paramname = $modx->getOption('paramname', $scriptProperties, '', true);
$fieldname = $modx->getOption('fieldname', $scriptProperties, $paramname, true);
$arrayFormat = $modx->getOption('arrayFormat', $scriptProperties, 'csv', true);
$arrayFields = $modx->fromJson($modx->getOption('arrayFields', $scriptProperties, '[]', true));
$removeFields = $modx->fromJson($modx->getOption('removeFields', $scriptProperties, '[]', true));
$allowFields = $modx->fromJson($modx->getOption('allowFields', $scriptProperties, '[]', true));
$autoPackage = (boolean)$modx->getOption('autoPackage', $scriptProperties, false);
$updateOnly = (boolean)$modx->getOption('updateOnly', $scriptProperties, false);

// Invalid JSON in allowFields would allow all fields: stop instead
if (!is_array($allowFields)) {
    $errorMsg = 'The allowFields property does not contain a valid JSON-encoded array';
    $hook->addError('error_message', $errorMsg);
    $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
    return false;
}

// Invalid JSON results in null: fall back to an empty array
$arrayFields = is_array($arrayFields) ? $arrayFields : [];
$removeFields = is_array($removeFields) ? $removeFields : [];

$packagepath = $modx->getOption($packagename . '.core_path', null, $modx->getOption('core_path') . 'components/' . $packagename . '/');
$modelpath = $packagepath . 'model/';

if ($autoPackage) {
    if (empty($tablename)) {
        $errorMsg = 'The tablename property is required if autoPackage is enabled';
        $hook->addError('error_message', $errorMsg);
        $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
        return false;
    }
    // MODX 3 uses the packagename as PHP namespace of the generated classes
    $isModx3 = class_exists('xPDO\\xPDO');
    if ($isModx3 && !preg_match('/^[A-Za-z_][A-Za-z0-9_]*(\\\\[A-Za-z_][A-Za-z0-9_]*)*$/', $packagename)) {
        $errorMsg = 'The packagename property has to be a valid PHP namespace if autoPackage is enabled in MODX 3';
        $hook->addError('error_message', $errorMsg);
        $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
        return false;
    }
    $schemapath = $modelpath . 'schema/';
    $schemafile = $schemapath . $packagename . '.mysql.schema.xml';
    $manager = $modx->getManager();
    /** @var xPDOGenerator_mysql|xPDOGenerator_sqlsrv|xPDOGenerator_sqlite $generator */
    $generator = $manager->getGenerator();
    $generatedClass = $generator->getClassName($tablename);
    if ($isModx3) {
        $classname = $packagename . '\\' . $generatedClass;
        $baseClass = 'xPDO\\Om\\xPDOObject';
        $mapfile = $modelpath . str_replace('\\', '/', $packagename) . '/mysql/' . $generatedClass . '.php';
    } else {
        $classname = $generatedClass;
        $baseClass = 'xPDOObject';
        $mapfile = $modelpath . strtr($packagename, '.', '/') . '/mysql/' . strtolower($generatedClass) . '.map.inc.php';
    }
    // The system setting is an octal string like '0775'
    $newFolderPermissions = $modx->getOption('new_folder_permissions', null, '0755');
    $newFolderPermissions = is_string($newFolderPermissions) ? octdec($newFolderPermissions) : $newFolderPermissions;
    if (!file_exists($schemafile)) {
        if (!is_dir($schemapath) && !mkdir($schemapath, $newFolderPermissions, true)) {
            $modx->log(xPDO::LOG_LEVEL_ERROR, 'Could not create the schema folder ' . $schemapath, '', 'FormIt2db Hook');
        }
        // Use this to create a schema from an existing database
        if (!$generator->writeSchema($schemafile, $packagename, $baseClass, $prefix, true)) {
            $modx->log(xPDO::LOG_LEVEL_ERROR, 'Could not generate XML schema', '', 'FormIt2db Hook');
        }
    }
    // Generate the model only if the map is missing or older than the schema (existing domain classes are never overwritten)
    if (file_exists($schemafile) && (!file_exists($mapfile) || filemtime($mapfile) < filemtime($schemafile))) {
        if ($isModx3) {
            $generator->parseSchema($schemafile, $modelpath, ['regenerate' => 1, 'update' => 1]);
        } else {
            $generator->parseSchema($schemafile, $modelpath);
        }
        $modx->log(xPDO::LOG_LEVEL_WARN, 'autoPackage parameter active: model generated', '', 'FormIt2db Hook');
    }
    $modx->addPackage($packagename, $modelpath, $prefix);
} else {
    $modx->addPackage($packagename, $modelpath, $prefix);
}

if ($fieldname) {
    $requestParams = $modx->request->getParameters(array($paramname), 'POST');
    if (isset($requestParams[$paramname]) && $requestParams[$paramname] !== '') {
        if (!is_scalar($requestParams[$paramname])) {
            // An array value would be handled as an IN list in the where clause
            $errorMsg = 'The POST param ' . $paramname . ' is not a scalar value';
            $hook->addError('error_message', $errorMsg);
            $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
            return false;
        }
        // Compare the column `fieldname` with the value of the POST param `paramname`
        $where = (is_array($where)) ? $where : [];
        $where[$fieldname] = $requestParams[$paramname];
    }
}

if (!empty($where) && is_array($where)) {
    $dataobject = $modx->getObject($classname, $where);
    if (empty($dataobject)) {
        if ($updateOnly) {
            $errorMsg = 'No object of type ' . $classname . ' found to update';
            $hook->addError('error_message', $errorMsg);
            $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
            return false;
        }
        $dataobject = $modx->newObject($classname);
    }
} else {
    if ($updateOnly) {
        $errorMsg = 'No where clause or paramname value to find an object of type ' . $classname . ' to update';
        $hook->addError('error_message', $errorMsg);
        $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
        return false;
    }
    $dataobject = $modx->newObject($classname);
}

if (!is_object($dataobject) || !($dataobject instanceof xPDOObject)) {
    $errorMsg = 'Failed to create object of type: ' . $classname;
    $hook->addError('error_message', $errorMsg);
    $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
    return false;
}

// The primary key of an existing row can't be changed by a form field
$protectedFields = [];
if (!$dataobject->isNew()) {
    $protectedFields = (array)$dataobject->getPK();
}

$formFields = $hook->getValues();
foreach ($formFields as $field => $value) {
    // Numeric field names are integer array keys
    $field = (string)$field;
    if (in_array($field, $protectedFields, true)) {
        continue;
    }
    if (!in_array($field, $removeFields, true)) {
        if (empty($allowFields) ||
            (is_array($allowFields)) && in_array($field, $allowFields, true)
        ) {
            if (in_array($field, $arrayFields, true)) {
                switch ($arrayFormat) {
                    case 'json':
                        $value = json_encode((array)$value);
                        break;
                    case 'csv' :
                    default :
                        $value = implode(',', (array)$value);
                        break;
                }
            }
            $dataobject->set($field, $value);
        }
    }
}

if (!$dataobject->save()) {
    $errorMsg = 'Failed to save object of type: ' . $classname;
    $hook->addError('error_message', $errorMsg);
    $modx->log(xPDO::LOG_LEVEL_ERROR, $errorMsg, '', 'FormIt2db Hook');
    return false;
}
return true;
