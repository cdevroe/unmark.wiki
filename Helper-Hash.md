<table>
    <tr>
        <th>Name</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Hash Helper</td>
        <td>/application/helpers/hash_helper.php</td>
    </tr>
</table>

These encryption methods will do the base64 encoding and decoding for you. It is wise to use the base64 version of the encrypted string for database storage as there are no conflicting DB characters present and it can be decoded back to the raw hash easily.


## Load the helper
```
$this->load->helper('hash_helper');
```

## Methods

### `generateCSRF`
Creates and returns a random 50 character string to be used for CSRF authentication.

#### Example
```
$csrf_token = generateCSRF();
```
______

### `generateHash`
Create a secure hash of a string. It cycles thru different encryption types from best to worst and returns a one-way encrypted string.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to create a hash for</td>
    </tr>
</table>

#### Example
```
$password = generateHash('Your String');
```
______

### `generatePassword`
Creates a 12 character password that has at least one capital letter, one lowercase letter and one numeric.

#### Example
```
$password = generatePassword();
```
______

### `generateToken`
Creates a random token at the length specified.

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
        <td>$len</td>
        <td>integer</td>
        <td>20</td>
        <td>Yes</td>
        <td>The length of the token</td>
    </tr>
</table>

#### Example
```
$token = generateToken();
```
______

### `isStrong`
Evaluates each letter of the string. It looks for at least one capital letter, one lower case and one numeric to return true.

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
        <td>$str</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to evaluate.</td>
    </tr>
</table>

#### Example
```
if (isStong($str) === true) {
    // Good for you
}
```
______

### `verifyHash`
Compares a base64 encoded hash against a plain text string to see if they match. This function will base64 decode the encoded string for you and use it as a salt for comparisons.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to evaluate against</td>
    </tr>
    <tr>
        <td>$hash</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The base64 encoded, crypt string to use for the sale</td>
    </tr>
</table>

#### Example
```
if (verifyHash('Your String', $encrypted_password)) {
    //Hey it works!
}
```