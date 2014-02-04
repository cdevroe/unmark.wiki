<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Marks_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>labels</td>
        <td>/application/models/marks_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('marks_model', 'marks');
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
        <td>created_on DESC</td>
        <td>The default sort direction for reads.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______


### `create` - Public
Used to create new records in the marks table.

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
    <tr>
        <td>$options['title']</td>
        <td>string</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The title for the mark.</td>
    </tr>
    <tr>
        <td>$options['url']</td>
        <td>string</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The full url for the mark.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('marks_model', 'marks');
$mark = $this->marks->create(array('title' => $title, 'url' => $url));

// If mark was created
if (isset($mark->mark_id)) {
    // Good to go
}

// Some sort of validation error
elseif (isset($mark['errors']) {
    // Validation errors were found
}

// Some sort of database write error, check logs
else {
    // will return false
}
```
______
