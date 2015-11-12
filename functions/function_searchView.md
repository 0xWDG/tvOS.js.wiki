# tvOS.searchView(search, results, items, callback_on_search, callback_on_select)

create a nice searchView (with support of objects)

## Parameters

<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>string</td><td>search</td><td>the title of your search field</td><td>Required</td></tr><tr><td>string</td><td>results</td><td>the subtitle of your results view</td><td>Required</td></tr><tr><td>array</td><td>items</td><td>the 'returned' items (see example)</td><td>Required</td></tr><tr><td>function</td><td>[callback_on_search]</td><td>The callback function when searching</td><td>Optional</td></tr><tr><td>function</td><td>[callback_on_select]</td><td>The callback function when clicking on a 'item'</td><td>Optional</td></tr></table>

## Example

`tvOS.alert('Update Avable', 'Update now', ['Yes', 'No'], function (e) { console.log('Clicked: ' + event) })tvOS.removeOldDocument()tvOS.reload()tvOS.makeDocument(xmlString)tvOS.showLoadingIndicator(text, presentation)tvOS.removeLoadingIndicator()tvOS.log(object)tvOS.dismiss()tvOS.load(event)tvOS.display(view)tvOS.listView(title, list, banner)tvOS.RatingView(title, rating, callback)tvOS.CompilationView(title, subtitle, text, image, items, buttons)tvOS.Compilation(title, subtitle, text, image, items, buttons)tvOS.searchView(search, results, items, callback_on_search, callback_on_select)`

<br><br>

[Back to function list](https://github.com/wesdegroot/tvOS.js/wiki/tvOS.js-Function-list)