# YouTube (Beta)

### Example:
    evaluateScripts(['https://wesdegroot.github.io/tvOS.js/tvOS.js'], function (success) {
      if (success) {
        tvOS.loadYoutubeVideo('JfG__VEF2yg', function (video) {
          var player = new Player()
          var playlist = new Playlist()
          var mediaItem = new MediaItem('video', video)
          player.playlist = playlist
          player.playlist.push(mediaItem)
          player.present()
        })
      } else {
        console.log('Missing it all!')
      }
    })

### Discussion & Issues:
Please see: [This](https://github.com/wesdegroot/tvOS.js/issues/8) (Open issues: **1**)
