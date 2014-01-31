<table>
    <tr>
        <th>Name</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Validation Helper</td>
        <td>/application/helpers/validation_helper.php</td>
    </tr>
</table>

These methods will be your sanity checking methods. You can easily pass an array of data in and figure out if they are valid or not. Errors will be returned for each item that does not pass the evaluation.


## Load the helper
```
$this->load->helper('validation_helper');
```

## Methods

### `isValid`
Return back if the value passed in is valid against the type.

#### Types
<table>
    <tr>
        <th>Name</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>bool</td>
        <td>Currently bool just checks if the variable is empty, if empty then return false, else return true</td>
    </tr>
    <tr>
        <td>date</td>
        <td>Checks for a date in the following format: 0000-00-00</td>
    </tr>
    <tr>
        <td>datetime</td>
        <td>Checks for a date/time in the following format: 0000-00-00 00:00:00</td>
    </tr>
    <tr>
        <td>domain</td>
        <td>Checks for a domain in the following format: /[A-Z0-9._-]+\.[A-Z]{2,}/i</td>
    </tr>
    <tr>
        <td>email</td>
        <td>regex to validate an email address</td>
    </tr>
    <tr>
        <td>md5</td>
        <td>Checks for a string with a length of 32.</td>
    </tr>
    <tr>
        <td>numeric</td>
        <td>checks if the variable is a positive number</td>
    </tr>
    <tr>
        <td>password</td>
        <td>regex to validate a password (min 6 characters, at least one uppercase letter and one number)</td>
    </tr>
    <tr>
        <td>slug</td>
        <td>Checks for a valid slug. Letter, numbers and dashes only.</td>
    </tr>
    <tr>
        <td>string</td>
        <td>Checks to make sure the value is a string.</td>
    </tr>
    <tr>
        <td>time</td>
        <td>Checks for a time in the following format: 00:00:00</td>
    </tr>
    <tr>
        <td>url</td>
        <td>Checks to see if a scheme and host exist.</td>
    </tr>
    <tr>
        <td>variable</td>
        <td>Checks for to make sure it is a valid PHP variable.</td>
    </tr>
</table>

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$val</td>
        <td>mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The value to evaluate</td>
    </tr>
    <tr>
        <td>$type</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The type to validate against</td>
    </tr>
</table>

#### Example
```php
if (is_valid($password, 'password')) {
    // Have fun
}
```

______

### `validate`
Allows you to pass three arrays to the method. Each one containing important information on what to evaluate, how to evaluate it and if it is required or not.

It is easiest to set your `$data_types` argument in the constructor of the model for the model you are building to keep it DRY.

This method is nice to evaluate a large portion of options at once. It calls `is_valid` from within the method to evaluate each item in the `$options` array submitted.

#### Arguments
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
        <td>An array of options to evaluate. The key should be the database column name and value the value being evaluated</td>
    </tr>
    <tr>
        <td>$data_types</td>
        <td>array</td>
        <td>array()</td>
        <td>Yes</td>
        <td>An array of data types to be used to evaluate the options. The key is the column name and the value applies to one of the data types in the `is_valid` method.</td>
    </tr>
        <td>$required</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>An array of column names that are required</td>
    </tr>
</table>

#### Example
```php
$required   = array('email','password');
$options    = array('email'=>'jeff@myemail.com','password'=>'Password123');
$data_types = array('email' => 'email', 'password' => 'password');

if (validate($options, $data_types, $required)) {
    //Yeah, you did it
}
```