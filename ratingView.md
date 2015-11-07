# `tvOS.ratingView(...)`
### Example (gif)


![compilationView](https://rawgit.com/wesdegroot/tvOS.js/tvOS.wiki-data/ratingView.gif)

### Example code:

    /**
     * PLEASE NOTE THAT CALLBACK WILL NOT WORK.
     */
    evaluateScripts(['http://localhost:9001/tvOS.js'], function (success) {
      if (success) {
       tvOS.RatingView('TV Demo Rating', '0.5', function (event) {
        console.log(event)
       })
     } else {
      console.log('Missing it all!')
     }
    })

### Discussion

Go to: [issues/5](https://github.com/wesdegroot/tvOS.js/issues/5)

