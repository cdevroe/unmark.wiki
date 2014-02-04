<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Logout</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/logout.php</td>
    </tr>
</table>

This controller handles the logout requests.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It will also redirect you away from this route if you are **NOT** logged in.

______

### `index` - Public
Logs the user out. Destroys current session and removes any cookies set.
