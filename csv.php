<?php


$user_query = new WP_User_Query(array(
    'blog_id' => 0,
    'number' => 9999,
));
// Set the limit to 5 MB.
$fiveMBs = 50 * 1024 * 1024;
$fp = fopen("php://temp/maxmemory:$fiveMBs", 'r+');

// User Loop
if (!empty($user_query->results)) {
    foreach ($user_query->results as $user) {
        $blogs = get_blogs_of_user($user->ID, true);
        foreach ($blogs as $key => $blog) {
            $blogs[$key] = $blog->blogname;
        }
        $blogs = implode("\n", $blogs);

        fputcsv($fp, array(
            'username' => $user->user_nicename,
            'email' => $user->user_email,
            'display_name' => $user->display_name,
            'registered' => $user->user_registered,
            'blogs' => $blogs,
        ));
    }

    //OUPUT HEADERS
    header("Pragma: public");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Cache-Control: private", false);
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"users.csv\";");
    header("Content-Transfer-Encoding: binary");

    // Read what we have written.
    rewind($fp);
    echo stream_get_contents($fp);
} else {
    echo 'No users found.';
}

exit;
