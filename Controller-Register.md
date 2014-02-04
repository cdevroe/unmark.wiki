<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Register</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/register.php</td>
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

This controller handles the registration requests.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects you away from this route if the request is not internal.
* Redirects you away if you are logged in

______

### `index` - Public
Renders the main registration view.

______

### `user` - Public
Processes the user registration.


#### Query Parameters
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Options</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>email</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The email address of the user.</td>
    </tr>
    <tr>
        <td>password</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The password for the user.</td>
    </tr>
</table>

#### Example Request
```
URL: /register/user
Query Parameters: email={EMAIL}&password={PASSWORD}
```

All parameters should **ALWAYS** be urlencoded. If this request is an XMLHttpRequest call it will return either the `user` key with the user information or an `errors` key with the error(s). If a web view it will set flash messages accordingly and redirect to where it needs to go.