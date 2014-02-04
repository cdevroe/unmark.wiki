<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Plain_Model</td>
        <td>CI_Model</td>
        <td>N/A</td>
        <td>/application/core/Plain_Model.php</td>
    </tr>
</table>

This model is the base model that all other app models extend. It contains a bunch or core functionality and methods that all other models can access.

## Loading the model
No need, the child models call it and the custom auto-loader, loads it. Just relax and know it is there ready for you.

## Child Models
Since all children extend this model, all models have access to all the below methods and properties.


## Properties
<table>
    <tr>
        <th>Property</th>
        <th>Visibility</th>
        <th>Default Value</th>
        <td>Description</th>
    </tr>
    <tr>
        <td>$data_types</td>
        <td>Public</td>
        <td>array</td>
        <td>The data types to validate against.</td>
    </tr>
    <tr>
        <td>$delimiter</td>
        <td>Protected</td>
        <td>string</td>
        <td>Delimiter used for CONCAT queries.</td>
    </tr>
    <tr>
        <td>$dont_cache</td>
        <td>Protected</td>
        <td>boolean</td>
        <td>Set to true to not cache the query results, false to cache them.</td>
    </tr>
    <tr>
        <td>$id_column</td>
        <td>Protected</td>
        <td>string</td>
        <td>The id column of the current table.</td>
    </tr>
    <tr>
        <td>$read_method</td>
        <td>Protected</td>
        <td>string</td>
        <td>The read method to use after a record has been updated.</td>
    </tr>
    <tr>
        <td>$sort</td>
        <td>Public</td>
        <td>string</td>
        <td>The current sort order.</td>
    </tr>
    <tr>
        <td>$sort_options</td>
        <td>Public</td>
        <td>array</td>
        <td>The sort options that can be used (Used for API)</td>
    </tr>
    <tr>
        <td>$table</td>
        <td>Public</td>
        <td>string</td>
        <td>The current database table to be used</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Reflects on the child model loading it
* Finds the child model name
* Sets the current table name
* Sets the current table id column name

______


### `count` - Public
Returns back a count of rows specified in your where variable.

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
        <td>NULL</td>
        <td>No</td>
        <td>The where clause to use if any to extract a count from.</td>
    </tr>
    <tr>
        <td>$join</td>
        <td>string</td>
        <td>NULL</td>
        <td>No</td>
        <td>If you need to add a join statement before the where clause, do that here.</td>
    </tr>
</table>

#### Examples
```php
// Find total accounts
$this->load->model('marks_model', 'marks');
$total_marks = $this->marks->count();
```
______

### `delete` - Public
Used to mark records at inactive. Nothing is being deleted.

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
</table>

#### Example
```php
// Turn user_to_mark_id of 77 for user id of 44 inactive
$this->load->model('users_to_marks_model', 'user_marks');
$mark = $this->user_marks->delete("user_to_mark_id = '77' AND user_id = '44'"");

if (isset($mark->active) && $mark->active == '0') {
    // Good to go
}
```
______

### `getCacheKey` - Protected
Not used at this time.

______

### `getTotals` - Public
Used to get the correct total count of marks for queries.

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
        <td>The where statement to use to get totals for.</td>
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
        <td>$join</td>
        <td>string</td>
        <td>N/A</td>
        <td>No</td>
        <td>If using a join or joins, add it here.</td>
    </tr>
</table>

#### Example
```php
// Get Totals
$this->load->model('users_to_marks_model', 'user_marks');
$marks = $this->user_marks->readComplete($where, $this->limit, $page);
$marks = $this->user_marks->getTotals($where, $page, $this->limit, $marks);
```

______

### `read` - Public
Used to read records from tables. It's built and can be extended to be pretty flexible. One thing to note here is if you submit a limit of 1 record (default) the object returned will just be that object, if you return more than 1 record, you will have multiple objects that you need to loop through. This way for fetching one record you never need to loop shit. Example will be below.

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
</table>

#### Example
```php
// Reutrn user informatio for user id of 14
$this->load->model('users_model', 'users');
$user = $this->user->read(14);
if (isset($user->user_id)) {
    // Good to go
}
else {
    // No so much
}
```
______

### `removeCacheKey` - Protected
Not used at this time.

______

### `sendException` - Protected
Not used at this time.

______

### `stripSlashes` - Protected
Automatically removes any slashes from data returned from database. Since we are using complex queries and not active record, results are not automatically stripped of slashes. Well now they are again.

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
        <td>$result</td>
        <td>mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Any array or object with the information you want to strip slashes from.</td>
    </tr>
</table>

#### Example
```php
// From with the self::read method
$result = self::stripSlashes($q->result());
```
______

### `update` - Public
Used to update a record and return the updated object or an error.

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
        <td>$options</td>
        <td>array</td>
        <td>array()</td>
        <td>Yes</td>
        <td>An associative array that contains the column names and the values for the record to be created. Array keys are the column names for each value.</td>
    </tr>
</table>

#### Example
```php
// Update the email address of account 14
$user = $this->user->update(14, array(
    'email'    => 'john@doe.org'
));

// Use the where statement
$user = $this->user->update("email = 'oldemail@site.com' AND active = '1'", array('email' => 'john@doe.org'));

if (isset($user->email)) {
    // good to go
}
```
______