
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
        <td>$current_user</td>
        <td>Public</td>
        <td>array</td>
        <td>Holds all the user information about the currently logged in user.</td>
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
$mark = $this->addMark(array(
    'url'      => 'http://somesite.com',
    'title'    => 'Site Title',
    'label_id' => 7
));
```
______

### `checkMark` - Protected
Used to check if a mark already exists for the current user. If so it returns the mark, if not it returns false.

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
        <td>$url</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The URL to check for in the current user's account.</td>
    </tr>
</table>

#### Example
```php
// Calling from child controller
$mark = parent::checkMark('http://google.com');

if ($mark == false) {
    // Add it
}
else {
    // Return it
}
```
______



### `clean` - Protected
Used to check for GET or POST variables. If found, it saves the original copy, cleaned copy, database cleaned copy and an html cleaned copy under the class properties of `$this->original`, `$this->clean`, `$this->db_clean` and `$this->html_clean`.

#### Example
```php
$this->clean();
```
______


### `figureView` - Public
Used to figure out if the view should render a JSON only result, a redirect or a web view.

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
        <td>null</td>
        <td>No</td>
        <td>The view to show for the web view.</td>
    </tr>
    <tr>
        <td>$redirect</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The redirect path or url to redirect to when applicable.</td>
    </tr>
</table>

#### Example
```php
// For API or XMLHttpRequest calls only
$this->figureView();

// Could be a web view, API or XMLHttpRequest call
$this->figureView('marks/index');

// Redirect user
$this->figureView(null, '/marks/tag/TAG_SLUG');
```
______

### `generateCSRF` - Protected
Used to verify the current CSRF token vs any `REQUEST['csrf_token']` if found. Also will generate a CSRF token if the user does not have one in their session. Safe to call at all times. If not using a session it will automatically figure that out.

#### Example
```php
$this->generateCSRF();
```
______

### `getFlashMessages` - Protected
Checks to find any flash messages and the flash message type. If found it sets the data to `$this->flash_message` and unsets from session.

#### Example
```php
$this->getFlashMessages();
```
______

### `getUserInfo` - Protected
Used to set `$this->user_token`, `$this->user_id`, `$this->user_admin` and `$this->logged_in` on every request. Will read from session or API user token.

#### Example
```php
$this->getUserInfo();
```
______

### `isAdmin` - Protected
Returns true or false if the user is an admin.

#### Example
```php
if ($this->isAdmin() === true) {
    // Cool, lucky you
}
```
______

### `isAJAX` - Public
Returns true or false if the request is an XMLHttpRequest request.

#### Example
```php
if ($this->isXMLHttpRequest() === true) {
    // Well aren't you fancy
}
```
______

### `isAPI` - Public
Returns true or false if the request if an API request.

#### Example
```php
if ($this->isAPI() === true) {
    // Smarty Pants
}
```
______

### `isChromeExtension` - Public
Returns true or false if the request is coming from the Chrome extension

#### Example
```php
if ($this->isChromeExtension() === true) {
    // hey hey hey
}
```
______

### `isCommandLine` - Public
Returns true or false if the request is coming from the command line.

#### Example
```php
if ($this->isCommandLine() === true) {
    // Super geek
}
```
______

### `isInternalAJAX` - Public
Returns true or false if the request is an XMLHttpRequest request originating from the same domain.

#### Example
```php
if ($this->isInternalXMLHttpRequest() === true) {
    // Do work!
}
```
______

### `isPJAX` - Public
Returns true or false if the call is coming from the PJAX library. If so it renders the full HTML view minus the header and footer.

#### Example
```php
if ($this->isPJAX() === true) {
    // don't forget to pushState!
}
```
______

### `isSameHost` - Protected
Returns true or false if the host and referer are the same domain.

#### Example
```php
if ($this->isSameHost() === true) {
    // Samsies
}
```
______


### `isWebView` - Public
Returns true or false if the current request is for a web view.

#### Example
```php
if ($this->isWebView() === true) {
    // Samsies
}
```
______

### `redirectIfInvalidCSRF` - Protected
Redirects the user to the url specified if the CSRF is invalid.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfInvalidCSRF();
```
______

### `redirectIfLoggedIn` - Protected
Redirects the user to the url specified if they are logged in.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfLoggedIn();
```
______

### `redirectIfLoggedOut` - Protected
Redirects the user to the url specified if the user is logged out.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfLoggedOut();
```
______

### `redirectIfNotAdmin` - Protected
Redirects the user to the url specified if the user is not an admin.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfNotAdmin();
```
______

### `redirectIfNotAPI` - Protected
Redirects the user to the url specified if the request is not an API request.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfNotAPI();
```
______

### `redirectIfNotCommandLine` - Protected
Redirects the user to the url specified if the request is not coming from the command line.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfNotCommandLine();
```
______

### `redirectIfNotInternal` - Protected
Redirects the user to the url specified if the request is not a web view or an internal call.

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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfNotInternal();
```
______

### `redirectIfWebView` - Protected
Redirects the user to the url specified if the request is for a web view.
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
        <td>$url</td>
        <td>string</td>
        <td>/</td>
        <td>No</td>
        <td>The url or path to redirect the user to.</td>
    </tr>
</table>

#### Example
```php
$this->redirectIfWebView();
```
______

### `renderJSON` - Public
Reads the data from `$this->data`, turns it into a JSON string and prints the response.

#### Example
```php
$this->data['success'] = true;
$this->renderJSON();
```
______

### `sessionAddUser` - Protected
Sets all the user data to the user's current session. Also sets `logged_in` key to true for the user's session.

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
        <td>$user</td>
        <td>object</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The user object to pull data from to set into the session.</td>
    </tr>
</table>

#### Example
```php
$this->load->model('users_model', 'user');
$user = $this->user->read("email = 'EMAIL'", 1);
if (isset($user->user_id)) {
    $this->sessionAddUser($user);
}
```
______

### `sessionClear` - Protected
Removes all session data and cookies.

#### Example
```php
$this->sessionClear();
```
______

### `sessionStart` - Protected
Figures if the application should start a session based on the request. Command line and API requests will NOT start a session.


#### Example
```php
$this->sessionStart();
```
______

### `setFlashMessage` - Protected
Sets a flash message into memory.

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
        <td>$message</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The flash message/</td>
    </tr>
    <tr>
        <td>$type</td>
        <td>string</td>
        <td>error</td>
        <td>No</td>
        <td>The flash message type. Can be `error` or `success`.</td>
    </tr>
</table>

#### Example
```php
$this->setFlashMessage('my message')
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
