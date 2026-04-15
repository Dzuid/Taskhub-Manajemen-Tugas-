<?php
// Mencegah list file di folder ini dapat diintip oleh pengunjung (Directory Listing Prevention)
header("HTTP/1.0 403 Forbidden");
echo "<h2>Akses Ditolak.</h2>";
echo "<p>Folder ini hanya untuk menampung file tugas. Anda tidak disarankan membaca hirarki folder ini secara langsung dari browser.</p>";
exit;
?>
