# tvOS.ajax(url, method, callback)

Load a page

## Parameters

<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>string</td><td>url</td><td>the url to load</td><td>Required</td></tr><tr><td>string</td><td>[method]</td><td>the method you want to use</td><td>Optional</td></tr><tr><td>function</td><td>[callback]</td><td>the callback you want to use.</td><td>Optional</td></tr></table>

## Example

`tvOS.alert('Update Avable', 'Update now', ['Yes', 'No'], function (e) { console.log('Clicked: ' + event) })tvOS.removeOldDocument()tvOS.reload()tvOS.makeDocument(xmlString)tvOS.showLoadingIndicator(text, presentation)tvOS.removeLoadingIndicator()tvOS.log(object)tvOS.dismiss()tvOS.load(event)tvOS.display(view)tvOS.listView(title, list, banner)tvOS.RatingView(title, rating, callback)tvOS.CompilationView(title, subtitle, text, image, items, buttons)tvOS.Compilation(title, subtitle, text, image, items, buttons)tvOS.searchView(search, results, items, callback_on_search, callback_on_select)tvOS.location(url)tvOS.toEmoij(str)tvOS.safeString(str)tvOS.ajax(url, method, callback)`

<br><br>

[Back to function list](https://github.com/wesdegroot/tvOS.js/wiki/tvOS.js-Function-list)