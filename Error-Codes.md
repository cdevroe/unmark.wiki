We return errors in two different methods. For the main application (marks, labels, tags, etc) we return an `errors` array with a list of error numbers and messages. Below are a list of errors for both the main application and supplementary actions.

## Main Application
<table>
    <tr>
        <th>Number</th>
        <th>Message</th>
        <td>Notes</th>
    </tr>
    <tr>
        <td>10</td>
        <td>Mark could not be archived.</td>
        <td>Mark errors have reserved error numbers from 10 to 19.</td>
    </tr>
    <tr>
        <td>11</td>
        <td>No Marks Found.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>12</td>
        <td>Mark could not be updated.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>13</td>
        <td>Mark with this id could not be found for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>14</td>
        <td>Mark could not be restored.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>15</td>
        <td>Could not add mark.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>20</td>
        <td>No `label_id` was found.</td>
        <td>Label errors have reserved error numbers from 20 to 29.</td>
    </tr>
    <tr>
        <td>21</td>
        <td>No label found using this label_id for your account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>22</td>
        <td>No labels found for your account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>23</td>
        <td>This type of label could not be found.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>24</td>
        <td>Label already exists for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>25</td>
        <td>No options found to update for this label.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>26</td>
        <td>Label could not be created.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>27</td>
        <td>You do not have access to create a system level label.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>28</td>
        <td>Label already exists for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>29</td>
        <td>Label could not be updated.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>30</td>
        <td>No tags found.</td>
        <td>Tag errors have reserved error numbers from 30 to 39.</td>
    </tr>
    <tr>
        <td>31</td>
        <td>No tag provided.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>32</td>
        <td>Tag could not be added.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>100</td>
        <td>Security token is invalid.</td>
        <td>System errors have reserved error numbers from 100 to 199.</td>
    </tr>
    <tr>
        <td>101</td>
        <td>Internal Error</td>
        <td>-</td>
    </tr>
    <tr>
        <td>102</td>
        <td>Validation Errors</td>
        <td>If you get this error the message will be an array of errors. We return multiple validation errors if found.</td>
    </tr>
</table>

### How to set an error in the application
It's easy to set an error. Simply reference this list, if the error doesn't fit add a new one to the [App Configuration File](). After that you can call the formatError helper and send the correct error number. It will return an array with the key being the error number and value being the error message.

#### Example
```php
$this->data['errors'] = formatErrors(100);

// $this->data['errors'] would be an array that looks like this
array(
    100 => 'Security token is invalid.'
);
```

Doing this will allow you to keep your error messages in one place and fix them once.


## Supplementary actions
For actions like simple ajax requests to update a password, email address or reset a password we use a simplified error report. When you get your JSON response there will always be a `success` key. It will be a `boolean` set to `true` or `false`. If false the action failed, if true you are good-to-go. If `false` there will also always be a `message` key returned and the value will be the error message.

On `success` equals `true` if data is to be returned it will be provided in the form needed. Most times when `success` is equal to `true`, it will be the only only key/value returned.

### Error Sample
```javascript
{
    'success': false,
    'message': 'The reason your request failed.'
}
```

### Success Sample - Simplified
```javascript
{
    'success': true
}
```

### Success Sample - With Data Returned for getting a token
```javascript
{
    'success': true,
    'token': 'q234asdfq345asdfaw45fdsEDET'
}
```