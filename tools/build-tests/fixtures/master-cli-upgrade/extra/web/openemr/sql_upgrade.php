<?php
// Test-harness stub. Real content is inside the flex image at run time.
// upgradeOpenEMRDatabase in demo_build.sh takes the legacy sed path only
// when sql_upgrade.php contains both statements that path rewrites
// (!empty($_POST[...form_submit...]) and the $_POST-sourced
// $form_old_version assignment); anything else gets --from=VERSION.
//
// This stub mirrors the shape of openemr master after openemr#16203:
// the --from= parser is present, the legacy statements are not, so the
// dry-run takes the CLI path. The default stub seeded by
// tools/build-tests/test.sh is legacy-shaped and takes the sed path.

$cliFromVersion = null;
if (php_sapi_name() === 'cli') {
    foreach ($argv ?? [] as $arg) {
        if (str_starts_with($arg, '--from=')) {
            $cliFromVersion ??= substr($arg, 7);
        }
    }
}

$form_old_version = $cliFromVersion ?? null;
if ($form_old_version !== null) {
    // upgrade would happen here in the real script
}
