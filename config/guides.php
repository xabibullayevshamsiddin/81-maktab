<?php

return [
    /*
    | Qo'llanma videosi uchun yuklash chegarasi (MB).
    | Elite Host shared hostingda PHP upload_max_filesize = 64M va so'rov vaqti 60 s.
    | Haqiqiy chegara shu qiymat va PHP (upload_max_filesize, post_max_size) ning eng kichigi.
    | Kattaroq videolar YouTube yoki Telegram'ga yuklanib, havolasi qo'yiladi.
    */
    'max_video_mb' => (int) env('GUIDE_VIDEO_MAX_MB', env('UPLOAD_MAX_FILESIZE_MB', 64)),

    'video_extensions' => ['mp4', 'webm'],
    'video_mimes' => ['video/mp4', 'video/webm'],

    'audiences' => ['student', 'teacher', 'parent', 'staff'],
];
