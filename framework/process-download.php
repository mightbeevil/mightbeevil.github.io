<?php

function errorExit ($s) {
   print ("<b>Submission Error:</b> ");
   print ($s);
   die ();
}

print ("
<?xml version=\"1.0\" encoding=\"iso-8859-1\"?>
<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\">
<html>
<head>
<link href=\'http://fonts.googleapis.com/css?family=Cabin+Sketch:bold\'
      rel=\'stylesheet\' type=\'text/css\'>
<link href=\'http://fonts.googleapis.com/css?family=PT+Sans:regular,italic,bold\'
      rel=\'stylesheet\' type=\'text/css\'>
<link rel=\"stylesheet\" type=\"text/css\" href=\"http://www.cs.virginia.edu/evans/mightbeevil/style.css\" title=\"style1\">

<link rel=\"icon\" type=\"image/ico\" href=\"http://www.cs.virginia.edu/evans/mightbeevil/favicon.ico\"/>

<title>Might Be Evil - Secure Computation Framework - Download</title>
</head>

<body>
<div id=\"narrow\" bgcolor=\"white\">
<div>
<h1><font size=\"+4\">
Join Mailing List<div>
</font>
</h1>
");

print("
<p>

Thank you for joining our mailing list!
</p>
<p>
");

if (!strstr ($_POST['email'], "@")) {
   mail ("evans@cs.virginia.edu", "MightBeEvil Download [no mail]", $_POST['email'], 
	 "From: mightbeevil-bot@cs.virginia.edu");
   mail ("yhuang@virginia.edu", "MightBeEvil Download [no mail]", $_POST['email'], 
	 "From: mightbeevil-bot@cs.virginia.edu");
} else {
   print ("<p>Thank you for providing your email address.</p>");
   mail ("evans@cs.virginia.edu", "MightBeEvil Download", $_POST['email'], 
	 "From: mightbeevil-bot@cs.virginia.edu");
   mail ("yhuang@virginia.edu", "MightBeEvil Download", $_POST['email'], 
	 "From: mightbeevil-bot@cs.virginia.edu");
}

print ("
</div>

<div class=\"footer\">
<hr class=\"bottomrule2\">
<table width=\"98%\" cellpadding=0 align=center class=\"footer\">
<tr>
<td valign=\"middle\" width=500>
<a href=\"http://www.mightbeevil.org\">Might Be Evil: Privacy-Preserving Computing</a><br>
<a href=\"http://www.cs.umd.edu/\">University of Maryland</a> / 
<a href=\"http://www.cs.virginia.edu\">University of Virginia</a><br>
&nbsp;<br>
</td>
<td align=right valign=top>
<a
href=\"mailto:evans@cs.virginia.edu\"><em>evans@cs.virginia.edu</em></a><br>
<font color=\"lightgrey\">Background&nbsp;image:&nbsp;flickr&nbsp;cc:&nbsp;didbygraham</font>
<br>
</td>
</tr>
</table>
</div>


<script type=\"text/javascript\">
var gaJsHost = ((\"https:\" == document.location.protocol) ?
\"https://ssl.\" : \"http://www.\");
document.write(unescape(\"%3Cscript src='\" + gaJsHost +
\"google-analytics.com/ga.js' type='text/javascript'%3E%3C/script%3E\"));
</script>
<script type=\"text/javascript\">
try {
var pageTracker = _gat._getTracker(\"UA-3775212-7\");
pageTracker._setDomainName(\"none\");
pageTracker._setAllowLinker(true);
pageTracker._trackPageview();
} catch(err) {}</script>

</div>

</body>
</html>

");

?>
