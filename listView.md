# `tvOS.listView(...)`
### Example (gif)


![listView](https://rawgit.com/wesdegroot/tvOS.js/master/tvOS.wiki-data/listView.gif)

### Example code:

    evaluateScripts(['http://localhost:9001/tvOS.js'], function (success) {
      if (success) {
        var myArray = []
    
        myArray.push({
          image: 'https://www.wdgwv.com/logo.png',
          title: 'test 1',
          description: 'my Description',
          action: 'myCustomFunctionForAction_test1',
          accessibilityText: 'None'
        })
    
        myArray.push({
          image: 'https://www.wdgwv.com/logo.png',
          title: 'test 2',
          description: 'my Description',
          action: 'myCustomFunctionForAction_test2',
          accessibilityText: 'None'
        })
    
        myArray.push({
          image: 'https://www.wdgwv.com/logo.png',
          title: 'test 3',
          description: 'my Description',
          action: 'myCustomFunctionForAction_test3',
          accessibilityText: 'None'
        })
    
        tvOS.listView('TV Demo', myArray)
      } else {
        console.log('Missing it all!')
      }
    })
    
    function myCustomFunctionForAction_test3 (event) {
      tvOS.alert('Hi!')
    }

### Discussion

Go to: [issues/1](https://github.com/wesdegroot/tvOS.js/issues/1) (#1)

