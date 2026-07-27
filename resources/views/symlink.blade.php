<?php
// Define manually, not relative to DOCUMENT_ROOT
$targetFolder = '/home2/kfactoryco/kfactory/storage/app/public'; // correct target
$linkFolder   = '/home2/kfactoryco/public_html/storage';          // correct link location

echo "Target: $targetFolder<br>";
echo "Link: $linkFolder<br>";

if (file_exists($linkFolder)) {
    echo 'Symlink already exists at: ' . $linkFolder;
} else {
    if (symlink($targetFolder, $linkFolder)) {
        echo 'Symlink process successfully completed!';
    } else {
        echo 'Failed to create symlink. Check permissions or hosting restrictions.';
    }
}
?>
