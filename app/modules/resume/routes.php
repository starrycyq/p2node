<?php
Router::get('/resume', function() {
    $data = Storage::json('resume/data');
    Template::render('resume/view', [
        'title' => '简历',
        'resume' => $data
    ]);
});
