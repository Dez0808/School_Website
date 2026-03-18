<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    require_once "Demo_DBConnection.php";

    mysqli_begin_transaction($conn);

    $ssql = "SELECT * FROM registrar WHERE id = ?";
    $select_stmt = mysqli_prepare($conn, $ssql);
    mysqli_stmt_bind_param($select_stmt, "i", $id);
    mysqli_stmt_execute($select_stmt);
    $result = mysqli_stmt_get_result($select_stmt);
    $record = mysqli_fetch_assoc($result);

    if ($record) {
        $fname = $record['First_Name'];
        $mname = $record['Middle_Name'];
        $lname = $record['Last_Name'];
        $email = $record['Email'];
        $picked = $record['Purpose'];
        $strands = $record['Strand'];
        $section = $record['Section'];
        $adviser = $record['Adviser'];
        $document = $record['Document'];
        $certs = $record['Certificate'];
        $request = $record['Request_Letter'];
        $guardian_id = $record['Guardian_id'];
        $status = "Accepted";

        $hsql = "INSERT INTO history (id, First_Name, Middle_Name, Last_Name, Email, Purpose, Strand, Section, Adviser, Document, Certificate, Request_Letter, Guardian_id, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $history_stmt = mysqli_prepare($conn, $hsql);
        mysqli_stmt_bind_param($history_stmt, "isssssssssssss", $id, $fname, $mname, $lname, $email, $picked, $strands, $section, $adviser, $document, $certs, $request, $guardian_id, $status);
        mysqli_stmt_execute($history_stmt);

        $dsql = "DELETE FROM registrar WHERE id = ?";
        $delete_stmt = mysqli_prepare($conn, $dsql);
        mysqli_stmt_bind_param($delete_stmt, "i", $id);
        mysqli_stmt_execute($delete_stmt);

        mysqli_commit($conn);
    }

    mysqli_stmt_close($select_stmt);
    mysqli_stmt_close($history_stmt);
    mysqli_stmt_close($delete_stmt);
}

mysqli_close($conn);

header("Location: request.php");
exit;
?>
