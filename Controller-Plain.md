
<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Plain_Controller</td>
        <td>CI_Controller</td>
        <td>/application/core/Plain_Controller.php</td>
    </tr>
</table>


This controller is extended by most of the other controllers in the system. It handles the logic to figure out if to start a session or not, handles redirects and figures what type of view to render.

## Loading the controller
No need, it's done for you. Back off Buster Brown.


## Properties
<table>
    <tr>
        <th>Property</th>
        <th>Visibility</th>
        <th>Default Value</th>
        <td>Description</th>
    </tr>
    <tr>
        <td>$clean</td>
        <td>Public</td>
        <td>object</td>
        <td>If any POST or GET data is found, it is cleaned and placed in this object.</td>
    </tr>
    <tr>
        <td>$csrf_token</td>
        <td>Public</td>
        <td>string</td>
        <td>The CSRF token to be used by the application for the user.</td>
    </tr>
    <tr>
        <td>$data</td>
        <td>Public</td>
        <td>array</td>
        <td>Holds all the key/values pairs to pass to the views.</td>
    </tr>
    <tr>
        <td>$db_clean</td>
        <td>Public</td>
        <td>object</td>
        <td>If any POST or GET data is found, it is cleaned and escaped for the database and placed in this object.</td>
    </tr>
    <tr>
        <td>$flash_message</td>
        <td>Public</td>
        <td>array</td>
        <td>Holds an array of the type and message if one is set for the next view.</td>
    </tr>
    <tr>
        <td>$footer</td>
        <td>Public</td>
        <td>string</td>
        <td>The default footer to user for the current view.</td>
    </tr>
    <tr>
        <td>$header</td>
        <td>Public</td>
        <td>string</td>
        <td>The default header to use for the current view.</td>
    </tr>
    <tr>
        <td>$html_clean</td>
        <td>Public</td>
        <td>object</td>
        <td>If any POST or GET data is found, it is cleaned and escaped for the database wtih HTML tags **NOT** stripped out and placed in this object.</td>
    </tr>
    <tr>
        <td>$is_api</td>
        <td>Public</td>
        <td>boolean</td>
        <td>Set to true if current request is an API call, false if not.</td>
    </tr>
    <tr>
        <td>$limit</td>
        <td>Public</td>
        <td>integer</td>
        <td>The default limit to use for extracting records from the database.</td>
    </tr>
    <tr>
        <td>$logged_in</td>
        <td>Public</td>
        <td>boolean</td>
        <td>Set to true if user is logged in, false if not.</td>
    </tr>
    <tr>
        <td>$original</td>
        <td>Public</td>
        <td>object</td>
        <td>If any POST or GET data is found, it will be placed in this object.</td>
    </tr>
    <tr>
        <td>$user_admin</td>
        <td>Public</td>
        <td>boolean</td>
        <td>Set to true if user is an admin, false if not.</td>
    </tr>
    <tr>
        <td>$user_id</td>
        <td>Public</td>
        <td>integer</td>
        <td>The current user's ID.</td>
    </tr>
    <tr>
        <td>$user_token</td>
        <td>Public</td>
        <td>string</td>
        <td>The current user's security token.</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Figures whether to start a session or not
* Cleans any GET or POST variables
* Gets the current user's information
* Generates a CSRF token where applicable
* Figures if CSRF token sent is a match to current where applicable
* Gets any flash messages


### `addMark` - Protected
Adds a mark to the systems and to the user's account.

#### Arguments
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
        <td>$data</td>
        <td>Array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>data['url'], data['title'], $data['label_id']</td>
        <td>An array of data to create the mark for.</td>
    </tr>
    <tr>
        <td>$data['url']</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The URL to create the mark from.</td>
    </tr>
    <tr>
        <td>$data['title']</td>
        <td>String</td>
        <td>No Title</td>
        <td>No</td>
        <td>N/A</td>
        <td>The page title from the URL sent.</td>
    </tr>
    <tr>
        <td>$data['label_id']</td>
        <td>Integer</td>
        <td>N/A</td>
        <td>No</td>
        <td>N/A</td>
        <td>If you want to apply a label directly to this record for the user, supply it.</td>
    </tr>
</table>

#### Example
```php
$mark = parent::addMark(array(
    'url'      => 'http://somesite.com',
    'title'    => 'Site Title',
    'label_id' => 7
));
```
______



### `clean` - Protected
Used to check for GET or POST variables. If found, it saves the original copy, cleaned copy, database cleaned copy and an html cleaned copy under the class properties of `$this->original`, `$this->clean`, `$this->db_clean` and `$this->html_clean`.

#### Example
```php
$this->clean();
```
______



### `view` - Protected
Used to render views. If your `$data` argument you can set any number of variables just like the CI_View to be rendered in templates. This view will also support header and footer and automatically append any flash messages for the user it finds to the data.  You don't need to do that.

The header and footer are prepended and appended to your view if submitted. Also debug information is always shown under the footer in non-production mode. Get used to it.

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
        <td>$view</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The view from the view folder to render. (IE: 'index' or 'stats/index' if in a folder).</td>
    </tr>
    <tr>
        <td>$data</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>The data to pass to each view. It will be merged with that is already found in `$this->data`.</td>
    </tr>
</table>

#### Example
```php
$this->view('marks/index', array(
    'page_title'  =>  'Your Marks'
));
```
______
