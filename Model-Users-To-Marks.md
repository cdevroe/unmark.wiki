<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Users_To_Marks_Model</td>
        <td><a href="Model-Plain">Plain_Model</a></td>
        <td>users_to_marks</td>
        <td>/application/models/users_to_marks_model.php</td>
    </tr>
</table>


## Loading the model

```php
$this->load->model('users_to_marks_model', 'user_marks');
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
Used to create new records in the `users_to_marks` table.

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
        <td>$options['mark_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The mark id.</td>
    </tr>
    <tr>
        <td>$options['user_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>Yes</td>
        <td>The user id.</td>
    </tr>
    <tr>
        <td>$options['label_id']</td>
        <td>integer</td>
        <td>N/A/td>
        <td>No</td>
        <td>The label id to apply.</td>
    </tr>
    <tr>
        <td>$options['notes']</td>
        <td>string</td>
        <td>N/A/td>
        <td>No</td>
        <td>Any notes to save.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('users_to_marks_model', 'user_marks');
$mark = $this->user_marks->create(array('mark_id' => 7, 'user_id' => $this->user_id));

// If tag was created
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


### `format` - Protected
Formats results from complex queries before it returns them.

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
        <td>$marks</td>
        <td>array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The complete array of objects returned from the query.</td>
    </tr>
</table>



#### Example
```php
return self::format($marks);
```
______

### `getTotal` - Protected
Returns totals for different mark states. (IE: archived, saved or marks)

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
        <td>$type</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>One of the following: archived, saved or marks. Archived returns the total archived marks, saved is total marks overall and marks it total active marks for the time period specified.</td>
    </tr>
    <tr>
        <td>$user_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The user id to get the stats for.</td>
    </tr>
    <tr>
        <td>$start</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The start date range for finding totals for.</td>
    </tr>
    <tr>
        <td>$finish</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The finish date range for finding totals for.</td>
    </tr>
</table>



#### Example
```php
$this->load->model('users_to_marks_model', 'user_marks');
$total_saved = $this->user_marks->getTotal('saved', $this->user_id, 'yesterday', 'today');

// will return total saved marks overall for yesterday
```
______

### `getTotalsSearch` - Public
Used to get the correct total count of marks for search queries.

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
        <td>$page</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>The current page of records to return. Used as an offset in the LIMIT statement.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>The max records to return.</td>
    </tr>
    <tr>
        <td>$data</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>The current $data array to add onto and return.</td>
    </tr>
    <tr>
        <td>$keyword</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The keyword used for searching.</td>
    </tr>
    <tr>
        <td>$user_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>An user id to use in the search.</td>
    </tr>
</table>

#### Example
```php
// Searching
$this->load->model('users_to_marks_model', 'user_marks');
$marks = $this->user_marks->readComplete($where, $this->limit, $page, array('search' => 'google', 'user_id' => $this->user_id));
$marks = $this->user_marks->getTotalsSearch($page, $this->limit, $marks, 'google', $this->uesr_id);
```

______


### `readComplete` - Public
Used to read all label data and return it in a nicely formatted structure. You can always use `$this->labels->read` to get the raw data from the table anytime you wish.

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
        <td>mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>If numeric the where clause will be filled in with the id submitted and the correct column, otherwise it will just use the where clause you submitted.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>The max records to return.</td>
    </tr>
    <tr>
        <td>$page</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>The current page of records to return. Used as an offset in the LIMIT statement.</td>
    </tr>
    <tr>
        <td>$start</td>
        <td>integer</td>
        <td>null</td>
        <td>No</td>
        <td>The start position to return records from.</td>
    </tr>
    <tr>
        <td>$options</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>An array of special options which if sent change the resulting query.</td>
    </tr>
    <tr>
        <td>$options['tag_id']</td>
        <td>integer</td>
        <td>N/A</td>
        <td>No</td>
        <td>If specified it will add an INNER JOIN for the specific tag id. Used for lookups by tag.</td>
    </tr>
    <tr>
        <td>$options['search']</td>
        <td>string</td>
        <td>N/A</td>
        <td>No</td>
        <td>The word or phrase to use for search. If not empty, you must also send the $options['user_id']</td>
    </tr>
    <tr>
        <td>$options['user_id']</td>
        <td>integer</td>
        <td>N/A</td>
        <td>If $options['search'] = true, Yes; else No.</td>
        <td>The user id to use for search.</td>
    </tr>
    <tr>
        <td>$options['url_key']</td>
        <td>string</td>
        <td>N/A</td>
        <td>No</td>
        <td>If specified it will add an INNER JOIN for the specific url_ey. Used for lookups by url_key.</td>
    </tr>
</table>

#### Example
```php

// Normal full query for first 30 marks
$this->load->model('users_to_marks_model', 'user_marks');
$marks = $this->user_marks->readComplete($where, $this->limit, $page);

if ($marks == false) {
    $this->data['errors'] = formatErrors(2);
    $this->data['total']  = 0;
}
else {
    $this->data['marks'] = $marks;
    $this->data          = $this->user_marks->getTotals($where, $page, $this->limit, $this->data);
}

// Tag lookup
$this->load->model('users_to_marks_model', 'user_marks');
$marks = $this->user_marks->readComplete($where, $this->limit, $page, array('tag_id' => 7));

// Searching
$this->load->model('users_to_marks_model', 'user_marks');
$marks = $this->user_marks->readComplete($where, $this->limit, $page, array('search' => 'google', 'user_id' => $this->user_id));
```