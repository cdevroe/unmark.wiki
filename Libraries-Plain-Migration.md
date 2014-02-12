<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Plain_Migration</td>
        <td>CI_Migration</td>
        <td>/application/libraries/Plain_Migration.php</td>
    </tr>
</table>


This library extends the default Codeigniter Migration. It allows us to customize a few methods to make better use of migrations.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor.

______


### `version` - Public
Migrate to specified version. Overwrites the default Migrations library behaviour, so we can create database backup before migrating.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$target_version</td>
        <td>int</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Target schema version</td>
    </tr>
</table>

______


### `_make_backup` - Protected
Create database backup and save it to file.

______

### `_createBackupFile` - Private
Create database backup file in backup folder.

______

### `_delete_backup` - Protected
Remove database backup file

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$backupFile</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Path to a database backup file.</td>
    </tr>
</table>
______

### `checkForColumns` - Protected
Checks to make sure all the columns sent exist in the table sent. If not it logs an error, shows a 500 error and stops the migration. Easy way to check if all the columns per table exist before you run the migration.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$columns</td>
        <td>Mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>A string or array of columns to check for in the table.</td>
    </tr>
    <tr>
        <td>$table</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The table name to check for the columns in.</td>
    </tr>
</table>


#### Example
```php
// check a single column
parent::checkForColumns('column', 'table_name');

// check multiple columns
parent::checkForColumns(array('column', 'column1'), 'table_name');
```
______

### `checkForTables` - Protected
Checks to make sure all the tables sent exist. If not it logs an error, shows a 500 error and stops the migration. Easy way to check for the tables to be used in the current migration for you run the migration.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$tables</td>
        <td>Mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>A string or array of table to check if exist.</td>
    </tr>
</table>


#### Example
```php
// check a single table
parent::checkForTables('table_name');

// check multiple columns
parent::checkForTables(array('table_name', 'table_name_1'));
```
______


### `getColumns` - Private
Gets the columns from a table. Codeigniter already does this but it caches them. When running multiple migrations in a row, the Codeigniter calls will fail.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$table</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The table name to extract the columns from.</td>
    </tr>
</table>


#### Example
```php
// Get all the columns from a table
$columns = self::getColumns('table_name');
```
______

### `tableExists` - Private
Returns true or false if a table exists. Codeigniter already does this but it caches the tables. When running multiple migrations in a row, the Codeigniter calls will fail.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$table</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The table name to check for.</td>
    </tr>
</table>


#### Example
```php
// Check for table
if (self::tableExists('table')) {
    // Run shiz
}
```