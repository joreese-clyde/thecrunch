<?php

function getProfile($connect2db, $userId)
{
    $sql = "SELECT firstname, lastname, email FROM accounts WHERE id = $userId";
    $query = mysqli_query($connect2db, $sql);

    return mysqli_fetch_assoc($query);
}

function updateProfile($data, $connect2db, $userId, &$resultClass, &$result)
{
    $firstname = $data['firstname'];
    $lastname  = $data['lastname'];
    $email     = $data['email'];

    $sql = "
        UPDATE accounts
        SET firstname = '$firstname',
            lastname = '$lastname',
            email = '$email'
        WHERE id = $userId
    ";

    if (!mysqli_query($connect2db, $sql)) {
        $resultClass = "error";
        $result = mysqli_error($connect2db);
        return;
    }

    $resultClass = "success";
    $result = "Updated Successfully";

    $_SESSION['user']['firstname'] = $firstname;
    $_SESSION['user']['lastname'] = $lastname;
    $_SESSION['user']['email'] = $email;
}

function createPost($connect2db, $userId, $data, &$resultClass, &$result)//& means use the same original variable from outside
{
    if (empty($data['postContent'])) {
        $resultClass = "error";
        $result = "Post Content Empty";
        return;
    }

    $postContent = $data['postContent'];

    $sql = "
        INSERT INTO posts (postContent, userID, created_at)
        VALUES (
            '$postContent',
            '$userId',
            NOW()
        )
    ";

    if (!mysqli_query($connect2db, $sql)) {
        $resultClass = "error";
        $result = mysqli_error($connect2db);
        return;
    }

    $resultClass = "success";
    $result = "Post Created Successfully";
}

function createComment($connect2db, $postId, $userId,  $data, &$resultClass, &$result) {

    if (empty($data['commentContent'])) {
        $resultClass = "error";
        $result = "Comment cannot be empty";
        return;
    }

    $commentContent = $data['commentContent'];

    $sql = "
        INSERT INTO comments (postID, userID, commentContent, created_at)
        VALUES (
            '$postId',
            '$userId',
            '$commentContent',
            NOW()
        )
    ";

    if (!mysqli_query($connect2db, $sql)) {
        $resultClass = "error";
        $result = mysqli_error($connect2db);
        return;
    }

    $resultClass = "success";
    $result = "Comment Added Successfully";
}


function getPosts($connect2db) 
{
    $sql = "SELECT  posts.id AS post_id, posts.postContent, posts.created_at,  posts.userID, accounts.firstname,accounts.lastname
            FROM posts
            LEFT JOIN accounts ON accounts.id = posts.userID
            ORDER BY posts.id DESC";
    
    $query = mysqli_query($connect2db, $sql);

    $posts = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $posts[] = $row;
    }
    return $posts;
}

function getCommentsByPost($connect2db, $postID)
{
    $sql = "SELECT comments.commentContent, accounts.firstname, accounts.lastname, comments.created_at
            FROM comments
            JOIN accounts ON comments.userID = accounts.id
            WHERE comments.postID = $postID
            ORDER BY comments.created_at ASC";

    $query = mysqli_query($connect2db, $sql);

    $comments = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $comments[] = $row;
    }

    return $comments;
}

function deletePost($connect2db, $postId, $userId, &$resultClass, &$result)
{
    $postId = intval($postId);
    $userId = intval($userId);

    $sql = "DELETE FROM posts 
            WHERE id = $postId 
            AND userID = $userId";

    mysqli_query($connect2db, $sql);

    if (mysqli_affected_rows($connect2db) > 0) {
        $resultClass = "success";
        $result = "Post deleted successfully";
    } else {
        $resultClass = "error";
        $result = "Delete failed — You are not the owner or post not found";
    }
}

function updatePost($connect2db, $postId, $userId, $data, &$resultClass, &$result)
{
    if (empty($data['postContent'])) {
        $resultClass = "error";
        $result = "Post content cannot be empty";
        return;
    }

    $postId = intval($postId);
    $userId = intval($userId);

    $postContent = mysqli_real_escape_string(
        $connect2db,
        $data['postContent']
    );

    $sql = "UPDATE posts
            SET postContent='$postContent'
            WHERE id=$postId
            AND userID=$userId";

    mysqli_query($connect2db, $sql);

    if (mysqli_affected_rows($connect2db) > 0) {
        $resultClass = "success";
        $result = "Post updated successfully";
    } else {
        $resultClass = "error";
        $result = "Update failed — Not your post or no change made";
    }
}

function getPostsByUser($connect2db, $userId)
{
    $sql = "SELECT posts.*, accounts.firstname, accounts.lastname 
            FROM posts 
            LEFT JOIN accounts ON accounts.id = posts.userID 
            WHERE posts.userID = '$userId'
            ORDER BY posts.id DESC";

    $query = mysqli_query($connect2db, $sql);

    $posts = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $posts[] = $row;
    }

    return $posts;
}
function getAllPosts($connect2db)
{
    $sql = "SELECT 
        posts.id AS post_id,
        posts.postContent,
        posts.created_at,
        posts.userID,
        accounts.firstname,
        accounts.lastname
    FROM posts
    LEFT JOIN accounts ON accounts.id = posts.userID
    ORDER BY posts.id DESC";

    $query = mysqli_query($connect2db, $sql);

    $posts = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $posts[] = $row;
    }
    return $posts;
}
?>