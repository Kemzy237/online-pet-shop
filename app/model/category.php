<?php
function insert_category($conn, $name){
    $sql = "INSERT INTO category (category_name) VALUES(?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name]);
}
function get_all_categories($conn){
    $sql = "SELECT * FROM category";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);

    if($stmt->rowCount() > 0){
        $categories = $stmt->fetchAll();
    }else $categories = 0;

    return $categories;
}
function get_category_by_id($conn, $id){
    $sql = "SELECT * FROM category WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    if($stmt->rowCount() == 1){
        $category = $stmt->fetch();
    }else $category = 0;

    return $category;
}

function delete_category($conn, $id){
    $sql = "DELETE FROM category WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
}
function update_category($conn, $data){
    $sql = "UPDATE category SET category_name=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}

function get_category_id($conn, $name){
    $sql = "SELECT id FROM category WHERE category_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name]);

    if($stmt->rowCount() == 1){
        $category = $stmt->fetch();
    }else $category = 0;

    return $category;
}