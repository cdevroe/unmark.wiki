<table>
    <tr>
        <th>Name</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Data Helper</td>
        <td>/application/helpers/data_helper.php</td>
    </tr>
</table>


These methods help manipulate data (typically strings) for use in the application.


## Load the helper
```php
$this->load->helper('data_helper');
```

## Methods

### `decodeValue`
Will decode a previously encoded string.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to decode</td>
    </tr>
</table>

#### Example
```php
$string = decodeValue($string);
```
______

### `findPage`
Inspects the URL and looks at the last segment to extract a possible page number from.

#### Example
```php
// URL /marks/today/5
$page = findPage();

// $page = 5

// URL /marks/2014
$page = findPage();

// $page = 1
```
______

### `findStartFinish`
Attempts to find the timestamp to use for start and finish date lookups.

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
        <td>$start</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The date or timeframe to find the start date from.</td>
    </tr>
    <tr>
        <td>$finish</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The finish date or timeframe. If not send the function will figure it out for you.</td>
    </tr>
</table>

#### Example
```php
// Returns the correct timestamps
$dates = findStartFinish('4 days ago', 'today');

// Returns start as first day of the year and finish as last day of the year
$dates = findStartFinish(2013);
```
______

### `formatErrors`
Returns an array of formatted errors.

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
        <td>$errors</td>
        <td>Mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Either an array of errors or an error number.</td>
    </tr>
</table>

#### Example
```php
// Return array with key of 100 and message of Security token is invalid.
$errors = formatErrors(100);

// Returns array as it was sent
$errors = formatErrors(array(102 => array('email' => 'Email address is invalid')));
```
______

### `generateSlug`
Takes a string and returns a valid slug to be used for lookups and within a url.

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
        <td>$str</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to used to create a slug.</td>
    </tr>
</table>

#### Example
```php
// Return my-slug
$errors = formatErrors('My Slug!');
```
______

### `generateTimeSpan`
Used to return a nice time when an item was created. Instead of showing the exact datetime of an item it will return something like '10 days ago'.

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
        <td>$date</td>
        <td>Mixed</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>A string of a date, data or datetime.</td>
    </tr>
</table>

#### Example
```php
// Returns 1 day ago (assuming today is 2014-01-30)
$nice_time = generateTimeSpan('2014-01-29');
```
______

### `getLastJsonError`
Will simply return the last JSON error if any after parsing a JSON document. If no error it will return false.

#### Example
```php
$json = json_decode($file);
$json_error = getLastJsonError();

if ($json_error === false) {
    // do something
}
else {
    // Log exception
}
```
______

### `getSmartLabelInfo`
Pass a URL to this function and it will return an array giving you the domain, path and key (md5 hash of domain).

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
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The URL to extract information from.</td>
    </tr>
</table>

#### Example
```php
// Returns array of domain: nilai.co, path: , key: ea494e43dd071dc289fbe07c5d05f574
$smart_info = getSmartLabelInfo('http://nilail.co');

// Returns array of domain: nilai.co, path: /marks, key: ea494e43dd071dc289fbe07c5d05f574
$smart_info = getSmartLabelInfo('nilail.co/marks');

// Returns array of domain: nilai.co, path: /search, key: ea494e43dd071dc289fbe07c5d05f574
$smart_info = getSmartLabelInfo('http://www.nilail.co/search');
```
______

### `getTagsFromHash`
Returns the words attached to hashmarks in a string.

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
        <td>$str</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to extract tags from.</td>
    </tr>
</table>

#### Example
```php
// Returns array of 0: hash, 1: tag, 2: jeff
$tags = getSmartLabelInfo('This is my string. #hash #tag #jeff');
```
______

### `purifyHTML`
Removes any unwanted tags from the string, replaces new lines with breaks and decodes the string if already encoded.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to purify</td>
    </tr>
</table>

#### Example
```php
$string = purifyHTML($string);
```
______

### `readEasy`
Takes a string, replaces and underscores or dashes with spaces and captilized each word.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to ready</td>
    </tr>
</table>

#### Example
```php
// Returns About Us
$string = readEasy('about_us');
```
______

### `readyDomain`
Purifies a domain name before getting put into the DB. Basically strips the protocol off.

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
        <td>$domain</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The domain to ready</td>
    </tr>
</table>

#### Example
```php
// Returns www.google.com
$string = readyDomain('http://www.google.com');
```
______


### `standardizePath`
Takes a string and makes sure it starts with a slash and does **NOT** end with a slash.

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
        <td>N/A</td>
        <td>Yes</td>
        <td>The url to update</td>
    </tr>
</table>

#### Example
```php
// Returns /test/about-us
$string = readyDomain('test/about-us/');
```
______

### `stripTags`
Sort of like PHP's `strip_tags` method except it works in reverse. You specify the tags to remove not keep.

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
        <td>$str</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The string to strip tags from.</td>
    </tr>
    <tr>
        <td>$tags</td>
        <td>array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>An array of tags to strip from the submitted string.</td>
    </tr>
</table>

#### Example
```php
$string = stripTags($string, array('font','iframe','script'));
```
______