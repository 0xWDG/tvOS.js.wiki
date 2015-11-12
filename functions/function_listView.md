# tvOS.listView(title, list, banner, height, width)

create a nice listView (with support of objects)

## Parameters

<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>string</td><td>title</td><td>the title of your listView</td><td>Required</td></tr><tr><td>array</td><td>list</td><td>the list (see example)</td><td>Required</td></tr><tr><td>string</td><td>[banner]</td><td>full url for banner (optional)</td><td>Optional</td></tr></table>

## Example

`tvOS.alert('Update Avable', 'Update now', ['Yes', 'No'], function (e) { console.log('Clicked: ' + event) })tvOS.removeOldDocument()tvOS.reload()tvOS.makeDocument(xmlString)tvOS.showLoadingIndicator(text, presentation)tvOS.removeLoadingIndicator()tvOS.log(object)tvOS.dismiss()tvOS.load(event)tvOS.display(view)tvOS.listView(title, list, banner)`

<br><br>

[Back to function list](https://github.com/wesdegroot/tvOS.js/wiki/tvOS.js-Function-list)