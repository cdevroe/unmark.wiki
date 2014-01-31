All the data for any view can easily be found if you are an admin by adding `?debug=1` to the end of any url. We will try our best to keep the below up-to-date by view.

## All web view requests
All web view requests will **always** have the following data. However, you should **ALWAYS** make sure a variable exists before trying to use it.

<table>
    <tr>
        <th>Key</th>
        <th>Type</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>csrf_token</td>
        <td>String</td>
        <td>The current user's CSRF token.</td>
    </tr>
    <tr>
        <td>errors</td>
        <td>Array</td>
        <td>An array with any errors and error numbers/codes as the key. This will **ONLY** be present if there is an error or warning. The key is the error code and the value is the message.</td>
    </tr>
    <tr>
        <td>flash_message</td>
        <td>Array</td>
        <td>An array with type and message if there are any flash messages to show on the current page.</td>
    </tr>
    <tr>
        <td>flash_message['type']</td>
        <td>String</td>
        <td>Will always be `error` or `success`.</td>
    </tr>
    <tr>
        <td>flash_message['message']</td>
        <td>String</td>
        <td>The flash message.</td>
    </tr>
    <tr>
        <td>labels</td>
        <td>Array</td>
        <td>An array of all the system level static labels.</td>
    </tr>
    <tr>
        <td>labels[x].label_id</td>
        <td>Integer</td>
        <td>The label id.</td>
    </tr>
    <tr>
        <td>labels[x].name</td>
        <td>String</td>
        <td>The label name.</td>
    </tr>
    <tr>
        <td>labels[x].slug</td>
        <td>String</td>
        <td>The label slug used for urls and/or lookups.</td>
    </tr>
    <tr>
        <td>labels[x].active</td>
        <td>Integer</td>
        <td>1 = active, 0 = inactive.</td>
    </tr>
    <tr>
        <td>labels[x].type</td>
        <td>String</td>
        <td>The type of label (possible values overall are label or smart).</td>
    </tr>
    <tr>
        <td>labels[x].total_marks</td>
        <td>Integer</td>
        <td>The total active marks for the user under that label.</td>
    </tr>
    <tr>
        <td>logged_in</td>
        <td>Boolean</td>
        <td>True = logged in, false = no.</td>
    </tr>
    <tr>
        <td>lookup_type</td>
        <td>String</td>
        <td>The type of lookup requested. (all, archive, search, today, yesterday, last-week, last-month, last-three-months, last-six-months, last-year, ages-ago, label, tag or custom_date)</td>
    </tr>
    <tr>
        <td>stats</td>
        <td>Array</td>
        <td>An array of statistics for the current user.</td>
    </tr>
    <tr>
        <td>stats[x].saved</td>
        <td>Array</td>
        <td>An array of stats for all saved marks.</td>
    </tr>
    <tr>
        <td>stats[x].saved.today</td>
        <td>Array</td>
        <td>Total marks saved today.</td>
    </tr>
    <tr>
        <td>stats[x].saved.yesterday</td>
        <td>Array</td>
        <td>Total marks saved yesterday.</td>
    </tr>
    <tr>
        <td>stats[x].saved.{2 days ago}</td>
        <td>Array</td>
        <td>Total marks saved 2 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].saved.{3 days ago}</td>
        <td>Array</td>
        <td>Total marks saved 3 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].saved.{4 days ago}</td>
        <td>Array</td>
        <td>Total marks saved 4 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].saved.total</td>
        <td>Array</td>
        <td>Total marks.</td>
    </tr>
    <tr>
        <td>stats[x].archived</td>
        <td>Array</td>
        <td>An array of stats for all archived marks.</td>
    </tr>
    <tr>
        <td>stats[x].archived.today</td>
        <td>Array</td>
        <td>Total marks archived today.</td>
    </tr>
    <tr>
        <td>stats[x].archived.yesterday</td>
        <td>Array</td>
        <td>Total marks archived yesterday.</td>
    </tr>
    <tr>
        <td>stats[x].archived.{2 days ago}</td>
        <td>Array</td>
        <td>Total marks archived 2 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].archived.{3 days ago}</td>
        <td>Array</td>
        <td>Total marks archived 3 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].archived.{4 days ago}</td>
        <td>Array</td>
        <td>Total marks archived 4 days ago.</td>
    </tr>
    <tr>
        <td>stats[x].archived.total</td>
        <td>Array</td>
        <td>Total archived marks.</td>
    </tr>
    <tr>
        <td>stats[x].marks</td>
        <td>Array</td>
        <td>An array of stats for all unarchived marks.</td>
    </tr>
    <tr>
        <td>stats[x].marks.today</td>
        <td>Array</td>
        <td>Total marks unarchived from today.</td>
    </tr>
    <tr>
        <td>stats[x].marks.yesterday</td>
        <td>Array</td>
        <td>Total marks unarchived from yesterday.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{last week}</td>
        <td>Array</td>
        <td>Total marks unarchived from last week.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{last month}</td>
        <td>Array</td>
        <td>Total marks unarchived from last month.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{last 3 months}</td>
        <td>Array</td>
        <td>Total marks unarchived from over the last 3 months.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{last 6 months}</td>
        <td>Array</td>
        <td>Total marks unarchived from over the last 6 months.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{last year}</td>
        <td>Array</td>
        <td>Total marks unarchived from over the last year.</td>
    </tr>
    <tr>
        <td>stats[x].marks.{ages ago}</td>
        <td>Array</td>
        <td>Total marks unarchived from more than a year ago.</td>
    </tr>
    <tr>
        <td>stats[x].archived.total</td>
        <td>Array</td>
        <td>Total unarchived marks.</td>
    </tr>
    <tr>
        <td>tags</td>
        <td>Array</td>
        <td>An array of tags for the user's most popular and recent tags.</td>
    </tr>
    <tr>
        <td>tags[popular|recent]</td>
        <td>Array</td>
        <td>An array of popular or recent tags.</td>
    </tr>
    <tr>
        <td>tags[popular|recent][x].tag_id</td>
        <td>Integer</td>
        <td>The tag id.</td>
    </tr>
    <tr>
        <td>tags[popular|recent][x].total</td>
        <td>Integer</td>
        <td>The total marks that use this tag for the current user.</td>
    </tr>
    <tr>
        <td>tags[popular|recent][x].name</td>
        <td>String</td>
        <td>The tag name.</td>
    </tr>
    <tr>
        <td>tags[popular|recent][x].slug</td>
        <td>String</td>
        <td>The tag slug.</td>
    </tr>
    <tr>
        <td>user</td>
        <td>Array</td>
        <td>An array with any user information. Will only be valid for logged in users.</td>
    </tr>
    <tr>
        <td>user['user_id']</td>
        <td>Integer</td>
        <td>The user's id.</td>
    </tr>
    <tr>
        <td>user['user_token']</td>
        <td>String</td>
        <td>The user's security token they can use for API calls.</td>
    </tr>
    <tr>
        <td>user['active']</td>
        <td>Integer</td>
        <td>1 = active, 0 = inactive.</td>
    </tr>
    <tr>
        <td>user['admin']</td>
        <td>Boolean</td>
        <td>true = admin, false = normal user.</td>
    </tr>
    <tr>
        <td>user['email']</td>
        <td>String</td>
        <td>The user's email address.</td>
    </tr>
</table>

## Lookup Pages
The following data is shown for all response types when requesting marks, tags or labels; no matter the lookup type.

<table>
    <tr>
        <th>Key</th>
        <th>Type</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>page</td>
        <td>Integer</td>
        <td>The current results page you are viewing. Only shown if total >= 1.</td>
    </tr>
    <tr>
        <td>pages</td>
        <td>Integer</td>
        <td>The total pages the lookup has. Only shown if total >= 1.</td>
    </tr>
    <tr>
        <td>per_page</td>
        <td>Integer</td>
        <td>How many results are being shown per page. Only shown if total >= 1.</td>
    </tr>
    <tr>
        <td>total</td>
        <td>Integer</td>
        <td>The total results for the current lookup. Always shown.</td>
    </tr>
</table>

## Route: /marks?/*
The following data is shown on all mark requests, no matter the lookup type or response type. If you call a plural URL the result will be an array of marks with the key saying `marks`. If you are updating, deleting or doing anything else to a single mark the response will be a single object with no array.

#### Many Example
```javascript
// URL: /marks
{
    marks: {
        0: {
            mark_id: MARK_ID,
            ...
        },
    };
}
```

####  Singular Example
```javascript
// URL: /mark/delete/MARK_ID
{
    mark_id: MARK_ID,
    ...
}
```

<table>
    <tr>
        <th>Key</th>
        <th>Type</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>marks</td>
        <td>Array</td>
        <td>An array of marks for the current lookup. Will only be present if total > 0. If 0, the error key will be found.</td>
    </tr>
    <tr>
        <td>marks[x].mark_id</td>
        <td>Integer</td>
        <td>The mark id.</td>
    </tr>
    <tr>
        <td>marks[x].notes</td>
        <td>String</td>
        <td>The notes for this mark. Hashtags will be automatically linked.</td>
    </tr>
    <tr>
        <td>marks[x].created_on</td>
        <td>Datetime</td>
        <td>The date and time the mark was created (EST).</td>
    </tr>
    <tr>
        <td>marks[x].archived_on</td>
        <td>Datetime</td>
        <td>The date and time the mark was archived (EST). NULL if not archived.</td>
    </tr>
    <tr>
        <td>marks[x].title</td>
        <td>String</td>
        <td>The title of the mark.</td>
    </tr>
    <tr>
        <td>marks[x].url</td>
        <td>String</td>
        <td>The URL of the mark.</td>
    </tr>
    <tr>
        <td>marks[x].embed</td>
        <td>String</td>
        <td>If an embed was found, the HTML will be listed here.</td>
    </tr>
    <tr>
        <td>marks[x].label_id</td>
        <td>Integer</td>
        <td>The label id associated to this mark.</td>
    </tr>
    <tr>
        <td>marks[x].label_name</td>
        <td>String</td>
        <td>The label name associated to this mark.</td>
    </tr>
    <tr>
        <td>marks[x].tags</td>
        <td>Array</td>
        <td>An array of tags associated to this mark.</td>
    </tr>
    <tr>
        <td>marks[x].tags['slug']</td>
        <td>Array</td>
        <td>The data for the specific tag.</td>
    </tr>
    <tr>
        <td>marks[x].tags['slug']['tag_id']</td>
        <td>Integer</td>
        <td>The tag id.</td>
    </tr>
    <tr>
        <td>marks[x].tags['slug']['name']</td>
        <td>String</td>
        <td>The tag name.</td>
    </tr>
    <tr>
        <td>marks[x].tags['slug']['slug']</td>
        <td>String</td>
        <td>The tag slug.</td>
    </tr>
    <tr>
        <td>marks[x].nice_time</td>
        <td>String</td>
        <td>A nice, readable way to view the time the mark was created. IE: 10 hours ago.</td>
    </tr>
</table>

## Route: /marks/label/{LABEL_SLUG OR LABEL_ID}
The following data is shown on all label lookup pages.

<table>
    <tr>
        <th>Key</th>
        <th>Type</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>active_label</td>
        <td>Array</td>
        <td>An array the current label being looked up. Only return for web views.</td>
    </tr>
    <tr>
        <td>active_label['label_id']</td>
        <td>Integer</td>
        <td>The current label_id.</td>
    </tr>
    <tr>
        <td>active_label['label_name']</td>
        <td>String</td>
        <td>The current label's name.</td>
    </tr>
    <tr>
        <td>labels[x].current</td>
        <td>Boolean</td>
        <td>True if current, false if not.</td>
    </tr>
</table>

## Route: /marks/tags/{TAG_SLUG OR TAG_ID}
The following data is shown on all tag lookup pages.

<table>
    <tr>
        <th>Key</th>
        <th>Type</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>tags[popular|recent][x].current</td>
        <td>Boolean</td>
        <td>True if current, false if not.</td>
    </tr>
</table>