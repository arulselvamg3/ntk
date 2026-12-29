<?php

return [
    // Largest resource file the CMS accepts, in KB. Free hosts usually stop at 10 MB:
    // bigger videos should go to Google Drive / YouTube and be added as a link.
    'max_upload_kb' => (int) env('PORTAL_MAX_UPLOAD_KB', 10240),
];
