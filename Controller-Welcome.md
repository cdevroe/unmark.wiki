<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Welcome</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/welcome.php</td>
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
        <td>No</td>
    </tr>
</table>


This controller handle requests for the welcome page. This will more than likely change.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user if the request is not internal

______

### `index` - Public
If logged in, redirects user to `/marks` else renders the home view.