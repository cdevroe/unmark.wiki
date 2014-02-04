<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Singletons</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/singletons.php</td>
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


This controller handles all the static pages to render views.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor.

______

### `changelog` - Public
Renders the view for the changelog.

______

### `index` - Public
Simply redirects to the main page of the site.

______

### `terms` - Public
Renders the view for the terms of service.