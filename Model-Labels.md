<table>
    <tr>
        <th>Model</th>
        <th>Extends</th>
        <th>Table</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Labels_Model</td>
        <td><a href="https://github.com/plainmade/nilai/wiki/Model-Plain">Plain_Model</a></td>
        </td>labels</td>
        <td>/application/models/labels_model.php</td>
    </tr>
</table>

This model controls the I/O of data for the `labels` table in the database. It does all your reading and writing to and from the database.

## Loading the model
Before you can use the model, you must load the model into memory. The second argument below is the object variable name you will use to access the model. It can be whatever you'd like. We keep them as the something descriptive.

```
$this->load->model('labels_model', 'labels');
```

## Properties
<table>
    <tr>
        <th>Property</th>
        <th>Visibility</th>
        <th>Default Value</th>
        <td>Description</th>
    </tr>
    <tr>
        <td>$sort</td>
        <td>Public</td>
        <td>string</td>
        <td>The default sort direction for reads.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor and sets the model `$data_types` properties.
______


### `create` - Public
Used to create new records in the labels table. There are two types of labels, `smart` and `label`. The latter is a system-level only, normal label. The `smart` label can be a default system-level smart label or a user defined system-label.

#### Arguments (Overall)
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

#### Arguments (System-Level Normal Label)
If creating a system-level normal label below are the fields that can be submitted.
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$options.name</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The name of the label.</td>
    </tr>
    <tr>
        <td>$options.slug</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The unique slug used for lookups. To easily create this use the [data helper method of `generateSlug`](https://github.com/plainmade/nilai/wiki/Helpers-Data.md).</td>
    </tr>
    <tr>
        <td>$options.active</td>
        <td>Number</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active, or 0 for inactive.</td>
    </tr>
</table>

#### Arguments (Smart Labels)
If creating a system-level or user-defined smart labels below are the fields that can be submitted.
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$options.smart_label_id</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The `labels.label_id` of the normal label to apply when this rule is matched.</td>
    </tr>
    <tr>
        <td>$options.domain</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The FQDN (IE: google.com)</td>
    </tr>
    <tr>
        <td>$options.path</td>
        <td>String</td>
        <td>Null</td>
        <td>No</td>
        <td>The path to match with the domain.</td>
    </tr>
    <tr>
        <td>$options.smart_key</td>
        <td>MD5</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The MD5 hash of the domain + path used for easy lookups. To easily create this use the [data helper method of `getSmartLabelInfo`](https://github.com/plainmade/nilai/wiki/Helpers-Data.md).</td>
    </tr>
    <tr>
        <td>$options.active</td>
        <td>Number</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active, or 0 for inactive.</td>
    </tr>
    <tr>
        <td>$options.user_id</td>
        <td>Number</td>
        <td>Null</td>
        <td>No</td>
        <td>Null for system-level smart label or a valid `users.user_id` for ownership.</td>
    </tr>
</table>

#### Example (Normal Labels)
```php
$name = 'Read';
$slug = generateSlug($name);

// Attempt to create normal label
$this->load->model('labels_model', 'labels');
$label = $this->labels->create(array('name' => $name, 'slug' => $slug));

// If label was created
if (isset($label->label_id)) {
    // Good to go
}

// Some sort of validation error
elseif (isset($label['errors']) {
    // Validation errors were found
}

// Some sort of database write error, check logs
else {
    // will return false
}
```

#### Example (Smart Labels - User Defined)
```php
$url        = 'http://amazon.com/gp/product';
$smart_info = getSmartLabelInfo($url);

// Attempt to create the smart label
$this->load->model('labels_model', 'labels');
$label = $this->labels->create(array(
    'domain'    => $smart_info['domain'],
    'path'      => $smart_info['path'],
    'smart_key' => $smart_info['key'],
    'user_id'   => $this->user_id
));

// If label was created
if (isset($label->label_id)) {
    // Good to go
}
```

#### Example (Smart Labels - System Defined)
```php
$url        = 'http://youtube.com/watch';
$smart_info = getSmartLabelInfo($url);

// Attempt to create the smart label
// Do NOT pass the user_id
$this->load->model('labels_model', 'labels');
$label = $this->labels->create(array(
    'domain'    => $smart_info['domain'],
    'path'      => $smart_info['path'],
    'smart_key' => $smart_info['key']
));

// If label was created
if (isset($label->label_id)) {
    // Good to go
}
```
______


### `formatResults` - Private
Since the labels table actually stores 3 different types of labels, we need to format the data a bit before it is returned. By formatting each row, it will set the type (smart or label) and if smart add some definitions for settings (smart_label_name, smart_label_slug and smart_label_id), each of those are inherited from the parent (normal label) the smart label applies when the rule is matched.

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
        <td>$labels</td>
        <td>object</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The complete list of labels to be formatted and returned.</td>
    </tr>
</table>

#### Example
```php
$labels = $this->formatResults($labels);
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
        <td>$page</td>
        <td>integer</td>
        <td>null</td>
        <td>No</td>
        <td>The start position to return records from.</td>
    </tr>
</table>

#### Example
```php
// Return all info for labels.label_id = 15
// info will be accessible like $label->label_id since it's a single item
$this->load->model('labels_model', 'labels');
$label = $this->labels->readComplete(15);
if (! isset($label->label_id)) {
   // Good to go
}
else {
    // Handle your errors
}

// Return all normal labels
$this->load->model('labels_model', 'labels');
$labels = $this->labels->readComplete("labels.user_id IS NULL AND labels.smart_key IS NULL");
if ($labels !== false) {
    foreach ($labels as $label) {
      // Doowutchalike
    }
}
else {
    // Handle your errors
}

// Return 5 system smart labels
$this->load->model('labels_model', 'labels');
$labels = $this->labels->readComplete("labels.user_id IS NULL AND labels.smart_key IS NOT NULL", 5);
if ($labels !== false) {
    foreach ($labels as $label) {
      // Doowutchalike
    }
}
else {
    // Handle your errors
}

// Return all user defined system smart labels
$this->load->model('labels_model', 'labels');
$labels = $this->labels->readComplete("labels.user_id='56' AND labels.smart_key IS NOT NULL");
if ($labels !== false) {
    foreach ($labels as $label) {
      // Doowutchalike
    }
}
else {
    // Handle your errors
}
```