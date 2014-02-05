<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Tokens_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>tokens</td>
        <td>/application/models/tokens_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('tokens_model', 'tokens');
```

## Constants
<table>
    <tr>
        <th>Constant</th>
        <th>Value</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>DEFAULT_TOKEN_VALID_TIME_SECONDS</td>
        <td>86400</td>
        <td>Default token validity time in seconds</td>
    </tr>
    <tr>
        <td>TYPE_FORGOT_PASSWORD</td>
        <td>FORGOT_PASSWORD</td>
        <td>Constant defining token type for recovering forgot passwords</td>
    </tr>

</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______

### `create` - Public
Used to create new records in the tokens table. Currently there is one type of tokens : `FORGOT_PASSWORD` used to recover forgotten password by user.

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
        <td>An associative array that contains the column names and the values for the record to be created. Array keys are the column names for each value.</td>
    </tr>
</table>

#### Example
```php
$this->load->model('tokens_model', 'token');
$createdToken = $this->token->create(array(
                    'token_type' => Tokens_model::TYPE_FORGOT_PASSWORD,
                    'user_id' => $user->user_id
                )
);
// If token was created
if (isset($createdToken->token_id)) {
    // Good to go
}
```

______

### `isValid` - Public
Checks if given tokenValue exists and is still valid for use. Behaviour depends on argument passed:
 - if it is string (tokenValue), then it runs check directly on database using queries,
 - if argument is array, it assumes object was already retrieved from database and checks it's properties for validity (active flag and valid_until field)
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
        <td>$tokenValue</td>
        <td>string|object</td>
        <td></td>
        <td>Yes</td>
        <td>Token value as a string or retrieved from database token object.</td>
    </tr>
</table>

#### Example
```php
$this->load->model('tokens_model', 'token');
if ($this->token->isValid('abcdefghijkl')) {
    $this->data['token_valid'] = true;
}
```

______

### `useToken` - Public
Mark selected token as used in the database.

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
        <td>$tokenValue</td>
        <td>string</td>
        <td></td>
        <td>Yes</td>
        <td>Token value as a string.</td>
    </tr>
</table>

#### Example
```php
$this->load->model('tokens_model', 'token');
$token = 'ABCDEFGH';
if (! $this->token->useToken($token)) {
    log_message('DEBUG', 'Failed to mark token ' . $token . ' as used in DB');
}```