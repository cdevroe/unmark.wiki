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

## Route: /marks/label