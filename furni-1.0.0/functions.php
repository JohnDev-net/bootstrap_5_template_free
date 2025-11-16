<?php 
$conn = mysqli_connect("localhost", "root", "", "latihan_usk");

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows =[];
    while($row = mysqli_fetch_assoc($result)){
        $rows[]= $row;
    }
    return $rows;
}

function index($data){
    global $conn;

    $name = htmlspecialchars($data["name"]);
    $email = htmlspecialchars($data["email"]);
    $comment_section = htmlspecialchars($data["comment_section"]);

    $query = "INSERT INTO comments (name, email, comment_section)
                VALUES
                ('$name', '$email', '$comment_section')"; 
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM comments WHERE id = $id");
    return mysqli_affected_rows($conn);
}
?>