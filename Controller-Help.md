<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Help</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/help.php</td>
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


This controller handles all the requests for cron jobs for the service.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user away if logged out

______

### `bookmarklet` - Public
Renders view for `/help/bookmarklet`.

______

### `faq` - Public
Renders view for `/help/faq`.

______

### `how` - Public
Renders view for `/help/how`.

______

### `index` - Public
Default route. Redirects to `/help/how`.
