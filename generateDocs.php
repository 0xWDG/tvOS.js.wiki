<?php
define('_new',      '💡');
define('_todo',     '📝');
define('_warning',  '⚠️' );
define('_internal', '⛔️')
define('_donotuse', '🚧');

$wiki_file = 'tvOS.js-Function-list.md';
$file      = '../Server/tvOS.js';

$file      = file_get_contents($file);

$functionlist = "# NOT DONE!\n\n<table>";

// Get the comments (yes)
preg_match_all("#/\*[^*]*\*+([^/][^*]*\*+)*/#", $file, $comtest);

// Get the function definitions
preg_match_all("#(.*)\: function\s?\((.*)?\)#", $file, $rettest); // With extra '  '

/**
  * someFunction
  *
  * someFunction Description
  *
  * @internal
  * @deprecated
  * @removed v0.0.2
  * @param string title the title of your someFunction
  * @param string subtitle the subtitle of your someFunction
  * @param string text the text of your someFunction
  * @param string image the image of your someFunction
  * @param array list the list (see example)
  * @param array buttons the buttons (see example)
  * @example tvOS.someFunction(title, subtitle, text, image, items, buttons)
  */
/*
# Function _error

#### ⛔️ `_._error(functionname, message)`
<br /><br /> Internal use for error.<br /> Please do use if your plugin is for public domain and a pull request is done<br /> See [wiki/Module Developers](https://github.com/wesdegroot/_.js/wiki/Developers_Module) for more information.<br /><br>

## Internal Function!
⛔️ Please do **not** use for plugins!

<br>

#### Parameter list
<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>[object]</td><td>Wrapper</td><td>Optional</td></tr><tr><td>string</td><td>functionname</td><td>Function name</td><td>Required</td></tr><tr><td>string</td><td>[message]</td><td>Error message</td><td>Optional</td></tr></table><br>

#### Example:
`     _.error('Functionname', 'Message')`<br><br>`     _.error('#MyModule#MyFunction', 'Message')`<br><br>

<br>

#### Returns:
null

<br>
<br><br>[Back to function list](https://github.com/wesdegroot/_.js/wiki/Function%20List)
*/

function tvOSFunction($func_name) {
	$ret = translateFunction($functionname)
	$ret .= "(" . explode("(", $func_name)[1];
	return "tvOS." . $ret;
}

function translateFunction($func_name) {
	//CompilationView: function (title, subtitle, text, image, items, buttons)
	$ret = explode(":", $func_name)[0];
	$ret = preg_replace("#\s#", null, $ret);
	return $ret;
}

for ($i = 0; $i < sizeof($rettest[0]); $i++) {
	echo "\n---------\n";
	echo "Func Found:\n";
	echo translateFunction($rettest[0][$i]);
	echo "\nTVOS: Func Found:\n";
	echo tvOSFunction($rettest[0][$i]);
	echo "\nComments:\n";
	echo $comtest[0][$i];
	echo "\n---------\n";

	$explode_comments = explode("\n", $comtest[0][$i]);
	for ($c = 0; $c < sizeof(explode_comments); $c++) {
		// .. Parse //

	}


	$func_list     = translateFunction($rettest[0][$i]);
	$functionlist .= "<tr><td>" .
	                      $func_list .
	                 "</td><td>" .
	                      "<a href='https://github.com/wesdegroot/tvOS.js/wiki/" . $func_list . "'>Documentation</a>" .
	                 "</td></tr>";

}

$functionlist .= "</table>";

file_put_contents($wiki_file, $functionlist);
?>