<?php 
$conn = new mysqli("localhost", "root", "", "uskyovi");

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $conn;

    $name = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);
    $comment = htmlspecialchars($data["komentar"]);

    $query = "INSERT INTO yovi (nama, email, komentar)
                VALUES ('$name', '$email', '$comment')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM yovi WHERE id = $id");
    return mysqli_affected_rows($conn);
}
?>