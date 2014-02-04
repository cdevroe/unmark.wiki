<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Tags</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/tags.php</td>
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


This controller handles the XMLHttpRequest and API requests for adding a getting tags.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Redirects the user if logged out
* Redirects the user if the request is for a web view

______

### `index` - Public
Get a list of all the tags in the system, 30 at a time.

#### Example
```
URL: /tags
URL with Page Number: /tags/5
```
______

### `add` - Public
Adds a new tag to the system. If tag already exists it just returns the tag information.

#### Query Parameters
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Options</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>name</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The name of the tag.</td>
    </tr>
</table>

#### Example
```
URL: /tag/add
Query Parameters: name=My%20Tag
```