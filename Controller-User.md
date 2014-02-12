<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>User</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/user.php</td>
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


This controller handle requests for updating user information.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user if no user id is found
* Sets default success to false
* Loads user model

______

### `index` - Public
Returns and invalid request error. Not used.

______

### `updateEmail` - Public
Updates the user's email address.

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
        <td>The new email address.</td>
    </tr>
</table>

#### Example
```
URL: /user/update/email
Query Parameters: email=john@doe.org
```

______

### `updatePassword` - Public
Updates the user's password.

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
        <td>current_password</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The current password.</td>
    </tr>
    <tr>
        <td>password</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The new password.</td>
    </tr>
</table>

#### Example
```
URL: /user/update/password
Query Parameters: password=superSecret&current_password=notSecretEnough
```