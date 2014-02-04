<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>User_Marks_To_Tags_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>user_marks_to_tags</td>
        <td>/application/models/user_marks_to_tags_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('user_marks_to_tags_model', 'umtt');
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
        <td>user_marks_to_tag_id DESC</td>
        <td>The default sort direction for reads.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______


### `create` - Public
Used to create new records in the user marks to tags table.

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
        <td>$options['tag_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The tag id.</td>
    </tr>
    <tr>
        <td>$options['user_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The user id.</td>
    </tr>
    <tr>
        <td>$options['users_to_mark_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The user mark id.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('user_marks_to_tags_model', 'umtt');
$umtt = $this->umtt->create(array('tag_id' => 7, 'user_id' => $this->user_id, 'user_to_mark_id' => 144));

// If tag was created
if (isset($umtt->user_id)) {
    // Good to go
}

// Some sort of validation error
elseif (isset($umtt['errors']) {
    // Validation errors were found
}

// Some sort of database write error, check logs
else {
    // will return false
}
```
______


### `delete` - Public
One of the rare occurences of an actual delete.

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
        <td>$where</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The where clause for the delete query.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('user_marks_to_tags_model', 'umtt');
if ($this->umtt->delete("user_id = '" . $this->user_id . "'") === true) {
    // Shiz got deleted for that user
}
```
______

### `getMostRecent` - Public
Returns the most recently used tags for a user.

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
        <td>$user_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The user_id to get the list for.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>integer</td>
        <td>10</td>
        <td>No</td>
        <td>The total number of tags to retrieve.</td>
    </tr>
</table>


#### Example
```php
$this->load->model('user_marks_to_tags_model', 'umtt');
$recent = $this->umtt->getMostRecent($this->user_id);
```
______

### `getPopular` - Public
Returns the most popular tags for a user.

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
        <td>$user_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The user_id to get the list for.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>integer</td>
        <td>10</td>
        <td>No</td>
        <td>The total number of tags to retrieve.</td>
    </tr>
</table>


#### Example
```php
$this->load->model('user_marks_to_tags_model', 'umtt');
$popular = $this->umtt->getPopular($this->user_id);
```
______

### `getTagList` - Private
Used by `getMostRecent` and `getPopular` to retrieve the correct records.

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
        <td>$user_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The user_id to get the list for.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>integer</td>
        <td>10</td>
        <td>No</td>
        <td>The total number of tags to retrieve.</td>
    </tr>
    <tr>
        <td>$type</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Either popular or recent.</td>
    </tr>
</table>


#### Example
```php
return self::getTagList($user_id, $limit, 'popular');g
```
______