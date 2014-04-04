<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Marks</td>
        <td><a href="Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/marks.php</td>
    </tr>
</table>


This controller handles the login view as well as processing the login requests.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor, it also does the following:

* Redirects the user if **NOT** logged in
* Loads the user marks model

______

### `add` - Public
Used to handle all primary requests to add a new mark to the system and to the user. Mark URLs are unique in the system. If it already exists we don't add it again, will simply extract its `mark_id` and make the relationship to the user. If it does **NOT** exist, we add the mark and then make the relationship.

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
        <td>Yes</td>
    </tr>
</table>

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
        <td>$url</td>
        <td>String</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>N/A</td>
        <td>The URL to add.</td>
    </tr>
    <tr>
        <td>$title</td>
        <td>String</td>
        <td>No Title</td>
        <td>No</td>
        <td>N/A</td>
        <td>The page title from the URL.</td>
    </tr>
</table>

#### Example Request
```
URL: /mark/add
Query Parameters: url=http%3A%2F%2Fwww.amazon.com%2Fgp%2Fsearch%2Fref%3Dsr_il_ti_popular%3Frh%3Dn%253A5174%252Cp_n_date%253A20140204%26sort%3Dpopularity-rank%26ie%3DUTF8%26qid%3D1389147159%26lo%3Dpopular&title=Amazon.com%3A%2020140204%3A%20Music
```

All your query parameters should **ALWAYS** be urlencoded.
______

### `archive` - Public
Used to archive an existing user mark.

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

#### Example Request
```
URL: /marks/archive/{MARK_ID}
```
______

### `check` - Public
Used to check if the url passed is already saved to the current user's account.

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

#### Example Request
```
URL: /mark/check
Query Parameters: url=http%3A%2F%2Fwww.google.com
```
______

### `delete` - Public
Used to remove an existing user mark. Users marks are never really deleted, they are set to `active=0`. You can run a cronjob if you wish to remove all user marks that are inactive. We do this so the user doesn't have to wait for the table to reindex during a simple request like this.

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

#### Example Request
```
URL: /mark/delete/{MARK_ID}
```
______

### `edit` - Public
Used to edit an existing user mark. This URL is **NOT** accessible from a web view. Only for XMLHttpRequest and API requests.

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
        <td>$label_id</td>
        <td>Integer</td>
        <td>N/A</td>
        <td>No</td>
        <td>N/A</td>
        <td>The label's id to associate this user mark to. If not sent or not numeric it will not be used in the update.</td>
    </tr>
    <tr>
        <td>$notes</td>
        <td>String</td>
        <td>N/A</td>
        <td>No</td>
        <td>N/A</td>
        <td>The notes for this mark. Any #hashmarks will be used for tags. If not sent, it will not be used in the update.</td>
    </tr>
    <tr>
        <td>$title</td>
        <td>String</td>
        <td>N/A</td>
        <td>No</td>
        <td>N/A</td>
        <td>If you want to customize the mark's title just for you, send this param. If you want to remove your custom title, send this param but empty.</td>
    </tr>
</table>

#### Example Request
```
URL: /mark/edit/{MARK_ID}
Query Parameters: label_id=5&notes=Cool%20mark%20bro.%20%23awesome&title=My%20Title
```

All your query parameters should **ALWAYS** be urlencoded.
______

### `get` - Public
Used as a router of sorts to figure if a get URL is valid. If the method is found, it executes, if not it sets an error. This method saves us from having to add a new route for each `/get/{WHAT}` request. Now if someone requests `/get/labels` the request is sent to `marks.get` and the `labels` portion is used to create the method to check for.

It becomes converted to `getLabels`. We then check for this method. If it exists we execute it and render the JSON. If not we set the 'Invalid Request' error.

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

#### Child Methods
<table>
    <tr>
        <th>Method</th>
        <th>Visibility</th>
        <th>Request Path</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>getLabels</td>
        <td>Private</td>
        <td>/get/labels</td>
        <td>Sets all the system level labels and gets the total marks associated to each for the user.</td>
    </tr>
    <tr>
        <td>getStats</td>
        <td>Private</td>
        <td>/get/stats</td>
        <td>Sets all the user stats for total mark for different timeframes. It returns an array of saved (all marks), archived and marks (active marks) for various time periods. It also returns the overall total of each.</td>
    </tr>
    <tr>
        <td>getTags</td>
        <td>Private</td>
        <td>/get/tags</td>
        <td>Sets all the most popular and most recently used tags for the current user.</td>
    </tr>
</table>

You can call the above child methods directly from the `marks` controller by simply calling `self::getStats()`. All other requests need to come from and XMLHttpRequest or API request.
______

### `index` - Public
Returns all the marks for the period/options provided. All marks returned are sorted from newest to oldest and 30 at a time. To read more about the data returned please [click here](Data-Points).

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
        <td>Yes</td>
    </tr>
</table>

#### Lookup Options
<table>
    <tr>
        <th>Option</th>
        <th>Request Path</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>all</td>
        <td>/marks</td>
        <td>A list of all the active marks.</td>
    </tr>
    <tr>
        <td>archive</td>
        <td>/marks/archive</td>
        <td>A list of all the archived marks.</td>
    </tr>
    <tr>
        <td>search</td>
        <td>/marks/search?q={QUERY}&archive={1|0}</td>
        <td>A list of marks matching the query string. The query will search mark title, url and your notes. If you pass the archive param and set to 1, it will search your archived marks instead of active marks.</td>
    </tr>
    <tr>
        <td>today</td>
        <td>/marks/today</td>
        <td>A list of active marks created today.</td>
    </tr>
    <tr>
        <td>yesterday</td>
        <td>/marks/yesterday</td>
        <td>A list of active marks created yesterday.</td>
    </tr>
    <tr>
        <td>last-week</td>
        <td>/marks/last-week</td>
        <td>A list of active marks created over the last 7 days.</td>
    </tr>
    <tr>
        <td>last-month</td>
        <td>/marks/last-month</td>
        <td>A list of active marks created over the last 30 days.</td>
    </tr>
    <tr>
        <td>last-three-months</td>
        <td>/marks/last-three-months</td>
        <td>A list of active marks created over the last 90 days.</td>
    </tr>
    <tr>
        <td>last-six-months</td>
        <td>/marks/last-six-months</td>
        <td>A list of active marks created over the last 180 days.</td>
    </tr>
    <tr>
        <td>last-year</td>
        <td>/marks/last-year</td>
        <td>A list of active marks created over the last year.</td>
    </tr>
    <tr>
        <td>ages-ago</td>
        <td>/marks/ages-ago</td>
        <td>A list of active marks created over longer than a year ago.</td>
    </tr>
    <tr>
        <td>label</td>
        <td>/marks/label/{LABEL_SLUG|LABEL_ID}</td>
        <td>A list of active marks with the label specified.</td>
    </tr>
    <tr>
        <td>tag</td>
        <td>/marks/tag/{TAG_SLUG|TAG_ID}</td>
        <td>A list of active marks with the tag specified.</td>
    </tr>
    <tr>
        <td>custom_date</td>
        <td>/marks/YYYY-MM-DD/YYYY-MM-DD</td>
        <td>A list of active marks within the range of dates. Dates should can be full datetime or just a year.</td>
    </tr>
</table>

If no marks are found for any of the above requests, the `total` will be returned as `0` and the `errors` key will be set. For all of these requests, if calling from the web view, we will also call the following:

* `getStats`
* `getLabels`
* `getTags`

If a label or tag lookup we will also append the following data:

* `$active_label` = array('label_id' => $label_id, 'label_name' => $name);
* `$active_tag` = array('tag_id' => $tag_id, 'tag_name' => $name);

They will only be set for a label or tag lookup. All other lookups will not have this data as it does not apply.

#### Sorting Your Results
By default we sort all marks from newest to oldest. For active marks this used the `created_on` column for archived marks it uses the `archived_on` column. If you wish to switch this sorting option you can send the `sort` parameter with your request. It has two options:

* newest
* oldest

It default to newest.

```
/marks/archive?sort=oldest
/marks/archive?sort=newest
/marks/last-year?sort=oldest
/marks/last-year?sort=newest
/marks/search?q=google&sort=oldest
/marks/search?q=google&sort=newest
```
______

### `info` - Public
Returns all the information for a specific mark.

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
        <td>Yes</td>
    </tr>
</table>

#### Example Request
```
URL: /mark/info/{MARK_ID}
```
______

### `random` - Public
Returns 1 random mark and its information.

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

#### Example Request
```
URL: /mark/random
```
______

### `restore` - Public
Unarchives a specific mark.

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

#### Example Request
```
URL: /mark/restore/{MARK_ID}
```
______

### `total` - Public
Used as a router of sorts to figure if a get URL is valid. If the method is found, it executes, if not it sets an error. This method saves us from having to add a new route for each `/total/{WHAT}` request. Now if someone requests `/total/marks` the request is sent to `marks.total` and the `marks` portion is used to create the method to check for.

It becomes converted to `totalMarks`. We then check for this method. If it exists we execute it and render the JSON. If not we set the 'Invalid Request' error.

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

#### Child Methods
<table>
    <tr>
        <th>Method</th>
        <th>Visibility</th>
        <th>Request Path</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>totalArchived</td>
        <td>Private</td>
        <td>/marks/total/archived</td>
        <td>Returns the total archived marks for the period of time set.</td>
    </tr>
    <tr>
        <td>totalMarks</td>
        <td>Private</td>
        <td>/marks/total/marks</td>
        <td>Returns the total active marks for the period of time set.</td>
    </tr>
    <tr>
        <td>totalSaved</td>
        <td>Private</td>
        <td>/marks/total/saved</td>
        <td>Returns the total marks (archived or not) for the period of time set.</td>
    </tr>
</table>

You can call the above child methods directly from the `marks` controller by simply calling `self::totalMarks()`. All other requests need to come from and XMLHttpRequest or API request.

#### Setting Time Ranges (Internal Calls)
Simply call the private method from the child list above and pass a start and finish date.

##### Example
```php
$total = self::getMarks('yesterday', 'today');

// Total will equal the total active marks from yesterday
// First param is $start, second is $finish
// Query is constructed like such created_on >= $start AND created_on is < $finish
// Only the YYYY-MM-DD portion is used
// In the example above it would look like: created_on >= '2014-02-03' AND created_on is < '2014-02-04'
```

#### Setting Time Ranges (Request Based)
Simply call `/marks/total/{WHAT}/START/FINISH`.

##### Example (same as above example)
```
URL: /marks/total/marks/yesterday/today
```
______