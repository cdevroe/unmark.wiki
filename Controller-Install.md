<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Install</td>
        <td>CI_Controller</td>
        <td>/application/controllers/install.php</td>
    </tr>
</table>

#### Request Types
<table>
    <tr>
        <th>Type</th>
        <th>Accessible</th>
    </tr>
    <tr>
        <td>XMLHttpRequest</td>
        <td>No</td>
    </tr>
    <tr>
        <td>API</td>
        <td>No</td>
    </tr>
    <tr>
        <td>Web View</td>
        <td>Yes</td>
    </tr>
</table>


This controller handles the installation/upgrade of the software. After initial install it is recommended that you run upgrades using the [Migrations Controller](Controller-Migrations) via command line when possible.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor.

______

### `check_admin` - Private
Checks if the current user is an admin, if not redirects them out.

______

### `database_install` - Private
Used to check if a users table exists yet. If not it runs migrations.

______

### `index` - Public
Checks if application has been installed yet. If not it runs all the current migrations.

______

### `upgrade` - Public
Runs migrations if you are not up-to-date.