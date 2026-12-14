## How it works

The FormIt hooks[^1] uses the following properties:

### Hook Properties for FormIt2db

| Property     | Description                                                                                                                                      | Default        |
|--------------|--------------------------------------------------------------------------------------------------------------------------------------------------|----------------|
| allowFields  | JSON-encoded array of form fields that are allowed to be saved in the xPDO object i.e. `["field_1", "field_2"]`. Defaults to all fields allowed. | `[]`           |
| arrayFields  | JSON-encoded array of form fields that contains array data i.e. `["field_1", "field_2"]`                                                         | `[]`           |
| arrayFormat  | Format (`csv` or `json`) to transform form fields that contains array data (i.e. checkboxes) into.                                               | csv            |
| autoPackage  | Use the autocreated xPDO Package[^2].                                                                                                        | 0 (No)         |
| classname    | Class name of the xPDO object.                                                                                                                   | -              |
| fieldname    | xPDO fieldname (column) that is compared with the value of the POST param `paramname` – to update a row instead of creating a new one.           | 'paramname'    |
| packagename  | Package name of the xPDO package.                                                                                                                | -              |
| paramname    | Requested POST param – to update a row instead of creating a new one.                                                                            | -              |
| prefix       | Table prefix of the xPDO package.                                                                                                                | MODX DB prefix |
| removeFields | JSON-encoded array of form fields not saved in the xPDO object i.e. `["field_1", "field_2"]`. Defaults to no fields removed.                     | `[]`           |
| tablename    | Table name of the MySQL table (only used if autoPackage is enabled).                                                                             | -              |
| updateOnly   | Only update an existing row: stop with an error instead of creating a new row, if no row matches the where clause or the `paramname` value (or there is none).      | 0 (No)         |
| where        | JSON-encoded xPDO where clause – to update a row instead of creating a new one.                                                                  | -              |

### Hook Properties for db2FormIt

| Property         | Description                                                                                                             | Default        |
|------------------|-------------------------------------------------------------------------------------------------------------------------|----------------|
| arrayFields      | JSON-encoded array of database fields that are transformed into arrays i.e. `["field_1", "field_2"]`.                   | `[]`           |
| arrayFormat      | Format (`csv` or `json`) to transform database fields that contains array data (i.e. checkboxes) into.                  | csv            |
| autoPackage      | Autocreate the xPDO Package with packagename and tablename[^2].                                                         | 0 (No)         |
| classname        | Class name of the xPDO object.                                                                                          | -              |
| fieldname        | xPDO fieldname (column) that is compared with the value of the REQUEST param `paramname` – to retrieve an existing row. | 'paramname'    |
| ignoreFields     | JSON-encoded array of database fields that are not retrieved into FormIt i.e. `["field_1", "field_2"]`.                 | `[]`           |
| notFoundRedirect | ID of the MODX resource the user is redirected to, if the requested row is not found.                                   | -              |
| packagename      | Package name of the xPDO package.                                                                                       | -              |
| paramname        | Requested REQUEST param – to retrieve an existing row.                                                                  | -              |
| prefix           | Table prefix of the xPDO package.                                                                                       | MODX DB prefix |
| tablename        | Table name of the MySQL table (only used if autoPackage is enabled).                                                    | -              |
| where            | JSON-encoded xPDO where clause – to retrieve an existing row.                                                           | -              |

## Security

FormIt2db/db2FormIt allows you to modify every database record in the MODX
database, when you add the right packagename and classname properties. So
please take care of the following points:

* The value of the `paramname` POST param decides which row is overwritten.
  Everybody who can submit the form can send any value. Restrict the rows that
  could be updated with the `where` property (i.e. `{"owner":5}`) and check the
  ownership in your own hook before FormIt2db, if needed.
* If `allowFields` is empty, every submitted form field is saved (except the
  primary key of an existing row, which is never changed). Always set
  `allowFields` to the fields of your form (or at least add the critical fields
  to `removeFields`), so no unwanted field can be changed.
* Set `updateOnly` to `1` in forms that only update rows. Otherwise a form
  creates a new row, if the posted value of `paramname` matches no row.
* Invalid JSON in `allowFields` stops FormIt2db with an error (nothing is
  saved), so a typo can't allow all fields.
* Don't show unwanted database fields in the FormIt form. Remove these fields
  with the `ignoreFields` property of db2FormIt.

## Examples

### FormIt call

The following FormIt call loads the record of the xPDO class `MyPackageClass`
where the value in the `id` field is equal to the REQUEST parameter `item` and
where the field value `updated` is equal to `0`. The fields `field_1`,
`field_2`, `field_5` and `field_6` are allowed to be saved into the database
record. The fields `field_1` and `field_2` are not loaded into FormIt values.
The fields `field_3` and `field_4` are not saved into the database record.

```html
[[!FormIt?
&preHooks=`...,db2FormIt,...` 
&hooks=`...,FormIt2db,...`
&packagename=`mypackage` 
&classname=`MyPackageClass` 
&fieldname=`id`
&paramname=`item` 
&where=`{"updated:=":0}`
&allowFields=`["field_1", "field_2", "field_5", "field_6"]`
&removeFields=`["field_3", "field_4"]`
&ignoreFields=`["field_1", "field_2"]`
]]
```

### Form code

```html
<form action="[[~[[*id]]]]" method="post">
    <input type="hidden" name="item" value="[[!+fi.id]]"/>
    ...
</form>
```

[^1]: The snippets base on the code in the following
[thread](https://forums.modx.com/thread/32560/formit2db-with-autocreate-schema-classes)
in the MODX forum.

[^2]: If the xPDO package is autocreated, the classname in the package is
generated by MODX and could be different to a classname set by parameter. If you
disable the autoPackage parameter later, please look which classname was
generated and change the parameter to that value.

    In MODX 3 the packagename is used as PHP namespace of the generated classes
    and the classname is `<packagename>\<Classname>`. So the packagename has to
    be a valid PHP namespace (letters, digits and underscores).
