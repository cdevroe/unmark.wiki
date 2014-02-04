<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Labels</td>
         <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/labels.php</td>
    </tr>
</table>

#### Request Types
<table>
    <tr>
        <th>Type</th>
        <th>Accessible</th>
    </tr>
    <tr>
        <td>XMLHttpRequest</td>
        <td>Yes</td>
    </tr>
    <tr>
        <td>API</td>
        <td>Yes</td>
    </tr>
    <tr>
        <td>Web View</td>
        <td>No</td>
    </tr>
</table>


This controller handles all requests to get, update, add and read indivdual labels. This is not accessible for a web view. Only accessible for API and XMLHttpRequest requests.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. Also does the following:

* Redirects if logged out
* Redirects if web view
* Loads the [labels model](Model-Labels)

______

### `activate` - Public
Sets a label to active. You must own the label. If activating a system-level you must be an admin.

```
URL: /label/activate/LABEL_ID
```
______

### `add` - Public
Adds a new label to the system. There a different variables per type of label. They are listed below.


#### Normal Labels (Admins only)

##### Query Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>name</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The name of the label.</td>
    </tr>
    <tr>
        <td>active</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active and 0 for inactive.</td>
    </tr>
</table>

#### Example
```
URL: /label/add
Query: name=testing&active=0
```

#### Smart Labels

##### Query Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>admin</td>
        <td>integer</td>
        <td>0</td>
        <td>No</td>
        <td>1 to create the system level label, 0 for personal. Must be an admin to even use this flag.</td>
    </tr>
     <tr>
        <td>label_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The label's id to apply when this rule is met.</td>
    </tr>
    <tr>
        <td>url</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The URL to extract the domain from for the smart label.</td>
    </tr>
    <tr>
        <td>active</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active and 0 for inactive.</td>
    </tr>
</table>

#### Example
```
URL: /label/add
Query: url=http://www.testing.com&admin=1&label_id=7
```
______

### `deactivate` - Public
Sets a label to inactive. You must own the label. If activating a system-level you must be an admin.

```
URL: /label/deactivate/LABEL_ID
```
______

### `edit` - Public
Edits an existing label.

#### Normal Labels (Admins only)

##### Query Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>name</td>
        <td>string</td>
        <td>N/A</td>
        <td>No</td>
        <td>The name of the label.</td>
    </tr>
    <tr>
        <td>active</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active and 0 for inactive.</td>
    </tr>
</table>

#### Example
```
URL: /label/edit/LABEL_ID
Query: active=0
```

#### Smart Labels

##### Query Parameters
<table>
    <tr>
        <th>Param</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>admin</td>
        <td>integer</td>
        <td>0</td>
        <td>No</td>
        <td>1 to create the system level label, 0 for personal. Must be an admin to even use this flag.</td>
    </tr>
     <tr>
        <td>label_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The label's id to apply when this rule is met.</td>
    </tr>
    <tr>
        <td>url</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The URL to extract the domain from for the smart label.</td>
    </tr>
    <tr>
        <td>active</td>
        <td>integer</td>
        <td>1</td>
        <td>No</td>
        <td>Set to 1 for active and 0 for inactive.</td>
    </tr>
</table>

#### Example
```
URL: /label/edit/LABEL_ID
Query: label_id=5
```
______


### `index` - Public
Returns a list of labels 30 at a time. You can get labels in a few different ways:

```
All Labels: /labels(/PAGE)?
Normal Labels: /labels/normal(/PAGE)? (admin accounts only)
Smart Labels: /labels/smart(/PAGE)? (admin accounts will get the system ones and their personal smart labels)
```
______

### `info` - Public
Get all the information for a particular label. You must own the label to have access to the information. Only users with the admin flag set will be able to read the system level labels.

```
URL: /label/info/LABEL_ID
```
______

### `toggle` - Private
Used internally to toggle the active state of a label.

#### Normal Labels (Admins only)

##### Arguments
<table>
    <tr>
        <th>Argument</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>label_id</td>
        <td>integer</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The label id.</td>
    </tr>
    <tr>
        <td>active</td>
        <td>integer</td>
        <td>0</td>
        <td>No</td>
        <td>Set to 1 for active, 0 for inactive.</td>
    </tr>
</table>

#### Example
```php
// inactive
self::toggle($label_id);

// active
self::toggle($label_id, 1);
```