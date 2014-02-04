<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Tags_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>tags</td>
        <td>/application/models/tags_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('tags_model', 'tags');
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
        <td>name ASC</td>
        <td>The default sort direction for reads.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______


### `create` - Public
Used to create new records in the tags table.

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
        <td>$options['name']</td>
        <td>string</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The tag name.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('tags_model', 'tags');
$tag = $this->tags->create(array('name' => $name));

// If tag was created
if (isset($tag->tag_id)) {
    // Good to go
}

// Some sort of validation error
elseif (isset($tag['errors']) {
    // Validation errors were found
}

// Some sort of database write error, check logs
else {
    // will return false
}
```
______
