<table>
    <tr>
        <th>Library</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>JSONExport</td>
        <td></td>
        <td>/application/libraries/JSONExport.php</td>
    </tr>
</table>


This library handles nilai data export to JSON file.

Export should be able to handle data regardless of number of marks to export. So data are processed in packs, saved to temporary file and served as attachment in the end. JSON file format has to be well defined in order to import it later line-by-line, without need to load it as a whole into memory.


## Constants

<table>
    <tr>
        <th>Constant</th>
        <th>Type</th>
        <th>Default</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>FLUSH_ON_WRITE</td>
        <td>boolean</td>
        <td>false</td>
        <td>Decides if every write to the file should result in flushing it</td>
    </tr>
    <tr>
        <td>JSON_START</td>
        <td>string</td>
        <td>{\n</td>
        <td>JSON start character</td>
    </tr>
    <tr>
        <td>JSON_END</td>
        <td>string</td>
        <td>}</td>
        <td>JSON end character</td>
    </tr>
    <tr>
        <td>JSON_MAIN_OBJECT_START</td>
        <td>string</td>
        <td>"export": {\n</td>
        <td>Json export object header</td>
    </tr>
    <tr>
        <td>JSON_ARRAY_START</td>
        <td>string</td>
        <td>[\n</td>
        <td>JSON Array Start character</td>
    </tr>
    <tr>
        <td>JSON_ARRAY_END</td>
        <td>string</td>
        <td>]</td>
        <td>JSON Array End character</td>
    </tr>
</table>

## Methods

### `__construct` - Public
Called automatically, creates temporary file to put data in.

______


### `__destruct` - Public
Called automatically, removes temporary file with data.

______


### `addMark` - Public
Add selected mark to export file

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
        <td>$markData</td>
        <td>stdObj</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Single mark data with all dependent information about labels, tags etc.</td>
    </tr>
</table>

______

### `addMeta` - Public
Adds metadata about export file, like number of records, file format revision etc. Data comes in key/value pair format.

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
        <td>$metaName</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Metadata key</td>
    </tr>
    <tr>
        <td>$metaValue</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>Metadata value</td>
    </tr>
</table>

______

### `getFileForOutput` - Public
Marks file as completed and returns file handle to the file containing data.