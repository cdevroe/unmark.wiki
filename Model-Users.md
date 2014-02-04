<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Users_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>labels</td>
        <td>/application/models/users_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('users_model', 'users');
```

## Properties
<table>
    <tr>
        <th>Property</th>
        <th>Visibility</th>
        <th>Default Value</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$sort</td>
        <td>Public</td>
        <td>user_id DESC</td>
        <td>The default sort direction for reads.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______


### `create` - Public
Used to create new records in the users table.

#### Arguments (Overall)
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$options</td>
        <td>array</td>
        <td>array()</td>
        <td>Yes</td>
        <td>An associative array that contains the column names and the values for the record to be created. Array keys are the column names for each value.</td>
    </tr>
    <tr>
        <td>$options['email']</td>
        <td>string</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The email address for the user.</td>
    </tr>
    <tr>
        <td>$options['password']</td>
        <td>string</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The password for the user. The method will encrypt it for you.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('users_model', 'users');
$user = $this->users->create(array('email' => $name, 'password' => $password));

// If label was created
if (isset($user->user_id)) {
    // Good to go
}

// Some sort of validation error
elseif (isset($user['errors']) {
    // Validation errors were found
}

// Some sort of database write error, check logs
else {
    // will return false
}
```
______
