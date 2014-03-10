We return errors in two different methods. For the main application (marks, labels, tags, etc) we return an `errors` array with a list of error numbers and messages. Below are a list of errors for both the main application and supplementary actions.

## Main Application
<table>
    <tr>
        <th>Number</th>
        <th>Message</th>
        <td>Notes</th>
    </tr>
    <tr>
        <td>1</td>
        <td>Mark could not be archived.</td>
        <td>Mark errors have reserved error numbers from 1 to 29.</td>
    </tr>
    <tr>
        <td>2</td>
        <td>No Marks Found.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>3</td>
        <td>Mark could not be updated.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>4</td>
        <td>Mark with this id could not be found for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>5</td>
        <td>Mark could not be restored.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>6</td>
        <td>Could not add mark.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>7</td>
        <td>Could not delete mark.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>8</td>
        <td>This mark does't have a valid URL.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>9</td>
        <td>This mark does't have a valid title.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>30</td>
        <td>No `label_id` was found.</td>
        <td>Label errors have reserved error numbers from 30 to 59.</td>
    </tr>
    <tr>
        <td>31</td>
        <td>No label found using this label_id for your account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>32</td>
        <td>No labels found for your account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>33</td>
        <td>This type of label could not be found.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>34</td>
        <td>Label already exists for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>35</td>
        <td>No options found to update for this label.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>36</td>
        <td>Label could not be created.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>37</td>
        <td>You do not have access to create a system level label.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>38</td>
        <td>Label already exists for this account.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>39</td>
        <td>Label could not be updated.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>60</td>
        <td>No tags found.</td>
        <td>Tag errors have reserved error numbers from 60 to 89.</td>
    </tr>
    <tr>
        <td>61</td>
        <td>No tag provided.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>62</td>
        <td>Tag could not be added.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>90</td>
        <td>Account with given email does not exist.</td>
        <td>Password recovery errors have reserved error numbers from 90 to 99.</td>
    </tr>
    <tr>
        <td>91</td>
        <td>Invalid password recovery token.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>403</td>
        <td>Forbidden</td>
        <td>System errors range from 400 to 699. The 400 to 599 range are only used when they make sense and tie directly into the HTTP/1.1 status codes to avoid confusion. If a 4xx or 5xx error code is used, the header status code will also set accordingly.</td>
    </tr>
    <tr>
        <td>404</td>
        <td>Not Found</td>
        <td>Since some views are restricted to response types you make get a 404 error in the API or XMLHttpRequest if the route is for web view only.</td>
    </tr>
    <tr>
        <td>500</td>
        <td>Internal Error</td>
        <td>-</td>
    </tr>
    <tr>
        <td>600</td>
        <td>Security token is invalid.</td>
        <td>-</td>
    </tr>
    <tr>
        <td>601</td>
        <td>Validation Errors</td>
        <td>If you get this error the message will be an array of errors. We return multiple validation errors if found.</td>
    </tr>
</table>

### How to set an error in the application
It's easy to set an error. Simply reference this list, if the error doesn't fit add a new one to the [App Configuration File](). After that you can call the formatError helper and send the correct error number. It will return an array with the key being the error number and value being the error message.

#### Example
```php
$this->data['errors'] = formatErrors(600);

// $this->data['errors'] would be an array that looks like this
array(
    600 => 'Security token is invalid.'
);
```

Doing this will allow you to keep your error messages in one place and fix them once.


## Supplementary actions
For actions like simple XMLHttpRequest requests to update a password, email address or reset a password we use a simplified error report. When you get your JSON response there will always be a `success` key. It will be a `boolean` set to `true` or `false`. If false the action failed, if true you are good-to-go. If `false` there will also always be a `message` key returned and the value will be the error message.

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