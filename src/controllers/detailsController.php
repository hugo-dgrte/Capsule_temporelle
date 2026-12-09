<?php

$status = ($_GET['status'] ?? '') === 'ouverte' ? 'ouverte' : 'scellee';

render('details', false, [
	'status' => $status,
]);
