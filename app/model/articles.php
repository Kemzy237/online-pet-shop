<?php
    function get_all_articles($conn){
        $sql = "SELECT * FROM articles ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([]);
    
        if($stmt->rowCount() > 0){
            $articles = $stmt->fetchAll();
        }else $articles = 0;
    
        return $articles;
    }
    
    function insert_article($conn, $data){
        $sql = "INSERT INTO articles (article_name, description, price, category) VALUES(?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
    }

    function get_article_by_id($conn, $id){
        $sql = "SELECT * FROM articles WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
    
        if($stmt->rowCount() == 1){
            $article = $stmt->fetch();
        }else $article = 0;
    
        return $article;
    }

    function delete_article($conn, $id){
        $sql = "DELETE FROM articles WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
    }

    function update_article($conn, $data){
        $sql = "UPDATE articles SET article_name=?, description=?, price=?, category=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
    }

    function get_articles_by_category($conn, $id){
        $sql = "SELECT * FROM articles WHERE category = ? ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
    
        if($stmt->rowCount() > 0){
            $articles = $stmt->fetchAll();
        }else $articles = 0;
    
        return $articles;
    }