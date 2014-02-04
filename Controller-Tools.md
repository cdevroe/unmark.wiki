<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Tools</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/tools.php</td>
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


This controller handles anonymous internal admin XMLHttpRequest actions called by frontend app for not logged in users.


## Methods

### `__construct` - Public

Called automatically which in turn calls the parent constructor. It also does the following:

* Checks if request is XMLHttpRequest, redirect out if not

______

### `forgotPassword` - Public

Generate password recovery token and send it via email.

##### Passed Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>email</td>
        <td>email</td>
        <td>null</td>
        <td>Yes</td>
        <td>Email address for each we want token to be generated and recovery link to be generated.</td>
    </tr>
</table>

```
URL: /tools/forgotPassword
```


______

### `verifyToken` - Public

Verify if given password recovery token is valid

##### Passed Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>token</td>
        <td>string</td>
        <td>null</td>
        <td>Yes</td>
        <td>Password recovery token.</td>
    </tr>
</table>

```
URL: /tools/verifyToken
```

______

### `resetPassword` - Public

Reset users password given the token, invalidate token and send notification about password changed

##### Passed Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>token</td>
        <td>string</td>
        <td>null</td>
        <td>Yes</td>
        <td>Password recovery token.</td>
    </tr>
    <tr>
        <td>password</td>
        <td>password</td>
        <td>null</td>
        <td>Yes</td>
        <td>New password to set for user.</td>
    </tr>
</table>

```
URL: /tools/resetPassword
```