<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Json</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/json.php</td>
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
        <td>Yes</td>
    </tr>
    <tr>
        <td>API</td>
        <td>Yes</td>
    </tr>
    <tr>
        <td>Web View</td>
        <td>Yes</td>
    </tr>
</table>

Used only to show errors in JSON format.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor.

______

### `authError` - Public
Returns a 403 error.

______

### `chromePing` - Public
Used to ping from the Chrome Extension to see if the user is logged in. If looks for if the user is logged in and if the `X_CHROME_EXTENSION` header was sent.

______

### `index` - Public
A catch all that returns a 404 error.
