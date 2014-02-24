<table>
    <tr>
        <th>Library</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>JSONImport</td>
        <td></td>
        <td>/application/libraries/JSONImport.php</td>
    </tr>
</table>


This library handles nilai data import from JSON file.

Design goal is ability to process huge data sets regardless of their size. So instead of loading data into memory and parsing using `json_decode`, we're processing input file line by line wherever possible. For that the file needs to be properly formatted. For more details about format see [JSON Export](Libraries-JSONExport).


## Methods

### `__construct` - Public
Called automatically validates parameters passed to constructor (requires 'user_id' to be set for the user that imports the data).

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
        <td>$params</td>
        <td>array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Parameters to initialize library. Currently 'user_id' is required</td>
    </tr>
</table>

______


### `importFile` - Public
Import selected file to current Nilai install, by adding all missing marks, skipping existing ones. All marks get saved for the user specified by passing 'user_id' setting while initializing the library.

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
        <td>$filePath</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Path to the localy copy of the file to be imported</td>
    </tr>
</table>

______

### `validateUpload` - Public
Checks if uploaded file meets all required criteria - is not empty (size > 0 bytes), didn't finish in error and filetype is JSON.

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
        <td>$uploadedFile</td>
        <td>array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Uploaded file data from `$_FILES` PHP array</td>
    </tr>
</table>

______
