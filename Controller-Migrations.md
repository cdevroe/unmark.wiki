<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Migrations</td>
        <td><a href="https://github.com/plainmade/nilai/wiki/Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/tools.php</td>
    </tr>
</table>


This controller allows to run migrations both up and down from CLI without admin permissions.


## Methods

### `__construct` - Public

Called automatically which in turn calls the parent constructor. It also does the following:

* Checks if request is command-line, redirect out if not

______

### `latest` - Public

Update DB to most current version configured in migrations.php config file.

#### Example
```shell
$ php index.php migrations latest
```

______

### `version` - Public

Update DB to specified version

##### Passed Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>version</td>
        <td>numeric</td>
        <td>null</td>
        <td>Yes</td>
        <td>Migrations version to update to.</td>
    </tr>
</table>

#### Example
```shell
$ php index.php migrations version 9
```
