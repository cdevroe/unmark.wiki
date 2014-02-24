<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Export</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/export.php</td>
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
        <td>Logged in only</td>
    </tr>
</table>


This controller handles exporting of current user's data into JSON encoded file that can be further used to move data to another Nilai install or as user's backup.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user if no user id is found
* Sets default success to false

______

### `index` - Public
Saves all user marks with tags/labels and additional information into JSON encoded file returned as attachment.