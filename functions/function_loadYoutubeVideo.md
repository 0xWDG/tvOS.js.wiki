# tvOS.loadYoutubeVideo(videoID, callback)

get the mp4 URL of a youtube video

## Parameters

<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>string</td><td>videoID</td><td>the video ID</td><td>Required</td></tr><tr><td>function</td><td>callback</td><td>Callback</td><td>Required</td></tr></table>

## Example

`tvOS.alert('Update Avable', 'Update now', ['Yes', 'No'], function (e) { console.log('Clicked: ' + event) })tvOS.removeOldDocument()tvOS.reload()tvOS.makeDocument(xmlString)tvOS.showLoadingIndicator(text, presentation)tvOS.removeLoadingIndicator()tvOS.log(object)tvOS.dismiss()tvOS.load(event)tvOS.display(view)tvOS.listView(title, list, banner)tvOS.RatingView(title, rating, callback)tvOS.CompilationView(title, subtitle, text, image, items, buttons)tvOS.Compilation(title, subtitle, text, image, items, buttons)tvOS.searchView(search, results, items, callback_on_search, callback_on_select)tvOS.location(url)tvOS.toEmoij(str)tvOS.safeString(str)tvOS.ajax(url, method, callback)tvOS._error()tvOS.parse_str(str, array)tvOS.loadYoutubeVideo(videoID, function (video) {console.log('Video url=' + video)})`

<br><br>

[Back to function list](https://github.com/wesdegroot/tvOS.js/wiki/tvOS.js-Function-list)