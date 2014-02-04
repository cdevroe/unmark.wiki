<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Login</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/login.php</td>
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
        <td>Internal Only</td>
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


This controller handles the login view as well as processing the login requests.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It will also redirect you away from this route if you are already logged in.

______

### `index` - Public
Renders the view for the login page.

______

### `process` - Public
Processes the login attempt.