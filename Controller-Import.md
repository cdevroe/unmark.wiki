<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Import</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/import.php</td>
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
        <td>Logged in only</td>
    </tr>
    <tr>
        <td>API</td>
        <td>No</td>
    </tr>
    <tr>
        <td>Web View</td>
        <td>No</td>
    </tr>
</table>


This controller handles importing of JSON encoded data from other Nilai system.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user if no user id is found
* Sets default success to false

______

### `index` - Public
Checks if file was uploaded, and imports it if found.